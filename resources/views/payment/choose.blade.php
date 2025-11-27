@extends('layouts.viewcam')

@section('title', 'Pilih Metode Pembayaran')

@section('content')

    <div class="min-h-screen bg-gradient-to-br from-amber-50 via-orange-50 to-yellow-50 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">

            <!-- Header Section dengan Animasi -->
            <div class="text-center mb-10 animate-fade-in">
                <div class="inline-block">
                    <div class="flex items-center justify-center space-x-3 mb-3">
                        <div
                            class="bg-gradient-to-br from-amber-400 to-orange-500 p-3 rounded-2xl shadow-lg animate-bounce-slow">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z">
                                </path>
                            </svg>
                        </div>
                        <h1
                            class="text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-amber-600 to-orange-600">
                            Pilih Metode Pembayaran
                        </h1>
                    </div>
                    <p class="text-gray-600 text-sm">Pilih metode pembayaran yang paling nyaman untuk Anda</p>
                </div>
            </div>

            <!-- Detail Peminjaman Card -->
            <div class="bg-white rounded-3xl shadow-2xl p-8 border-2 border-amber-100 mb-8 animate-slide-up"
                style="animation-delay: 0.1s;">
                <div class="flex items-start space-x-4">
                    <div class="bg-gradient-to-br from-amber-400 to-orange-500 p-4 rounded-2xl shadow-lg flex-shrink-0">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                            </path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p class="text-gray-500 text-sm font-medium uppercase tracking-wide mb-3">Detail Peminjaman</p>
                        <div class="space-y-3">
                            <div
                                class="flex items-center justify-between p-4 bg-amber-50 rounded-xl border border-amber-100">
                                <div class="flex items-center space-x-3">
                                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                                        </path>
                                    </svg>
                                    <span class="text-gray-600 font-medium">Nama Alat</span>
                                </div>
                                <span class="font-bold text-gray-900 text-lg">{{ $rental->equipment->nama }}</span>
                            </div>
                            <div
                                class="flex items-center justify-between p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl border border-green-100">
                                <div class="flex items-center space-x-3">
                                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                        </path>
                                    </svg>
                                    <span class="text-gray-600 font-medium">Total Pembayaran</span>
                                </div>
                                <span class="font-extrabold text-green-600 text-2xl">
                                    Rp {{ number_format($rental->total_harga, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Methods Form -->
            <form action="{{ route('payment.create', $rental->id) }}" method="POST" id="paymentForm">
                @csrf

                <div class="bg-white rounded-3xl shadow-2xl p-8 border-2 border-amber-100 animate-slide-up"
                    style="animation-delay: 0.2s;">

                    <div class="mb-6">
                        <h2 class="text-xl font-bold text-gray-800 mb-2 flex items-center">
                            <svg class="w-6 h-6 text-amber-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                                </path>
                            </svg>
                            Metode Pembayaran
                        </h2>
                        <p class="text-gray-500 text-sm">Klik untuk memilih metode pembayaran favorit Anda</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <!-- BANK TRANSFER -->
                        <label class="group cursor-pointer payment-option">
                            <input type="radio" name="payment_type" value="bank" class="peer hidden" required>
                            <div
                                class="relative bg-gradient-to-br from-white to-blue-50 border-2 border-gray-200 peer-checked:border-blue-500 peer-checked:ring-4 peer-checked:ring-blue-100
                                                                rounded-2xl p-6 shadow-lg group-hover:shadow-2xl group-hover:-translate-y-1 transition-all duration-300 overflow-hidden">

                                <!-- Checkmark Icon (tampil saat dipilih) -->
                                <div
                                    class="absolute top-3 right-3 opacity-0 peer-checked:opacity-100 transition-opacity duration-300">
                                    <div class="bg-blue-500 rounded-full p-1">
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                                d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                </div>

                                <div class="flex items-start gap-4">
                                    <div
                                        class="bg-blue-100 p-3 rounded-xl flex-shrink-0 group-hover:scale-110 transition-transform duration-300">
                                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-bold text-gray-800 text-lg mb-1">Bank Transfer (VA)</p>
                                        <p class="text-gray-600 text-sm mb-2">Virtual Account otomatis</p>
                                        <div class="flex flex-wrap gap-2">
                                            <span
                                                class="px-2 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded-lg">BCA</span>
                                            <span
                                                class="px-2 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded-lg">Mandiri</span>
                                            <span
                                                class="px-2 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded-lg">BNI</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </label>

                        <!-- QRIS -->
                        <label class="group cursor-pointer payment-option">
                            <input type="radio" name="payment_type" value="qris" class="peer hidden">
                            <div
                                class="relative bg-gradient-to-br from-white to-purple-50 border-2 border-gray-200 peer-checked:border-purple-500 peer-checked:ring-4 peer-checked:ring-purple-100
                                                                rounded-2xl p-6 shadow-lg group-hover:shadow-2xl group-hover:-translate-y-1 transition-all duration-300 overflow-hidden">

                                <div
                                    class="absolute top-3 right-3 opacity-0 peer-checked:opacity-100 transition-opacity duration-300">
                                    <div class="bg-purple-500 rounded-full p-1">
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                                d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                </div>

                                <div class="flex items-start gap-4">
                                    <div
                                        class="bg-purple-100 p-3 rounded-xl flex-shrink-0 group-hover:scale-110 transition-transform duration-300">
                                        <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z">
                                            </path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-bold text-gray-800 text-lg mb-1">QRIS</p>
                                        <p class="text-gray-600 text-sm mb-2">Scan & bayar dalam hitungan detik</p>
                                        <span
                                            class="px-3 py-1 bg-purple-100 text-purple-700 text-xs font-semibold rounded-full">⚡
                                            Instan</span>
                                    </div>
                                </div>
                            </div>
                        </label>

                        <!-- GOPAY -->
                        <label class="group cursor-pointer payment-option">
                            <input type="radio" name="payment_type" value="gopay" class="peer hidden">
                            <div
                                class="relative bg-gradient-to-br from-white to-cyan-50 border-2 border-gray-200 peer-checked:border-cyan-500 peer-checked:ring-4 peer-checked:ring-cyan-100
                                                                rounded-2xl p-6 shadow-lg group-hover:shadow-2xl group-hover:-translate-y-1 transition-all duration-300 overflow-hidden">

                                <div
                                    class="absolute top-3 right-3 opacity-0 peer-checked:opacity-100 transition-opacity duration-300">
                                    <div class="bg-cyan-500 rounded-full p-1">
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                                d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                </div>

                                <div class="flex items-start gap-4">
                                    <div
                                        class="bg-cyan-100 p-3 rounded-xl flex-shrink-0 group-hover:scale-110 transition-transform duration-300">
                                        <svg class="w-8 h-8 text-cyan-600" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                            </path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-bold text-gray-800 text-lg mb-1">GoPay</p>
                                        <p class="text-gray-600 text-sm mb-2">Bayar pakai saldo GoPay</p>
                                        <div class="flex items-center space-x-2">
                                            <span
                                                class="px-3 py-1 bg-cyan-100 text-cyan-700 text-xs font-semibold rounded-full">💚
                                                Populer</span>
                                            <span
                                                class="px-3 py-1 bg-cyan-100 text-cyan-700 text-xs font-semibold rounded-full">Cepat</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </label>

                        <!-- SHOPEEPAY -->
                        <label class="group cursor-pointer payment-option">
                            <input type="radio" name="payment_type" value="shopeepay" class="peer hidden">
                            <div
                                class="relative bg-gradient-to-br from-white to-orange-50 border-2 border-gray-200 peer-checked:border-orange-500 peer-checked:ring-4 peer-checked:ring-orange-100
                                                                rounded-2xl p-6 shadow-lg group-hover:shadow-2xl group-hover:-translate-y-1 transition-all duration-300 overflow-hidden">

                                <div
                                    class="absolute top-3 right-3 opacity-0 peer-checked:opacity-100 transition-opacity duration-300">
                                    <div class="bg-orange-500 rounded-full p-1">
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                                d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                </div>

                                <div class="flex items-start gap-4">
                                    <div
                                        class="bg-orange-100 p-3 rounded-xl flex-shrink-0 group-hover:scale-110 transition-transform duration-300">
                                        <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-bold text-gray-800 text-lg mb-1">ShopeePay</p>
                                        <p class="text-gray-600 text-sm mb-2">Pembayaran instan tanpa ribet</p>
                                        <span
                                            class="px-3 py-1 bg-orange-100 text-orange-700 text-xs font-semibold rounded-full">🔥
                                            Praktis</span>
                                    </div>
                                </div>
                            </div>
                        </label>

                        <!-- CASH -->
                        <label class="group cursor-pointer payment-option md:col-span-2">
                            <input type="radio" name="payment_type" value="cash" class="peer hidden">
                            <div
                                class="relative bg-gradient-to-br from-white to-green-50 border-2 border-gray-200 peer-checked:border-green-500 peer-checked:ring-4 peer-checked:ring-green-100
                                                                rounded-2xl p-6 shadow-lg group-hover:shadow-2xl group-hover:-translate-y-1 transition-all duration-300 overflow-hidden">

                                <div
                                    class="absolute top-3 right-3 opacity-0 peer-checked:opacity-100 transition-opacity duration-300">
                                    <div class="bg-green-500 rounded-full p-1">
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                                d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                </div>

                                <div class="flex items-start gap-4">
                                    <div
                                        class="bg-green-100 p-3 rounded-xl flex-shrink-0 group-hover:scale-110 transition-transform duration-300">
                                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                                            </path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-bold text-gray-800 text-lg mb-1">Cash (Bayar di Tempat)</p>
                                        <p class="text-gray-600 text-sm mb-2">Bayar tunai saat pengambilan alat - Scan QR
                                            kasir</p>
                                        <div class="flex items-center space-x-2">
                                            <span
                                                class="px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">💵
                                                Tunai</span>
                                            <span
                                                class="px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">Bayar
                                                Nanti</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </label>

                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full mt-8 bg-gradient-to-r from-amber-500 via-orange-500 to-orange-600 text-white 
                                                           py-4 rounded-2xl font-bold text-lg shadow-xl hover:shadow-2xl 
                                                           hover:scale-[1.02] active:scale-[0.98] transition-all duration-300
                                                           flex items-center justify-center space-x-3 group">
                        <span>Lanjutkan Pembayaran</span>
                        <svg class="w-6 h-6 group-hover:translate-x-1 transition-transform duration-300" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </button>

                    <!-- Info Footer -->
                    <div class="mt-6 p-4 bg-blue-50 rounded-xl border border-blue-100">
                        <div class="flex items-start space-x-3">
                            <svg class="w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <div class="text-sm text-blue-800">
                                <p class="font-semibold mb-1">Informasi Pembayaran</p>
                                <p class="text-blue-700">Pembayaran akan diproses secara otomatis. Anda akan menerima
                                    konfirmasi setelah pembayaran berhasil.</p>
                            </div>
                        </div>
                    </div>

                </div>

            </form>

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

        .animate-bounce-slow {
            animation: bounceSlow 2s ease-in-out infinite;
        }

        .payment-option:hover .peer~div {
            transform: translateY(-2px);
        }

        /* Smooth radio button selection */
        input[type="radio"]:checked+div {
            animation: selectPulse 0.4s ease-out;
        }

        @keyframes selectPulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.02);
            }

            100% {
                transform: scale(1);
            }
        }
    </style>

    <script>
        // Add ripple effect on click
        document.querySelectorAll('.payment-option').forEach(option => {
            option.addEventListener('click', function (e) {
                const ripple = document.createElement('div');
                ripple.style.position = 'absolute';
                ripple.style.borderRadius = '50%';
                ripple.style.background = 'rgba(251, 146, 60, 0.3)';
                ripple.style.width = ripple.style.height = '100px';
                ripple.style.left = e.offsetX - 50 + 'px';
                ripple.style.top = e.offsetY - 50 + 'px';
                ripple.style.animation = 'rippleEffect 0.6s ease-out';
                ripple.style.pointerEvents = 'none';

                this.querySelector('div').appendChild(ripple);

                setTimeout(() => ripple.remove(), 600);
            });
        });

        // Add CSS for ripple animation
        const style = document.createElement('style');
        style.textContent = `
                                    @keyframes rippleEffect {
                                        from {
                                            transform: scale(0);
                                            opacity: 1;
                                        }
                                        to {
                                            transform: scale(2);
                                            opacity: 0;
                                        }
                                    }
                                `;
        document.head.appendChild(style);
    </script>

    <script>
        // FIX: memastikan kartu yang diklik akan memilih radio button yg benar
        document.querySelectorAll('.payment-option').forEach(option => {
            option.addEventListener('click', function () {
                // uncheck semua
                document.querySelectorAll('input[name="payment_type"]').forEach(r => r.checked = false);

                // centang radio di dalam card ini
                const radio = this.querySelector('input[type="radio"]');
                if (radio) radio.checked = true;
            });
        });

        // Validasi: pastikan user sudah pilih metode
        document.getElementById('paymentForm').addEventListener('submit', function (e) {
            let selected = document.querySelector('input[name="payment_type"]:checked');
            if (!selected) {
                e.preventDefault();
                alert("Pilih metode pembayaran terlebih dahulu!");
            }
        });
    </script>

@endsection