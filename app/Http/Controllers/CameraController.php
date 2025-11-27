<?php

namespace App\Http\Controllers;

use App\Models\Camera;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CameraController extends Controller
{
    // Tampilkan semua kamera
    public function index()
    {
        $cameras = Camera::all();
        return view('admin.cameras.index', compact('cameras'));
    }

    // Form tambah kamera
    public function create()
    {
        return view('admin.cameras.create');
    }

    // Simpan kamera baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'jenis' => 'required',
            'harga_sewa' => 'required|numeric',
            'stok' => 'required|integer',
            'gambar' => 'image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('uploads/cameras', 'public');
        }

        Camera::create([
            'kode_alat' => 'CAM-' . strtoupper(Str::random(6)),
            'nama' => $request->nama,
            'jenis' => $request->jenis,
            'deskripsi' => $request->deskripsi,
            'harga_sewa' => $request->harga_sewa,
            'stok' => $request->stok,
            'status' => 'tersedia',
            'gambar' => $gambarPath
        ]);

        return redirect()->route('admin.cameras.index')->with('success', 'Kamera berhasil ditambahkan!');
    }

    //  Edit kamera
    public function edit($id)
    {
        $camera = Camera::findOrFail($id);
        return view('admin.cameras.edit', compact('camera'));
    }

    // Update data kamera
    public function update(Request $request, $id)
    {
        $camera = Camera::findOrFail($id);

        $request->validate([
            'nama' => 'required',
            'jenis' => 'required',
            'harga_sewa' => 'required|numeric',
            'stok' => 'required|integer',
        ]);

        if ($request->hasFile('gambar')) {
            if ($camera->gambar) {
                Storage::disk('public')->delete($camera->gambar);
            }
            $camera->gambar = $request->file('gambar')->store('uploads/cameras', 'public');
        }

        $camera->update([
            'nama' => $request->nama,
            'jenis' => $request->jenis,
            'deskripsi' => $request->deskripsi,
            'harga_sewa' => $request->harga_sewa,
            'stok' => $request->stok,
            'gambar' => $camera->gambar,
        ]);

        return redirect()->route('admin.cameras.index')->with('success', 'Data kamera berhasil diperbarui!');
    }

    //  Hapus kamera
    public function destroy($id)
    {
        $camera = Camera::findOrFail($id);
        if ($camera->gambar) {
            Storage::disk('public')->delete($camera->gambar);
        }
        $camera->delete();

        return redirect()->route('admin.cameras.index')->with('success', 'Kamera berhasil dihapus!');
    }
}
