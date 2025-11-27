@extends('layouts.viewcam')

@section('title', 'Detail Alat')

@section('content')
        <div class="bg-gradient-to-br from-amber-50 via-yellow-50 to-orange-50 min-h-screen py-12 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">

                {{-- Breadcrumb --}}
                <nav class="flex items-center space-x-2 text-sm mb-8 animate-fade-in">
                    <a href="{{ route('rental.index') }}" class="text-gray-500 hover:text-amber-600 transition">Beranda</a>
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                    <a href="{{ route('rental.index') }}" class="text-gray-500 hover:text-amber-600 transition">Katalog Alat</a>
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                    <span class="text-amber-600 font-medium">{{ $alat->nama }}</span>
                </nav>

                {{-- Main Card --}}
                <div class="bg-white rounded-3xl shadow-2xl overflow-hidden transform hover:shadow-3xl transition-all duration-300">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-0">

                        {{-- LEFT: IMAGE --}}
                        <div class="relative bg-gradient-to-br from-gray-50 to-gray-100 p-8 lg:p-12">
                            <div class="relative group">

                                @if ($alat->gambar)
                                    <div class="aspect-square rounded-2xl overflow-hidden shadow-xl ring-4 ring-amber-100 group-hover:ring-amber-200 transition-all duration-300">
                                        <img src="{{ asset('storage/' . $alat->gambar) }}" 
                                             alt="{{ $alat->nama }}"
                                             class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                                    </div>

                                    {{-- Zoom Overlay --}}
                                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                        <div class="bg-black/50 backdrop-blur-sm rounded-full p-4">
                                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7" />
                                            </svg>
                                        </div>
                                    </div>

                                @else
                                    <div class="aspect-square rounded-2xl bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center shadow-xl">
                                        <div class="text-center">
                                            <svg class="w-24 h-24 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            <p class="text-gray-500 font-medium">Tidak ada gambar</p>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            {{-- BADGES bawah gambar --}}
                            <div class="flex gap-3 mt-6">
                                <div class="flex-1 bg-white rounded-xl p-4 shadow-md border border-amber-100">
                                    <div class="flex items-center space-x-3">
                                        <div class="bg-green-100 p-2 rounded-lg">
                                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-500">Ketersediaan</p>
                                            <p class="text-sm font-bold text-gray-800">{{ $alat->stok }} Unit</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex-1 bg-white rounded-xl p-4 shadow-md border border-amber-100">
                                    <div class="flex items-center space-x-3">
                                        <div class="bg-amber-100 p-2 rounded-lg">
                                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-500">Per Hari</p>
                                            <p class="text-sm font-bold text-gray-800">24 Jam</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- RIGHT: DETAILS --}}
                        <div class="p-8 lg:p-12 flex flex-col justify-between">

                            <div>
                                {{-- Category --}}
                                <div class="inline-flex items-center space-x-2 bg-gradient-to-r from-amber-100 to-yellow-100 px-4 py-2 rounded-full mb-4">
                                    <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                    </svg>
                                    <span class="text-sm font-semibold text-amber-700">{{ ucfirst($alat->kategori) }}</span>
                                </div>

                                {{-- Title --}}
                                <h1 class="text-4xl lg:text-5xl font-extrabold text-gray-900 mb-4">
                                    {{ $alat->nama }}
                                </h1>

                                {{-- Rating --}}
                                {{-- Rating --}}
                                <div class="flex items-center space-x-2 mb-6">
                                    <div class="flex space-x-1">
                                        @php
                                            $avg = $alat->reviews->avg('rating') ?? 0;
                                        @endphp

                                        @for ($i = 1; $i <= 5; $i++)
                                            @if ($i <= $avg)
                                                <svg class="w-5 h-5 text-yellow-400 fill-current">
                                                    <path
                                                        d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                                </svg>
                                            @else
                                                <svg class="w-5 h-5 text-gray-300 fill-current">
                                                    <path
                                                        d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                                </svg>
                                            @endif
                                        @endfor
                                    </div>

                                    <span class="text-sm text-gray-600">
                                        ({{ number_format($avg, 1) }}/5 dari {{ $alat->reviews->count() }} ulasan)
                                    </span>
                                </div>


                                {{-- Description --}}
                                <div class="mb-8">
                                    <h3 class="text-lg font-bold text-gray-900 mb-3">Deskripsi Alat</h3>
                                    <p class="text-gray-600 leading-relaxed text-justify">
                                        {{ $alat->deskripsi ?? 'Alat berkualitas tinggi yang siap membantu kebutuhan proyek Anda.' }}
                                    </p>
                                </div>

                                {{-- Features --}}
                                <div class="grid grid-cols-2 gap-4 mb-8">
                                    @foreach ([
        ['Kondisi Prima', 'Terawat & Siap Pakai'],
        ['Fleksibel', 'Sewa Harian/Mingguan'],
        ['Support 24/7', 'Bantuan Kapan Saja'],
        ['Gratis Antar', 'Area Tertentu*'],
    ] as $f)
                                        <div class="flex items-start space-x-3">
                                            <svg class="w-5 h-5 text-green-500 mt-0.5 flex-shrink-0" fill="none"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12l2 2 4-4m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <div>
                                                <p class="text-sm font-semibold text-gray-800">{{ $f[0] }}</p>
                                                <p class="text-xs text-gray-500">{{ $f[1] }}</p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            {{-- PRICE & ACTION --}}
                            <div>
                                {{-- Price --}}
                                <div class="bg-gradient-to-br from-amber-50 to-yellow-50 rounded-2xl p-6 mb-6 border-2 border-amber-200">
                                    <div class="flex items-end justify-between">
                                        <div>
                                            <p class="text-sm text-gray-600 mb-1">Harga Sewa</p>
                                            <div class="flex items-baseline space-x-2">
                                                <span class="text-4xl font-extrabold text-amber-600">
                                                    Rp {{ number_format($alat->harga_sewa, 0, ',', '.') }}
                                                </span>
                                                <span class="text-gray-500 text-sm">/ 24 jam</span>
                                            </div>
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-500 mb-1">Hemat hingga</p>
                                            <span class="inline-block bg-red-500 text-white text-xs font-bold px-3 py-1 rounded-full">
                                                15% OFF
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                {{-- ACTION BUTTONS --}}
    <a href="{{ route('rental.prepare', ['id' => $alat->id]) }}"
       class="group relative w-full bg-gradient-to-r from-amber-500 to-yellow-500 hover:from-amber-600 hover:to-yellow-600 text-white font-bold py-4 px-6 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center space-x-3 overflow-hidden">

        <div class="absolute inset-0 bg-white/20 transform -skew-x-12 -translate-x-full group-hover:translate-x-full transition-transform duration-700"></div>

        <svg class="w-5 h-5 relative z-10" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M13 10V3L4 14h7v7l9-11h-7z" />
        </svg>

        <span class="relative z-10">Sewa Sekarang</span>
    </a>


                                <div class="grid grid-cols-2 gap-3 mt-3">
                                    <a href="{{ route('cart.add', $alat->id) }}"
                                        class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-3 rounded-lg text-center shadow-md transition flex items-center justify-center space-x-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                        </svg>
                                        <span>Tambah ke Keranjang</span>
                                    </a>

                                    <a href="javascript:history.back()"
                                        class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3 rounded-lg text-center shadow-md transition flex items-center justify-center space-x-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                        </svg>
                                        <span>Kembali</span>
                                    </a>
                                </div>

                                {{-- TRUST BADGES --}}
                                <div class="mt-6 flex items-center justify-center space-x-6 text-xs text-gray-500">
                                    <div class="flex items-center space-x-1">
                                        <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                        </svg>
                                        <span>Pembayaran Aman</span>
                                    </div>
                                    <div class="flex items-center space-x-1">
                                        <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                        </svg>
                                        <span>Garansi Kualitas</span>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- EXTRA INFO --}}
                    <div class="p-8 grid grid-cols-1 md:grid-cols-3 gap-6 bg-gray-50">
                        @foreach ([
        ['blue', 'Proses Cepat', 'Booking dalam hitungan menit, alat siap digunakan.'],
        ['purple', 'Terpercaya', 'Ribuan pelanggan puas dengan layanan kami.'],
        ['green', 'Support 24/7', 'Tim support siap membantu kapan saja.'],
    ] as $info)
                            <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition-shadow duration-300">
                                <div class="bg-{{ $info[0] }}-100 w-12 h-12 rounded-xl flex items-center justify-center mb-4">
                                    <svg class="w-6 h-6 text-{{ $info[0] }}-600" fill="none" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $info[1] }}</h3>
                                <p class="text-sm text-gray-600">{{ $info[2] }}</p>
                            </div>
                        @endforeach
                    </div>

                </div>
            </div>
        </div>
        {{-- REVIEW LIST --}}
<div class="mt-10 bg-white rounded-2xl shadow-xl p-8 max-w-4xl mx-auto">
    <h3 class="text-2xl font-bold text-gray-800 mb-4"> Ulasan Pengguna</h3>

    @forelse ($alat->reviews as $rev)
        <div class="border-b py-4">
            <p class="font-bold text-gray-800">{{ $rev->user->name }}</p>

            <p class="text-yellow-500">
                @for ($i = 1; $i <= $rev->rating; $i++)
                    ⭐
                @endfor
            </p>

            <p class="text-gray-700">{{ $rev->review }}</p>
            <p class="text-xs text-gray-400">{{ $rev->created_at->diffForHumans() }}</p>
        </div>
    @empty
        <p class="text-gray-500 italic">Belum ada ulasan.</p>
    @endforelse
</div>


        <style>
            @keyframes fade-in {
                from { opacity: 0; transform: translateY(-10px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .animate-fade-in { animation: fade-in 0.5s ease-out; }
            .shadow-3xl { box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); }
        </style>
@endsection