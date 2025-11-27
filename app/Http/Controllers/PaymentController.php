<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\CoreApi;
use App\Models\Rental;
use App\Models\Payment;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function __construct()
    {
        Config::$serverKey    = config('midtrans.server_key');
        Config::$clientKey    = config('midtrans.client_key');
        Config::$isProduction = config('midtrans.is_production', false);
        Config::$isSanitized  = true;
        Config::$is3ds        = true;
    }

    public function create(Request $request, $rental_id)
    {
        $rental = Rental::with(['equipment','user'])->findOrFail($rental_id);

        $request->validate([
            'payment_type' => 'required|string|in:cash,bank,qris,gopay,shopeepay'
        ]);

        $method  = $request->payment_type;

        // =========================================
        // 🔥 FIX UTAMA: PAKAI TOTAL HARGA
        // =========================================
        $amount  = $rental->total_harga;

        $orderId = "VC-" . time() . "-" . strtoupper(Str::random(5));

        // =========================================
        // 🔥 PAYMENT CASH
        // =========================================
        if ($method === 'cash') {

            $payment = Payment::create([
                'rental_id'       => $rental->id,
                'order_id'        => $orderId,
                'payment_type'    => 'cash',
                'status'          => 'pending',
                'gross_amount'    => $amount,
                'kode_verifikasi' => strtoupper(Str::random(8)),
            ]);

            return redirect()->route('payment.detail', $payment->id)
                ->with('success', 'Pembayaran cash berhasil dibuat!');
        }

        // =========================================
        // 🔥 MIDTRANS PARAMS BERDASARKAN TOTAL HARGA
        // =========================================
        $params = [
            "transaction_details" => [
                "order_id"     => $orderId,
                "gross_amount" => (int) $amount
            ],
            "customer_details" => [
                "first_name" => $rental->user->name,
                "email"      => $rental->user->email,
            ],
            // MIDTRANS HARUS MENERIMA TOTAL, BUKAN PER-HARI
            "item_details" => [[
                "id"       => $rental->equipment->id,
                "price"    => (int) $amount,
                "quantity" => 1,
                "name"     => $rental->equipment->nama,
            ]],
        ];

        // BANK VA
        if ($method === "bank") {
            $params["payment_type"] = "bank_transfer";
            $params["bank_transfer"] = [
                "bank" => $request->provider ?? "bca"
            ];
        }

        // QRIS
        elseif ($method === "qris") {
            $params["payment_type"] = "qris";
        }

        // GOPAY
        elseif ($method === "gopay") {
            $params["payment_type"] = "gopay";
            $params["gopay"] = [
                "enable_callback" => true,
                "callback_url"    => route('payment.show', ['payment' => 'PAYMENT_ID'])
            ];
        }

        // SHOPEEPAY
        elseif ($method === "shopeepay") {
            $params["payment_type"] = "shopeepay";
            $params["shopeepay"] = [
                "callback_url" => route('payment.show', ['payment' => 'PAYMENT_ID'])
            ];
        }

        // =========================================
        // 🔥 EKSEKUSI REQUEST KE MIDTRANS
        // =========================================
        try {

            Log::info('Midtrans Request:', $params);
            $response = CoreApi::charge($params);
            Log::info('Midtrans Response:', (array) $response);

            $va         = null;
            $qr_string  = null;
            $redirect   = null;

            if (!empty($response->va_numbers)) {
                $va = $response->va_numbers[0]->va_number ?? null;
            }

            if (!empty($response->permata_va_number)) {
                $va = $response->permata_va_number;
            }

            // Aksi (QR / Redirect)
            if (!empty($response->actions)) {
                foreach ($response->actions as $act) {
                    if ($act->name === "generate-qr-code") {
                        $qr_string = $act->url;
                    }
                    if ($act->name === "redirect" || $act->name === "deeplink-redirect") {
                        $redirect = $act->url;
                    }
                }
            }

            if (!empty($response->redirect_url)) {
                $redirect = $response->redirect_url;
            }

            $payment = Payment::create([
                'rental_id'      => $rental->id,
                'order_id'       => $orderId,
                'payment_type'   => $method,
                'transaction_id' => $response->transaction_id ?? null,
                'gross_amount'   => $amount,
                'va_number'      => $va,
                'qr_url'         => $qr_string,
                'redirect_url'   => $redirect,
                'status'         => $response->transaction_status ?? 'pending',
                'expiry_time' => Carbon::now()->addMinute(2400), 
            ]);

            $message = match($method) {
                'bank'       => 'Virtual Account berhasil dibuat!',
                'qris'       => 'QR Code pembayaran berhasil dibuat!',
                'gopay'      => 'Pembayaran GoPay berhasil dibuat!',
                'shopeepay'  => 'Pembayaran ShopeePay berhasil dibuat!',
                default      => 'Pembayaran berhasil!'
            };

            return redirect()->route('payment.detail', $payment->id)
                ->with('success', $message);

        } catch (\Exception $e) {

            Log::error('Midtrans ERROR:', [
                'message' => $e->getMessage(),
                'trace'   => $e->getTraceAsString()
            ]);

            return back()->with("error", "Terjadi kesalahan: " . $e->getMessage());
        }
    }

    public function detail($payment_id)
    {
        $payment = Payment::with('rental.equipment')->findOrFail($payment_id);
        return view('payment.detail', compact('payment'));
    }

    public function choose($id)
    {
        $rental = Rental::with('equipment')->findOrFail($id);
        return view('payment.choose', compact('rental'));
    }

    public function show($payment_id)
    {
        $payment = Payment::with('rental.equipment','rental.user')->findOrFail($payment_id);
        return view('payment.show', compact('payment'));
    }

    public function webhook(Request $request)
    {
        Log::info('MIDTRANS WEBHOOK : ', $request->all());

        $payment = Payment::where('order_id', $request->order_id)->first();
        if (!$payment) return response()->json(['message'=>'Payment not found'],404);

        $rental = $payment->rental;

        switch ($request->transaction_status) {
            case 'settlement':
            case 'capture':
                $payment->status = 'paid';
                $rental->status  = 'paid';
                break;

            case 'expire':
                $payment->status = 'expired';
                $rental->status  = 'expired';
                break;

            case 'cancel':
            case 'deny':
                $payment->status = 'failed';
                $rental->status  = 'failed';
                break;

            default:
                $payment->status = $request->transaction_status;
                break;
        }

        $payment->save();
        $rental->save();

        return response()->json(['message' => 'Webhook processed']);
    }
    public function status(Payment $payment)
{
    return response()->json([
        'status' => $payment->status,
        'expiry_time' => $payment->expiry_time
    ]);
}

}
