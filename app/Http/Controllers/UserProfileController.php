<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UserProfileController extends Controller
{
    public function create()
    {
        return view('user.complete-profile');
    }

    public function store(Request $request)
    {
        // ✅ VALIDASI BARU — Sesuai permintaan kamu
        $request->validate([
            'alamat'      => 'required|string', 
            'no_hp'       => 'required|string',
            'foto_ktp'    => 'required|image|mimes:jpg,jpeg,png,webp|max:20480', // 20MB
            'foto_wajah'  => 'required|image|mimes:jpg,jpeg,png,webp|max:20480', // 20MB
        ]);

        $user = Auth::user();

        // Upload files
        $ktpPath   = $request->file('foto_ktp')->store('uploads/ktp', 'public');
        $wajahPath = $request->file('foto_wajah')->store('uploads/wajah', 'public');

        // Hapus foto lama
        if ($user->foto_ktp && Storage::disk('public')->exists($user->foto_ktp)) {
            Storage::disk('public')->delete($user->foto_ktp);
        }

        if ($user->foto_wajah && Storage::disk('public')->exists($user->foto_wajah)) {
            Storage::disk('public')->delete($user->foto_wajah);
        }

        // Update user
        $user->update([
            'alamat'      => $request->alamat,
            'no_hp'       => $request->no_hp,
            'foto_ktp'    => $ktpPath,
            'foto_wajah'  => $wajahPath,
            'is_verified' => true,
        ]);

        // ⚡ FIX UTAMA → refresh sesi user agar is_verified langsung terbaca
        Auth::login($user);

        // Jika datang dari prepare()
        $pendingEquipmentId = session('pending_equipment_id');
        if ($pendingEquipmentId) {
            session()->forget('pending_equipment_id');

            return redirect()
                ->route('rental.create', $pendingEquipmentId)
                ->with('success', 'Data diri berhasil disimpan! Silakan lanjutkan peminjaman.');
        }

        // Jika datang dari middleware redirect
        $redirect = session('redirect_after_verify');
        session()->forget('redirect_after_verify');

        if ($redirect) {
            return redirect($redirect)->with('success', 'Data diri berhasil disimpan!');
        }

        // Default fallback
        return redirect()
            ->route('rental.index')
            ->with('success', 'Data diri berhasil disimpan!');
    }
}
