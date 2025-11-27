<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Equipment;
use App\Models\Rental;
use App\Models\Payment;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $equipment = Equipment::latest()->take(5)->get();
        $totalEquipment = Equipment::count();
        $totalUser      = User::count();
        $totalRental    = Rental::count();

        // Payment statistics
        $totalIncome = Payment::where('status', 'paid')->sum('gross_amount');
        $pendingPayments = Payment::where('status', 'pending')->count();
        $expiredPayments = Payment::where('status', 'expired')->count();

        // Transaksi terbaru
        $recentPayments = Payment::with(['rental.equipment', 'rental.user'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalEquipment',
            'totalUser',
            'totalRental',
            'totalIncome',
            'pendingPayments',
            'expiredPayments',
            'recentPayments',
            'equipment'
        

        ));
    }
}
