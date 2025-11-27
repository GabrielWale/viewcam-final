<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Equipment;
use App\Models\Rental;
use Illuminate\Support\Facades\Auth;

class RecommendationController extends Controller
{
    // ============================================================
    // 1) KNOWLEDGE-BASED (yang sudah kamu buat)
    // ============================================================
    public function form()
    {
        return view('rekomendasi_form');
    }

    public function process(Request $request)
    {
        $request->validate([
            'query' => 'required|string|max:500'
        ]);

        $query = $request->input('query');

        // Ambil semua alat
        $items = Equipment::select(
            'id',
            'nama',
            'deskripsi',
            'harga_sewa',
            'kategori',
            'jenis',
            'gambar'
        )->get();

        $payloadItems = $items->map(function($i) {
            return [
                'id' => (int) $i->id,
                'nama' => (string) $i->nama,
                'deskripsi' => (string) ($i->deskripsi ?? ''),
                'harga_sewa' => (float) ($i->harga_sewa ?? 0),
                'kategori' => (string) ($i->kategori ?? ''),
                'jenis' => (string) ($i->jenis ?? ''),
                'gambar' => $i->gambar ? asset('storage/' . $i->gambar) : null,
            ];
        })->values()->all();

        $url = env('ML_SERVICE_URL', 'http://127.0.0.1:8001/rekomendasi');

        try {
            $response = Http::timeout(20)->post($url, [
                'query' => $query,
                'items' => $payloadItems
            ]);
        } catch (\Exception $e) {
            return back()->withErrors('Gagal terhubung ke service ML: ' . $e->getMessage());
        }

        if ($response->failed()) {
            return back()->withErrors('Service ML error: ' . $response->status());
        }

        $data = $response->json();

        return view('rekomendasi_result', compact('data'));
    }


    // ============================================================
    // 2) USER-BASED CF (risto)
    // ============================================================
    public function userBased()
    {
        // Ambil history semua user (hanya yang sudah selesai)
        $rentals = Rental::select('user_id', 'equipment_id')
            ->where('status', 'dikembalikan')
            ->get()
            ->toArray();

        try {
            $response = Http::timeout(20)->post("http://127.0.0.1:8001/user-based", [
                "target_user" => Auth::id(),
                "rentals" => $rentals
            ]);
        } catch (\Exception $e) {
            return ['error' => 'Service ML UB gagal: ' . $e->getMessage()];
        }

        return $response->json();
    }

}
