@extends('layouts.admin')

@section('content')
    <div class="p-8 space-y-6">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-semibold text-gray-800">➕ Tambah Alat</h2>
            <a href="{{ route('admin.equipment.index') }}" class="text-yellow-600 hover:underline">
                ← Kembali ke Daftar Alat
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6">
            <form action="{{ route('admin.equipment.store') }}" method="POST" enctype="multipart/form-data"
                class="space-y-4">
                @csrf

                <div>
                    <label class="block text-gray-700 font-medium mb-1">Kode Alat</label>
                    <input type="text" name="kode" value="{{ old('kode') }}"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-yellow-400 focus:border-yellow-400"
                        required>
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-1">Nama Alat</label>
                    <input type="text" name="nama" value="{{ old('nama') }}"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-yellow-400 focus:border-yellow-400"
                        required>
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-1">Kategori</label>
                    <input type="text" name="kategori" value="{{ old('kategori') }}"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-yellow-400 focus:border-yellow-400"
                        placeholder="Contoh: Kamera, Lensa, Tripod..." required>
                </div>


                <div>
                    <label class="block text-gray-700 font-medium mb-1">Deskripsi</label>
                    <textarea name="deskripsi"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-yellow-400 focus:border-yellow-400">{{ old('deskripsi') }}</textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Harga Sewa</label>
                        <input type="number" name="harga_sewa" value="{{ old('harga_sewa') }}"
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-yellow-400 focus:border-yellow-400"
                            required>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Stok</label>
                        <input type="number" name="stok" value="{{ old('stok') }}"
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-yellow-400 focus:border-yellow-400"
                            required>
                    </div>
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-1">Gambar</label>
                    <input type="file" name="gambar" value="{{ old('gambar') }}"
                        class="block w-full text-sm text-gray-700 border border-gray-300 rounded-lg cursor-pointer focus:outline-none focus:ring-2 focus:ring-yellow-400">
                </div>

                <div class="pt-4 flex items-center gap-3">
                    <button type="submit"
                        class="bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-2 rounded-lg shadow-md transition">
                        💾 Simpan Alat
                    </button>
                    <a href="{{ route('admin.equipment.index') }}"
                        class="text-gray-600 hover:text-gray-800 transition">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection