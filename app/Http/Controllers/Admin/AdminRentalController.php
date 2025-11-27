<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use App\Models\Equipment;
use Illuminate\Http\Request;

class AdminRentalController extends Controller
{
    // 📋 List semua penyewaan
    public function index()
    {
        $rentals = Rental::with(['equipment', 'user', 'payment'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.rentals.index', compact('rentals'));
    }

    // 🔍 Detail penyewaan
    public function show($id)
    {
        $rental = Rental::with(['equipment', 'user', 'payment'])
            ->findOrFail($id);

        return view('admin.rentals.detail', compact('rental'));
    }

    // 🚦 Update status penyewaan
    public function updateStatus(Request $request, $id)
    {
        $rental = Rental::with('equipment')->findOrFail($id);
        $status = $request->input('status');

        $rental->status = $status;
        $rental->save();

        // Stok alat berkurang ketika disetujui
        if ($status === 'approved') {
            if ($rental->equipment->stok > 0) {
                $rental->equipment->stok -= 1;
                $rental->equipment->save();
            }
        }

        // Stok alat kembali ketika selesai
        if ($status === 'selesai') {
            $rental->equipment->stok += 1;
            $rental->equipment->save();
        }

        return back()->with('success', 'Status penyewaan berhasil diperbarui.');
    }
    public function updateStatusRental(Request $request, $id)
{
    $rental = Rental::findOrFail($id);

    // Update status rental
    $rental->status = $request->rental_status;
    $rental->save();

    return back()->with('success', 'Status peminjaman berhasil diperbarui!');
}

}
