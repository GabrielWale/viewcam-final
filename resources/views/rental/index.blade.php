@extends('layouts.viewcam')

@section('title', 'Pilih Alat untuk Disewa')

@section('content')
    <div class="px-8 py-10 bg-gradient-to-b from-yellow-50 to-amber-100 min-h-screen">
        <h2 class="text-3xl font-bold text-amber-600 mb-6 text-center">🎥 Pilih Alat yang Ingin Kamu Sewa</h2>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-2 rounded-lg border border-green-300 mb-6 text-center font-medium">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            @foreach ($equipment as $alat)
                <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-lg transition-all duration-300">
                    <div class="h-52 relative">
                        @if ($alat->gambar)
                            <img src="{{ asset('storage/' . $alat->gambar) }}" alt="{{ $alat->nama }}"
                                class="w-full h-full object-cover">
                        @else
                            <div class="flex items-center justify-center h-full bg-gray-100 text-gray-400 italic">Tidak ada gambar
                            </div>
                        @endif
                        <span class="absolute top-3 right-3 bg-green-500 text-white text-xs px-3 py-1 rounded-full shadow">Stok:
                            {{ $alat->stok }}</span>
                    </div>

                    <div class="p-5 space-y-3">
                        <h3 class="text-lg font-bold text-gray-800">{{ $alat->nama }}</h3>
                        <p class="text-gray-500 text-sm">Kategori: <span
                                class="text-amber-500">{{ ucfirst($alat->kategori) }}</span></p>
                        <p class="text-yellow-600 font-semibold">Rp {{ number_format($alat->harga_sewa, 0, ',', '.') }} / 24 jam
                        </p>

                        <a href="{{ route('rental.show', $alat->id) }}" ...
                            class="block w-full text-center bg-amber-500 text-white font-semibold py-2 rounded-full hover:bg-amber-600 transition">
                            Sewa Sekarang
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection