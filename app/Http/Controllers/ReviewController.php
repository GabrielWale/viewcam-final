<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Equipment;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    // Simpan review baru
    public function store(Request $request)
{
    $request->validate([
        'equipment_id' => 'required|exists:equipment,id',
        'rating' => 'required|integer|min:1|max:5',
        'review' => 'nullable|string|max:2000'
    ]);

    Review::updateOrCreate(
        [
            'user_id' => Auth::id(),
            'equipment_id' => $request->equipment_id,
        ],
        [
            'rating' => $request->rating,
            'review' => $request->review
        ]
    );

    return back()->with('success', 'Review berhasil disimpan!');
}


    // Update review
    public function update(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:2000'
        ]);

        $review = Review::findOrFail($id);

        // pastikan pemilik review
        if ($review->user_id !== Auth::id()) {
            return back()->with('error', 'Tidak boleh edit review orang lain!');
        }

        $review->update([
            'rating' => $request->rating,
            'review' => $request->review
        ]);

        return back()->with('success', 'Review berhasil diperbarui!');
    }

    // Hapus review (opsional)
    public function destroy($id)
    {
        $review = Review::findOrFail($id);

        if ($review->user_id !== Auth::id()) {
            return back()->with('error', 'Tidak boleh menghapus review orang lain!');
        }

        $review->delete();

        return back()->with('success', 'Review berhasil dihapus!');
    }
}
