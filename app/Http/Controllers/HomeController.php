<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Rental;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class HomeController extends Controller
{
    public function index()
    {
        // =============================
        // A. DATA KATALOG
        // =============================
        $equipment = Equipment::latest()->get();


        // =============================
        // B. USER-BASED RECOMMENDATION
        // =============================
        $ubResults = [];

        if (Auth::check()) {

            $rentals = Rental::select('user_id', 'equipment_id')
                ->where('status', 'dikembalikan')
                ->get()
                ->map(function ($r) {
                    return [
                        "user_id" => $r->user_id,
                        "equipment_id" => $r->equipment_id,
                    ];
                });

            try {
                $response = Http::post("http://127.0.0.1:8001/user-based", [
                    "target_user" => Auth::id(),
                    "rentals" => $rentals
                ]);

                if ($response->successful()) {
                    $ubResults = $response->json();
                }

            } catch (\Exception $e) {
                $ubResults = [];
            }
        }


        // =============================
        // C. CONTENT-BASED RECOMMENDATION
        // =============================
        $cbResults = [];

        try {

            $formattedItems = Equipment::all()->map(function ($i) {
                return [
                    'id' => (int) $i->id,
                    'nama' => (string) $i->nama,
                    'deskripsi' => (string) ($i->deskripsi ?? ''),
                    'kategori' => (string) ($i->kategori ?? ''),
                    'jenis' => (string) ($i->jenis ?? ''),
                    'harga_sewa' => (float) ($i->harga_sewa ?? 0),
                    'gambar' => $i->gambar ? asset('storage/' . $i->gambar) : null,
                ];
            })->values()->all();

            $response = Http::post("http://127.0.0.1:8001/content-based", [
                "items" => $formattedItems
            ]);

            if ($response->successful()) {
                $cbResults = $response->json();
            }

        } catch (\Exception $e) {
            $cbResults = [];
        }


        // =============================
        // D. KIRIM KE VIEW
        // =============================
        return view('home', [
            'equipment' => $equipment,
            'ubResults' => $ubResults,   // Untukmu
            'cbResults' => $cbResults,   // Populer atau Mirip
        ]);
    }
}
