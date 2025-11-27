@extends('layouts.admin')

@section('title', 'Kelola Alat')

@section('content')
    <div class="space-y-6">

        {{-- Header Halaman --}}
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-semibold text-gray-800"> Kelola Alat</h2>
            <a href="{{ route('admin.equipment.create') }}"
                class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg shadow transition">
                ➕ Tambah Alat
            </a>
        </div>

        {{-- Pesan Sukses --}}
        @if(session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-2 rounded-lg border border-green-300">
                {{ session('success') }}
            </div>
        @endif

        {{-- Tabel Alat --}}
        <div class="bg-white rounded-xl shadow p-5 overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-yellow-100">
                    <tr>
                        <th class="border-b py-3 px-4">Kode</th>
                        <th class="border-b py-3 px-4">Nama</th>
                        <th class="border-b py-3 px-4">Kategori</th>
                        <th class="border-b py-3 px-4">Harga Sewa</th>
                        <th class="border-b py-3 px-4">Stok</th>
                        <th class="border-b py-3 px-4">Gambar</th>
                        <th class="border-b py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($equipment as $alat)
                        <tr class="hover:bg-yellow-50 transition">
                            <td class="py-2 px-4 border-b">{{ $alat->kode }}</td>
                            <td class="py-2 px-4 border-b">{{ $alat->nama }}</td>
                            <td class="py-2 px-4 border-b">{{ $alat->kategori }}</td>
                            <td class="py-2 px-4 border-b">Rp{{ number_format($alat->harga_sewa, 0, ',', '.') }}</td>
                            <td class="py-2 px-4 border-b">{{ $alat->stok }}</td>
                            <td class="py-2 px-4 border-b">
                                @if($alat->gambar)
                                    <img src="{{ asset('storage/' . $alat->gambar) }}" alt="Gambar Alat"
                                        class="w-16 h-16 object-cover rounded">
                                @else
                                    <span class="text-gray-500 italic">Tidak ada</span>
                                @endif
                            </td>
                            <td class="py-2 px-4 border-b text-center space-x-2">
                                <a href="{{ route('admin.equipment.edit', $alat->id) }}"
                                    class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-md text-sm">Edit</a>

                                <form action="{{ route('admin.equipment.destroy', $alat->id) }}" method="POST"
                                    class="inline-block" onsubmit="return confirm('Yakin ingin menghapus alat ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-md text-sm">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-3 text-gray-500 italic">
                                Belum ada data alat yang tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
@endsection