<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Equipment;
use Illuminate\Support\Facades\Storage;

class AdminEquipmentController extends Controller
{
    public function index()
    {
        $equipment = Equipment::latest()->get();
        return view('admin.equipment.index', compact('equipment'));
    }

    public function create()
    {
        return view('admin.equipment.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|string|max:100|unique:equipment,kode',
            'nama' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'harga_sewa' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('uploads/equipment', 'public');
        }

        Equipment::create($validated);

        return redirect()->route('admin.equipment.index')->with('success', 'Alat berhasil ditambahkan!');
    }

    public function edit($id)
{
    $equipment = Equipment::findOrFail($id);
    return view('admin.equipment.edit', compact('equipment'));
}

    public function update(Request $request, $id)
{
    $equipment = Equipment::findOrFail($id);
    
    $validated = $request->validate([
        'kode' => 'required|string|max:100|unique:equipment,kode,' . $id,
        'nama' => 'required|string|max:255',
        'kategori' => 'required|string|max:100',
        'deskripsi' => 'nullable|string',
        'harga_sewa' => 'required|numeric|min:0',
        'stok' => 'required|integer|min:0',
        'gambar' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
    ]);

    if ($request->hasFile('gambar')) {
        if ($equipment->gambar && Storage::disk('public')->exists($equipment->gambar)) {
            Storage::disk('public')->delete($equipment->gambar);
        }
        $validated['gambar'] = $request->file('gambar')->store('uploads/equipment', 'public');
    }

    $equipment->update($validated);

    return redirect()->route('admin.equipment.index')->with('success', 'Data alat berhasil diperbarui!');
}

    public function destroy($id)
{
    $equipment = Equipment::findOrFail($id);

    if ($equipment->gambar && Storage::disk('public')->exists($equipment->gambar)) {
        Storage::disk('public')->delete($equipment->gambar);
    }

    $equipment->delete();

    return redirect()->route('admin.equipment.index')->with('success', 'Alat berhasil dihapus!');
}

}
