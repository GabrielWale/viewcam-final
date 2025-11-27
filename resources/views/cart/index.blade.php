@extends('layouts.viewcam')
@section('title', 'Keranjang')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-amber-50 via-yellow-50 to-orange-50">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12">

            <!-- Header -->
            <div class="text-center mb-12">
                <div
                    class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-amber-400 to-orange-500 rounded-full mb-4 shadow-lg">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z">
                        </path>
                    </svg>
                </div>
                <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-2">Keranjang Saya</h1>
                <p class="text-gray-600 text-lg">Kelola item yang ingin Anda sewa</p>
            </div>

            <!-- Success Message -->
            @if(session('success'))
                <div class="max-w-4xl mx-auto mb-8 animate-fade-in">
                    <div
                        class="bg-gradient-to-r from-green-500 to-emerald-500 text-white px-6 py-4 rounded-2xl shadow-xl flex items-center space-x-3">
                        <svg class="w-6 h-6 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            <!-- Cart Grid -->
            <div class="max-w-7xl mx-auto">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">

                    @forelse ($cart as $item)

                        <!-- Card Item -->
                        <div
                            class="bg-white rounded-3xl shadow-xl overflow-hidden transform hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 group">

                            <!-- Image -->
                            <div class="relative overflow-hidden h-56">
                                <img src="{{ asset('storage/' . $item['gambar']) }}"
                                    class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                    alt="{{ $item['nama'] }}">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity">
                                </div>
                            </div>

                            <div class="p-6">
                                <h3
                                    class="text-xl font-bold text-gray-800 mb-3 line-clamp-2 group-hover:text-amber-600 transition-colors">
                                    {{ $item['nama'] }}
                                </h3>

                                <!-- Price -->
                                <div
                                    class="inline-flex items-center bg-gradient-to-r from-amber-400 to-orange-500 text-white px-4 py-2 rounded-full mb-6 shadow-md">
                                    <span class="font-bold text-lg">Rp {{ number_format($item['harga'], 0, ',', '.') }}</span>
                                    <span class="text-sm ml-1 opacity-90">/ 24 jam</span>
                                </div>

                                <!-- Actions -->
                                <div class="flex gap-3">
                                    <a href="{{ route('rental.create', $item['id']) }}"
                                        class="flex-1 bg-gradient-to-r from-amber-500 to-orange-500 text-white px-6 py-3 rounded-xl font-semibold shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 text-center">
                                        Sewa Sekarang
                                    </a>

                                    <form action="{{ route('cart.remove', $item['id']) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="h-full px-4 bg-red-500 text-white rounded-xl font-semibold shadow-lg hover:bg-red-600 hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200"
                                            onclick="return confirm('Yakin ingin menghapus item ini?')">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                    @empty

                        <!-- Empty State -->
                        <div class="col-span-3 flex flex-col items-center justify-center py-20">
                            <div class="bg-white rounded-3xl shadow-2xl p-12 text-center max-w-md">
                                <div class="inline-flex items-center justify-center w-24 h-24 bg-gray-100 rounded-full mb-6">
                                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                    </svg>
                                </div>
                                <h3 class="text-2xl font-bold text-gray-800 mb-3">Keranjang Masih Kosong</h3>
                                <p class="text-gray-600 mb-6">Belum ada item yang ditambahkan ke keranjang Anda</p>
                                <a href="{{ route('home') }}"
                                    class="inline-flex items-center space-x-2 bg-gradient-to-r from-amber-500 to-orange-500 text-white px-8 py-3 rounded-xl font-semibold shadow-lg">
                                    Mulai Belanja
                                </a>
                            </div>
                        </div>

                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <style>
        @keyframes fade-in {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fade-in 0.5s ease-out;
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
@endsection