@extends('layouts.admin')

@section('title', 'Kelola Pengguna')

@section('content')
    <div class="space-y-6">

        {{-- Judul halaman --}}
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-semibold text-gray-800"> Kelola Pengguna</h2>
            <a href="{{ route('admin.users.create') }}"
                class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg shadow transition">
                ➕ Tambah Pengguna
            </a>
        </div>

        {{-- Notifikasi sukses --}}
        @if(session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-2 rounded-lg border border-green-300">
                {{ session('success') }}
            </div>
        @endif

        {{-- Tabel pengguna --}}
        <div class="bg-white rounded-xl shadow p-5">
            <table class="w-full text-left border-collapse">
                <thead class="bg-yellow-100">
                    <tr>
                        <th class="border-b py-3 px-4">#</th>
                        <th class="border-b py-3 px-4">Nama</th>
                        <th class="border-b py-3 px-4">Email</th>
                        <th class="border-b py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $index => $user)
                        <tr class="hover:bg-yellow-50 transition">
                            <td class="py-2 px-4 border-b">{{ $index + 1 }}</td>
                            <td class="py-2 px-4 border-b">{{ $user->name }}</td>
                            <td class="py-2 px-4 border-b">{{ $user->email }}</td>
                            <td class="py-2 px-4 border-b text-center space-x-2">
                                <a href="{{ route('admin.users.edit', $user->id) }}"
                                    class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-md text-sm">Edit</a>

                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline-block"
                                    onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">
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
                            <td colspan="4" class="text-center py-3 text-gray-500 italic">
                                Belum ada pengguna yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
@endsection