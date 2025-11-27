<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Equipment;

class CartController extends Controller
{
    // Menampilkan keranjang
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    // Tambah ke keranjang
    public function add($id)
    {
        $alat = Equipment::findOrFail($id);

        $cart = session()->get('cart', []);

        // Jika alat belum ada di cart
        if (!isset($cart[$id])) {
            $cart[$id] = [
                'id' => $alat->id,
                'nama' => $alat->nama,
                'gambar' => $alat->gambar,
                'harga' => $alat->harga_sewa
            ];
        }

        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Alat ditambahkan ke keranjang!');
    }

    // Hapus item dari keranjang
    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Alat dihapus dari keranjang!');
    }
}
