@extends('layouts.admin')

@section('title', 'Tambah Pengguna')

@section('content')
    <div class="max-w-2xl mx-auto bg-white p-6 rounded-xl shadow-md">

        {{-- Header --}}
        <h2 class="text-2xl font-semibold text-gray-800 mb-4">➕ Tambah Pengguna Baru</h2>

        {{-- Notifikasi validasi --}}
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 px-4 py-2 rounded-lg mb-4 border border-red-300">
                <strong>Terjadi kesalahan:</strong>
                <ul class="list-disc pl-6 mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form tambah pengguna --}}
        <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-gray-700 font-medium">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-yellow-400 focus:border-yellow-400"
                    required>
            </div>

            <div>
                <label class="block text-gray-700 font-medium">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-yellow-400 focus:border-yellow-400"
                    required>
            </div>

            <div>
                <label class="block text-gray-700 font-medium">Password</label>
                <input type="password" name="password"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-yellow-400 focus:border-yellow-400"
                    minlength="6" required>
                <p class="text-sm text-gray-500 mt-1">Minimal 6 karakter.</p>
            </div>

            {{-- Tombol aksi --}}
            <div class="flex justify-between items-center mt-6">
                <a href="{{ route('admin.users.index') }}"
                    class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-lg transition">
                    ⬅ Kembali
                </a>

                <button type="submit"
                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-2 rounded-lg shadow transition">
                    💾 Simpan Pengguna
                </button>
            </div>
        </form>
    </div>
@endsection