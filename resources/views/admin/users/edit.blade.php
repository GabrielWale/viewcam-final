@extends('layouts.admin')

@section('title', 'Edit Pengguna')

@section('content')
    <div class="max-w-2xl mx-auto bg-white p-6 rounded-xl shadow-md">

        {{-- Header --}}
        <h2 class="text-2xl font-semibold text-gray-800 mb-4"> Edit Data Pengguna</h2>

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

        {{-- Form edit --}}
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-gray-700 font-medium">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-yellow-400 focus:border-yellow-400"
                    required>
            </div>

            <div>
                <label class="block text-gray-700 font-medium">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-yellow-400 focus:border-yellow-400"
                    required>
            </div>

            <div>
                <label class="block text-gray-700 font-medium">Password (Opsional)</label>
                <input type="password" name="password"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-yellow-400 focus:border-yellow-400">
                <p class="text-sm text-gray-500 mt-1">Kosongkan jika tidak ingin mengganti password.</p>
            </div>

            {{-- Tombol aksi --}}
            <div class="flex justify-between items-center mt-6">
                <a href="{{ route('admin.users.index') }}"
                    class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-lg transition">
                    ⬅ Kembali
                </a>

                <button type="submit"
                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-2 rounded-lg shadow transition">
                    💾 Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection