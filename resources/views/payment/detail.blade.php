@extends('layouts.viewcam')

@section('title', 'Detail Pembayaran')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-amber-50 via-orange-50 to-yellow-50 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">

            <!-- Header Section -->
            <div class="text-center mb-8 animate-fade-in">
                <div class="inline-block">
                    <div class="flex items-center justify-center space-x-3 mb-3">
                        <div
                            class="bg-gradient-to-br from-green-400 to-emerald-500 p-3 rounded-2xl shadow-lg animate-bounce-slow">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h1
                            class="text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-amber-600 to-orange-600">
                            Detail Pembayaran
                        </h1>
                    </div>
                    <p class="text-gray-600 text-sm">Selesaikan pembayaran untuk melanjutkan proses peminjaman</p>
                </div>
            </div>

            @if(session('success'))
                <div class="mb-6 animate-slide-down">
                    <div
                        class="bg-gradient-to-r from-green-400 to-emerald-500 text-white px-6 py-4 rounded-2xl shadow-lg flex items-center space-x-4">
                        <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            <!-- Main Content Card -->
            <div class="bg-white rounded-3xl shadow-2xl overflow-hidden animate-slide-up">

                <!-- Status Bar -->
                <div class="bg-gradient-to-r from-amber-500 to-orange-500 px-8 py-4">
                    <div class="flex items-center justify-between text-white">
                        <div class="flex items-center space-x-3">
                            <div class="bg-white/20 p-2 rounded-lg backdrop-blur-sm">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <span class="font-semibold">Order ID: {{ $payment->order_id }}</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <div class="w-2 h-2 bg-green-300 rounded-full animate-pulse"></div>
                            <span class="text-sm font-medium">{{ ucfirst($payment->status) }}</span>
                        </div>
                    </div>
                </div>

                <div class="p-8">

                    <!-- Equipment Info Card -->
                    <div class="mb-8 p-6 bg-gradient-to-br from-amber-50 to-orange-50 rounded-2xl border-2 border-amber-200 shadow-md animate-slide-up"
                        style="animation-delay: 0.1s;">
                        <div class="flex items-start space-x-4">
                            <div
                                class="bg-gradient-to-br from-amber-400 to-orange-500 p-4 rounded-2xl shadow-lg flex-shrink-0">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                                    </path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-amber-600 font-semibold text-sm uppercase tracking-wide mb-1">Alat yang
                                    Dipinjam</p>
                                <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $payment->rental->equipment->nama }}
                                </h3>
                                <div class="flex items-center space-x-2">
                                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                        </path>
                                    </svg>
                                    <span class="text-3xl font-extrabold text-green-600">
                                        Rp {{ number_format($payment->rental->total_harga, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Method Section -->
                    <div class="animate-slide-up" style="animation-delay: 0.2s;">
                        <div class="flex items-center space-x-3 mb-6">
                            <div class="bg-amber-100 p-2 rounded-xl">
                                <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z">
                                    </path>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-800">Metode Pembayaran</h3>
                        </div>

                        @if($payment->payment_type === 'cash')

                            <!-- CASH Payment -->
                            <div
                                class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl p-8 border-2 border-green-200 shadow-lg">
                                <div class="text-center">
                                    <div class="inline-block bg-green-100 p-4 rounded-full mb-4">
                                        <svg class="w-16 h-16 text-green-600" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                                            </path>
                                        </svg>
                                    </div>
                                    <h4 class="text-2xl font-bold text-green-700 mb-2">Bayar di Tempat (CASH)</h4>
                                    <p class="text-gray-600 mb-6">Tunjukkan kode verifikasi ini kepada admin saat mengambil alat
                                    </p>

                                    <div class="bg-white rounded-2xl p-8 shadow-xl border-2 border-green-300 mb-4">
                                        <p class="text-sm text-gray-500 font-medium mb-2 uppercase tracking-wider">Kode
                                            Verifikasi</p>
                                        <div
                                            class="text-5xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-emerald-600 tracking-wider mb-4 select-all">
                                            {{ $payment->kode_verifikasi }}
                                        </div>
                                        <button onclick="copyCode('{{ $payment->kode_verifikasi }}')"
                                            class="mt-4 inline-flex items-center space-x-2 px-6 py-3 bg-gradient-to-r from-green-500 to-emerald-600 text-white font-bold rounded-xl shadow-md hover:shadow-xl hover:scale-105 transition-all duration-300">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z">
                                                </path>
                                            </svg>
                                            <span>Salin Kode</span>
                                        </button>
                                    </div>

                                    <div class="bg-blue-50 rounded-xl p-4 border border-blue-200">
                                        <div class="flex items-start space-x-3">
                                            <svg class="w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            <div class="text-sm text-blue-800 text-left">
                                                <p class="font-semibold mb-1">Petunjuk Pembayaran:</p>
                                                <ul class="space-y-1 text-blue-700">
                                                    <li>• Simpan kode verifikasi ini dengan baik</li>
                                                    <li>• Tunjukkan kode saat pengambilan alat</li>
                                                    <li>• Bayar tunai sesuai nominal yang tertera</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        @else

                            <!-- Digital Payment -->
                            <div class="space-y-6">

                                <!-- QRIS Payment -->
                                @if($payment->payment_type === 'qris')
                                    <div
                                        class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl p-8 border-2 border-purple-200 shadow-lg">
                                        <div class="text-center">
                                            <div class="inline-block bg-purple-100 p-4 rounded-full mb-4">
                                                <svg class="w-12 h-12 text-purple-600" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z">
                                                    </path>
                                                </svg>
                                            </div>
                                            <h4 class="text-2xl font-bold text-purple-700 mb-2">QRIS Payment</h4>
                                            <p class="text-gray-600 mb-6">Scan QR code di bawah ini menggunakan aplikasi pembayaran
                                                favorit Anda</p>

                                            <div class="bg-white rounded-2xl p-6 shadow-xl inline-block border-4 border-purple-300">
                                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data={{ urlencode($payment->qr_url) }}"
                                                    class="w-64 h-64 mx-auto rounded-xl shadow-lg" alt="QR Code">
                                            </div>

                                            <div class="mt-6 flex flex-wrap justify-center gap-3">
                                                <span
                                                    class="px-4 py-2 bg-purple-100 text-purple-700 font-semibold rounded-full text-sm">GoPay</span>
                                                <span
                                                    class="px-4 py-2 bg-purple-100 text-purple-700 font-semibold rounded-full text-sm">OVO</span>
                                                <span
                                                    class="px-4 py-2 bg-purple-100 text-purple-700 font-semibold rounded-full text-sm">DANA</span>
                                                <span
                                                    class="px-4 py-2 bg-purple-100 text-purple-700 font-semibold rounded-full text-sm">ShopeePay</span>
                                                <span
                                                    class="px-4 py-2 bg-purple-100 text-purple-700 font-semibold rounded-full text-sm">LinkAja</span>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <!-- Virtual Account -->
                                @if($payment->payment_type === 'bank')
                                    <div
                                        class="bg-gradient-to-br from-blue-50 to-cyan-50 rounded-2xl p-8 border-2 border-blue-200 shadow-lg">
                                        <div class="text-center mb-6">
                                            <div class="inline-block bg-blue-100 p-4 rounded-full mb-4">
                                                <svg class="w-12 h-12 text-blue-600" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path>
                                                </svg>
                                            </div>
                                            <h4 class="text-2xl font-bold text-blue-700 mb-2">Virtual Account</h4>
                                            <p class="text-gray-600 mb-6">Transfer ke nomor Virtual Account di bawah ini</p>
                                        </div>

                                        <div class="bg-white rounded-2xl p-8 shadow-xl border-2 border-blue-300">
                                            <p class="text-sm text-gray-500 font-medium mb-2 uppercase tracking-wider">Nomor Virtual
                                                Account</p>
                                            <div
                                                class="text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-cyan-600 tracking-wider mb-4 select-all">
                                                {{ $payment->va_number }}
                                            </div>
                                            <button onclick="copyVA('{{ $payment->va_number }}')"
                                                class="mt-4 inline-flex items-center space-x-2 px-6 py-3 bg-gradient-to-r from-blue-500 to-cyan-600 text-white font-bold rounded-xl shadow-md hover:shadow-xl hover:scale-105 transition-all duration-300">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z">
                                                    </path>
                                                </svg>
                                                <span>Salin Nomor VA</span>
                                            </button>
                                        </div>

                                        <div class="mt-6 bg-yellow-50 rounded-xl p-4 border border-yellow-200">
                                            <div class="flex items-start space-x-3">
                                                <svg class="w-5 h-5 text-yellow-600 flex-shrink-0 mt-0.5" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                                                    </path>
                                                </svg>
                                                <div class="text-sm text-yellow-800 text-left">
                                                    <p class="font-semibold mb-1">Petunjuk Transfer:</p>
                                                    <ul class="space-y-1 text-yellow-700">
                                                        <li>• Transfer tepat sesuai nominal yang tertera</li>
                                                        <li>• Jangan menambah atau mengurangi nominal</li>
                                                        <li>• Pembayaran otomatis terverifikasi dalam 1-2 menit</li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <!-- E-wallet (GoPay/ShopeePay) -->
                                @if(in_array($payment->payment_type, ['gopay', 'shopeepay']))
                                    @php
                                        $isGopay = $payment->payment_type === 'gopay';
                                        $colorFrom = $isGopay ? 'cyan' : 'orange';
                                        $colorTo = $isGopay ? 'blue' : 'red';
                                        $icon = $isGopay ? '💙' : '🟠';
                                        $name = $isGopay ? 'GoPay' : 'ShopeePay';
                                    @endphp

                                    <div
                                        class="bg-gradient-to-br from-{{ $colorFrom }}-50 to-{{ $colorTo }}-50 rounded-2xl p-8 border-2 border-{{ $colorFrom }}-200 shadow-lg">
                                        <div class="text-center">
                                            <div class="text-6xl mb-4">{{ $icon }}</div>
                                            <h4 class="text-2xl font-bold text-{{ $colorFrom }}-700 mb-2">{{ $name }} Payment</h4>
                                            <p class="text-gray-600 mb-6">Klik tombol di bawah untuk melanjutkan pembayaran melalui
                                                aplikasi {{ $name }}</p>

                                            @if($payment->redirect_url)
                                                <a href="{{ $payment->redirect_url }}" target="_blank"
                                                    class="inline-flex items-center space-x-3 px-8 py-4 bg-gradient-to-r from-{{ $colorFrom }}-500 to-{{ $colorTo }}-600 text-white font-bold text-lg rounded-2xl shadow-xl hover:shadow-2xl hover:scale-105 active:scale-95 transition-all duration-300">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                                    </svg>
                                                    <span>Bayar dengan {{ $name }}</span>
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14">
                                                        </path>
                                                    </svg>
                                                </a>
                                            @endif

                                            @if($payment->qr_url)
                                                <div class="mt-6">
                                                    <p class="text-gray-600 text-sm mb-4">Atau scan QR Code ini:</p>
                                                    <div
                                                        class="bg-white rounded-2xl p-4 shadow-xl inline-block border-4 border-{{ $colorFrom }}-300">
                                                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data={{ urlencode($payment->qr_url) }}"
                                                            class="w-48 h-48 rounded-xl" alt="{{ $name }} QR Code">
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endif

                            </div>

                        @endif

                    </div>

                    <!-- Countdown Timer -->
                    @if($payment->payment_type !== 'cash')
                        <div class="mt-8 bg-gradient-to-r from-red-50 to-orange-50 rounded-2xl p-6 border-2 border-red-200 shadow-lg animate-slide-up"
                            style="animation-delay: 0.3s;">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <div class="bg-red-100 p-3 rounded-xl">
                                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-gray-600 text-sm font-medium">Batas Waktu Pembayaran</p>
                                        <p class="text-2xl font-extrabold text-red-600" id="countdown">Loading...</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs text-gray-500">Expired pada</p>
                                    <p class="text-sm font-semibold text-gray-700">
                                        {{ \Carbon\Carbon::parse($payment->expiry_time)->format('d M Y, H:i') }}
                                    </p>
                                </div>
                            </div>

                            <!-- Progress Bar -->
                            <div class="mt-4 bg-white rounded-full h-2 overflow-hidden">
                                <div id="progressBar"
                                    class="bg-gradient-to-r from-red-500 to-orange-500 h-full transition-all duration-1000 ease-linear"
                                    style="width: 100%"></div>
                            </div>
                        </div>
                    @endif

                    <!-- Action Buttons -->
                    <div class="mt-8 flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('rental.myRentals') }}"
                            class="flex-1 inline-flex items-center justify-center space-x-2 px-6 py-4 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-2xl shadow-md hover:shadow-lg transition-all duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                </path>
                            </svg>
                            <span>Lihat Riwayat</span>
                        </a>
                        <a href="{{ route('home') }}"
                            class="flex-1 inline-flex items-center justify-center space-x-2 px-6 py-4 bg-gradient-to-r from-amber-500 to-orange-500 text-white font-bold rounded-2xl shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                                </path>
                            </svg>
                            <span>Kembali ke Home</span>
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes bounceSlow {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .animate-fade-in {
            animation: fadeIn 0.6s ease-out;
        }

        .animate-slide-up {
            animation: slideUp 0.7s ease-out;
            animation-fill-mode: both;
        }

        .animate-slide-down {
            animation: slideDown 0.5s ease-out;
        }

        .animate-bounce-slow {
            animation: bounceSlow 2s ease-in-out infinite;
        }

        .select-all {
            user-select: all;
        }

        /* Pulse animation untuk status */
        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.5;
            }
        }
    </style>

    <script>
        // Timer countdown dengan progress bar
        @if($payment->payment_type !== 'cash' && $payment->expiry_time)
            let deadline = new Date("{{ $payment->expiry_time }}").getTime();
            let totalTime = deadline - Date.now();

            let countdownInterval = setInterval(function () {
                let now = new Date().getTime();
                let distance = deadline - now;

                // Hitung waktu
                let hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                let minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                let seconds = Math.floor((distance % (1000 * 60)) / 1000);

                // Format display
                let display = '';
                if (hours > 0) {
                    display += hours + "j ";
                }
                display += minutes + "m " + seconds + "s";

                document.getElementById("countdown").innerHTML = display;

                // Update progress bar
                let percentage = (distance / totalTime) * 100;
                let progressBar = document.getElementById("progressBar");
                if (progressBar) {
                    progressBar.style.width = percentage + "%";

                    // Ubah warna berdasarkan waktu tersisa
                    if (percentage < 20) {
                        progressBar.className = "bg-gradient-to-r from-red-600 to-red-500 h-full transition-all duration-1000 ease-linear";
                    } else if (percentage < 50) {
                        progressBar.className = "bg-gradient-to-r from-orange-600 to-orange-500 h-full transition-all duration-1000 ease-linear";
                    }
                }

                // Ketika waktu habis
                if (distance < 0) {
                    clearInterval(countdownInterval);
                    document.getElementById("countdown").innerHTML = "⏰ Waktu Habis!";
                    if (progressBar) {
                        progressBar.style.width = "0%";
                    }

                    // Tampilkan notifikasi
                    showExpiredNotification();
                }
            }, 1000);

            function showExpiredNotification() {
                // Buat notifikasi expired
                const notification = document.createElement('div');
                notification.className = 'fixed top-4 right-4 bg-red-500 text-white px-6 py-4 rounded-2xl shadow-2xl z-50 animate-slide-down';
                notification.innerHTML = `
                                                    <div class="flex items-center space-x-3">
                                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                        </svg>
                                                        <div>
                                                            <p class="font-bold">Pembayaran Expired!</p>
                                                            <p class="text-sm">Silakan buat pemesanan baru.</p>
                                                        </div>
                                                    </div>
                                                `;
                document.body.appendChild(notification);

                // Hapus setelah 5 detik
                setTimeout(() => notification.remove(), 5000);
            }
        @endif

            // Fungsi copy kode verifikasi
            function copyCode(code) {
                navigator.clipboard.writeText(code).then(() => {
                    showToast('✅ Kode berhasil disalin!', 'success');
                }).catch(() => {
                    showToast('❌ Gagal menyalin kode', 'error');
                });
            }

        // Fungsi copy VA number
        function copyVA(vaNumber) {
            navigator.clipboard.writeText(vaNumber).then(() => {
                showToast('✅ Nomor VA berhasil disalin!', 'success');
            }).catch(() => {
                showToast('❌ Gagal menyalin nomor VA', 'error');
            });
        }

        // Toast notification
        function showToast(message, type = 'success') {
            const toast = document.createElement('div');
            const bgColor = type === 'success' ? 'bg-green-500' : 'bg-red-500';

            toast.className = `fixed bottom-4 right-4 ${bgColor} text-white px-6 py-4 rounded-2xl shadow-2xl z-50 animate-slide-up`;
            toast.innerHTML = `
                                <div class="flex items-center space-x-3">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    <span class="font-semibold">${message}</span>
                                </div>
                            `;

            document.body.appendChild(toast);

            // Hapus toast setelah 3 detik
            setTimeout(() => {
                toast.style.animation = 'slideDown 0.5s ease-out reverse';
                setTimeout(() => toast.remove(), 500);
            }, 3000);
        }

        // Auto refresh status pembayaran setiap 10 detik (untuk digital payment)
        @if($payment->payment_type !== 'cash')
            setInterval(() => {
                // Cek status pembayaran via AJAX
                fetch('{{ route("payment.show", $payment->id) }}', {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'success' || data.status === 'paid') {
                            // Redirect ke halaman success
                            window.location.href = '{{ route("rental.myRentals") }}';
                        }
                    })
                    .catch(error => console.log('Status check error:', error));
            }, 10000); // Check setiap 10 detik
        @endif
    </script>

@endsection