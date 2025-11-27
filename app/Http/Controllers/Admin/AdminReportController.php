<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use Illuminate\Http\Request;

class AdminReportController extends Controller
{
    public function index(Request $request)
    {
        // Filter berdasarkan tanggal (opsional)
        $start = $request->input('start_date');
        $end = $request->input('end_date');

        $query = Rental::query()->where('status', 'selesai');

        if ($start && $end) {
            $query->whereBetween('tanggal_kembali', [$start, $end]);
        }

        $rentals = $query->with(['user', 'camera'])->latest()->get();

        // Hitung total pendapatan
        $totalPendapatan = $rentals->sum(fn($r) => $r->camera->harga_sewa ?? 0);

        return view('admin.reports.index', compact('rentals', 'totalPendapatan', 'start', 'end'));
    }
}
