@extends('layouts.admin')

@section('content')
    <div class="p-8 space-y-6">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-semibold text-gray-800">Edit Alat</h2>
            <a href="{{ route('admin.equipment.index') }}" class="text-yellow-600 hover:underline">
                ← Kembali ke Daftar Alat
            </a>
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6">
            <form action="{{ route('admin.equipment.update', $equipment->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                {{-- Nama Alat --}}
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Nama Alat</label>
                    <input type="text" name="nama" value="{{ old('nama', $equipment->nama) }}"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-yellow-400 focus:border-yellow-400"
                        required>
                </div>

                {{-- Kode Alat --}}
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Kode Alat</label>
                    <input type="text" name="kode" value="{{ old('kode', $equipment->kode) }}"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-yellow-400 focus:border-yellow-400"
                        required>
                </div>

                {{-- Kategori --}}
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Kategori</label>
                    <input type="text" name="kategori" value="{{ old('kategori', $equipment->kategori) }}"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-yellow-400 focus:border-yellow-400"
                        required>
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Deskripsi</label>
                    <textarea name="deskripsi"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-yellow-400 focus:border-yellow-400"
                        rows="3">{{ old('deskripsi', $equipment->deskripsi) }}</textarea>
                </div>

                {{-- Harga & Stok --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Harga Sewa</label>
                        <input type="number" name="harga_sewa" value="{{ old('harga_sewa', $equipment->harga_sewa) }}"
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-yellow-400 focus:border-yellow-400"
                            required>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Stok</label>
                        <input type="number" name="stok" value="{{ old('stok', $equipment->stok) }}"
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-yellow-400 focus:border-yellow-400"
                            required>
                    </div>
                </div>

                {{-- Gambar Saat Ini --}}
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Gambar Sekarang</label>
                    @if($equipment->gambar)
                        <img src="{{ asset('storage/' . $equipment->gambar) }}" alt="Gambar Alat"
                            class="w-32 h-32 object-cover rounded-lg border">
                    @else
                        <p class="text-gray-500">Tidak ada gambar</p>
                    @endif
                </div>

                {{-- Upload Gambar Baru --}}
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Ganti Gambar (Opsional)</label>
                    <input type="file" name="gambar"
                        class="block w-full text-sm text-gray-700 border border-gray-300 rounded-lg cursor-pointer focus:outline-none focus:ring-2 focus:ring-yellow-400">
                </div>

                {{-- Tombol Aksi --}}
                <div class="pt-4 flex items-center gap-3">
                    <button type="submit"
                        class="bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-2 rounded-lg shadow-md transition">
                        Update
                    </button>
                    <a href="{{ route('admin.equipment.index') }}"
                        class="text-gray-600 hover:text-gray-800 transition">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection