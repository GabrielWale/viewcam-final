<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Models\Equipment;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RentalController extends Controller
{
    // 🔹 Daftar alat yang bisa disewa
    public function index()
    {
        $equipment = Equipment::where('stok', '>', 0)->get();
        return view('rental.index', compact('equipment'));
    }

    // 🔹 Form peminjaman alat
    public function create($id)
    {
        $user = Auth::user();

        //  Cek apakah user sudah melengkapi data diri
        if (!$user->foto_wajah || !$user->foto_ktp || !$user->no_hp || !$user->alamat) {
            return redirect()
                ->route('user.complete-profile')
                ->with('warning', 'Harap lengkapi data diri terlebih dahulu sebelum melakukan peminjaman.');
        }

        // Jika sudah lengkap, tampilkan form peminjaman
        $alat = Equipment::findOrFail($id);
        return view('rental.create', compact('alat'));
    }

    // 🔹 Simpan data peminjaman
    public function store(Request $request)
    {
        $validated = $request->validate([
            'equipment_id' => 'required|exists:equipment,id',
            'tanggal_pinjam' => 'required|date|after_or_equal:today',
            'tanggal_kembali' => 'required|date|after:tanggal_pinjam',
            'catatan' => 'nullable|string|max:255',
        ]);

        $equipment = Equipment::findOrFail($request->equipment_id);

        $start = new \DateTime($request->tanggal_pinjam);
        $end   = new \DateTime($request->tanggal_kembali);

        $selisih = $start->diff($end)->days; // jumlah hari
        $total = $selisih * $equipment->harga_sewa;

        $validated['total_harga'] = $total;

        $validated['user_id'] = Auth::id();
        $validated['status'] = 'pending';

        // SIMPAN RENTAL DAN AMBIL OBJECT NYA
        $rental = Rental::create($validated);

        // SETELAH BERHASIL -> LANJUT KE PEMILIHAN METODE PEMBAYARAN
        return redirect()->route('payment.choose', $rental->id);
    }

    // 🔹 Lihat status pinjaman user
    public function myRentals()
    {
        $rentals = Rental::where('user_id', Auth::id())->latest()->get();
        return view('rental.my-rentals', compact('rentals'));
    }

    // 🔹 Detail alat + rating review
    public function show($id)
    {
        $alat = Equipment::findOrFail($id);

        // Ambil semua review alat
        $reviews = Review::with('user')
            ->where('equipment_id', $id)
            ->latest()
            ->get();

        // Hitung rata-rata rating
        $avgRating = Review::where('equipment_id', $id)->avg('rating');
        $avgRating = $avgRating ? round($avgRating, 1) : 0;

        // Cek apakah user boleh memberikan review:
        // harus sudah pernah menyewa dan status rental = selesai
        $canReview = false;
        if (Auth::check()) {
            $canReview = Rental::where('user_id', Auth::id())
                ->where('equipment_id', $id)
                ->where('status', 'selesai')
                ->exists();
        }

        return view('rental.show', compact('alat', 'reviews', 'avgRating', 'canReview'));
    }

    public function prepare($id)
    {
        $user = Auth::user();

        // Kalau data belum lengkap, simpan ID alat di session
        if (!$user->foto_wajah || !$user->foto_ktp || !$user->no_hp || !$user->alamat) {
            session(['pending_equipment_id' => $id]);

            return redirect()
                ->route('user.complete-profile')
                ->with('warning', 'Lengkapi data diri dulu sebelum melanjutkan peminjaman.');
        }

        // kalau data lengkap, langsung ke form peminjaman
        return redirect()->route('rental.create', $id);
    }
}
