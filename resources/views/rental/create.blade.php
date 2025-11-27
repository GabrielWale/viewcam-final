@extends('layouts.viewcam')
@section('title', 'Form Peminjaman')

@section('content')

    <body class="bg-gradient-to-br from-amber-50 via-orange-50 to-yellow-100 min-h-screen py-8 px-4">

        <!-- Modal Berhasil -->
        <div id="successModal"
            class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 px-4">
            <div class="bg-white rounded-3xl p-8 max-w-md w-full text-center transform scale-95 transition-transform">
                <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-2">Peminjaman Berhasil!</h3>
                <p class="text-gray-600 mb-6">Kami akan menghubungi Anda untuk konfirmasi.</p>
                <button onclick="closeModal()"
                    class="bg-amber-500 hover:bg-amber-600 text-white px-8 py-3 rounded-xl font-semibold transition">
                    OK, Mengerti
                </button>
            </div>
        </div>

        <div class="max-w-6xl mx-auto">
            <div class="grid lg:grid-cols-2 gap-8">

                <!-- KIRI — INFO PRODUK -->
                <div class="fade-in">
                    <div class="bg-white rounded-3xl shadow-2xl p-8 border border-amber-100 sticky top-8">

                        <div class="flex items-center justify-between mb-6">
                            <span
                                class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold flex items-center pulse-available">
                                <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                                Tersedia
                            </span>

                            <div class="flex items-center text-amber-500">
                                <svg class="w-5 h-5 fill-current">
                                    <path d="M10 15l-5.8 3L5.3 11 1 7l6.6-1L10 0l2.9 6 6.6 1-4.3 4 1.1 6-5.8-3z" />
                                </svg>
                                <span class="ml-1 font-semibold">4.8</span>
                                <span class="text-gray-400 ml-1 text-sm">(124 ulasan)</span>
                            </div>
                        </div>

                        <div class="relative group mb-6">
                            <img src="{{ asset('storage/' . $alat->gambar) }}"
                                class="w-full h-80 object-cover rounded-2xl shadow-lg group-hover:scale-[1.02] transition-transform">

                            <div
                                class="absolute top-4 right-4 bg-red-500 text-white px-3 py-1 rounded-full shadow text-sm font-bold">
                                HOT 🔥
                            </div>
                        </div>

                        <h3 class="text-3xl font-bold text-gray-800 mb-2">{{ $alat->nama }}</h3>
                        <p class="text-gray-600 mb-6">
                            {{ $alat->deskripsi ?? 'Alat berkualitas premium untuk kebutuhan profesional & harian.' }}
                        </p>

                        <div class="bg-gradient-to-r from-amber-50 to-orange-50 rounded-2xl p-6 mb-6">
                            <div class="flex justify-between items-baseline">
                                <div>
                                    <p class="text-gray-600 text-sm">Harga Sewa</p>
                                    <p class="text-4xl font-bold text-amber-600">
                                        Rp {{ number_format($alat->harga_sewa, 0, ',', '.') }}
                                    </p>
                                    <p class="text-gray-500 text-sm">per 24 jam</p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- KANAN — FORM PEMINJAMAN -->
                <div class="fade-in" style="animation-delay: 0.15s;">
                    <div class="bg-white rounded-3xl shadow-2xl p-8 border border-amber-100">

                        <h2
                            class="text-3xl font-bold bg-gradient-to-r from-amber-600 to-orange-600 bg-clip-text text-transparent mb-8">
                            Form Peminjaman
                        </h2>

                        {{-- ======================== --}}
                        {{-- FORM DIMULAI DI SINI --}}
                        {{-- ======================== --}}

                        <form action="{{ route('rental.store') }}" method="POST" id="rentalForm" class="space-y-6">
                            @csrf

                            {{-- FIX: harus equipment_id --}}
                            <input type="hidden" name="equipment_id" value="{{ $alat->id }}">
                            <input type="hidden" id="daily_price" value="{{ $alat->harga_sewa }}">

                            <!-- TANGGAL -->
                            <div class="grid md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block font-semibold text-gray-700 mb-2">Tanggal Pinjam</label>
                                    <input type="date" id="startDate" name="tanggal_pinjam"
                                        value="{{ old('tanggal_pinjam') }}" onchange="calculateTotal()" required
                                        class="w-full px-4 py-3 border-2 rounded-xl border-gray-200 focus:border-amber-500">
                                </div>

                                <div>
                                    <label class="block font-semibold text-gray-700 mb-2">Tanggal Kembali</label>
                                    <input type="date" id="endDate" name="tanggal_kembali"
                                        value="{{ old('tanggal_kembali') }}" onchange="calculateTotal()" required
                                        class="w-full px-4 py-3 border-2 rounded-xl border-gray-200 focus:border-amber-500">
                                </div>
                            </div>

                            <!-- DURASI -->
                            <div id="durationInfo" class="hidden bg-blue-50 rounded-xl border-2 border-blue-200 p-4">
                                <div class="flex justify-between">
                                    <span class="font-medium text-gray-700">Durasi Sewa:</span>
                                    <span id="durationText" class="text-xl font-bold text-blue-600">0 Hari</span>
                                </div>
                            </div>

                            <!-- NAMA USER -->
                            <div>
                                <label class="block font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                                <input type="text" readonly value="{{ auth()->user()->name }}"
                                    class="w-full px-4 py-3 border-2 rounded-xl border-gray-300 bg-gray-100 cursor-not-allowed">
                            </div>

                            <!-- NOMOR HP -->
                            <div>
                                <label class="block font-semibold text-gray-700 mb-2">Nomor WhatsApp</label>
                                <input type="text" name="whatsapp" value="{{ auth()->user()->whatsapp ?? '' }}"
                                    placeholder="08xxxxxxxxxx" class="w-full px-4 py-3 border-2 rounded-xl border-gray-200">
                            </div>

                            <!-- CATATAN -->
                            <div>
                                <label class="block font-semibold text-gray-700 mb-2">Catatan (Opsional)</label>
                                <textarea name="catatan" rows="3"
                                    class="w-full px-4 py-3 border-2 rounded-xl border-gray-200"></textarea>
                            </div>

                            <!-- RINGKASAN HARGA -->
                            <div
                                class="bg-gradient-to-br from-amber-500 to-orange-500 rounded-2xl p-6 text-white shadow-xl">
                                <div class="space-y-3">

                                    <div class="flex justify-between items-center">
                                        <span class="text-amber-100">Biaya Sewa (<span id="summaryDays">0</span>
                                            hari)</span>
                                        <span class="font-semibold text-lg" id="summaryRental">Rp 0</span>
                                    </div>

                                    <div class="border-t border-amber-400 pt-3 flex justify-between items-center">
                                        <span class="text-xl font-bold">Total Bayar</span>
                                        <span class="text-3xl font-bold" id="summaryTotal">Rp 0</span>
                                    </div>

                                </div>
                            </div>

                            <!-- BUTTON -->
                            <div class="flex gap-4 pt-4">
                                <a href="{{ url()->previous() }}"
                                    class="flex-1 text-center px-6 py-4 border-2 border-gray-300 text-gray-700 font-semibold rounded-xl hover:bg-gray-50 transition">
                                    ← Kembali
                                </a>

                                <button type="submit"
                                    class="flex-1 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white font-bold px-6 py-4 rounded-xl shadow-lg hover:shadow-xl transform hover:scale-[1.02] flex items-center justify-center gap-2 transition-all">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Ajukan Peminjaman
                                </button>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>

        <script>
            const dailyPrice = Number(document.getElementById('daily_price').value);

            const today = new Date().toISOString().split('T')[0];
            document.getElementById('startDate').min = today;
            document.getElementById('endDate').min = today;

            function calculateTotal() {
                const start = new Date(document.getElementById('startDate').value);
                const end = new Date(document.getElementById('endDate').value);

                if (!isNaN(start) && !isNaN(end)) {

                    const diff = (end - start) / (1000 * 60 * 60 * 24);
                    if (diff < 1) {
                        document.getElementById('durationInfo').classList.add('hidden');
                        return;
                    }

                    const rentalCost = diff * dailyPrice;

                    document.getElementById('durationInfo').classList.remove('hidden');
                    document.getElementById('durationText').textContent = diff + ' hari';

                    document.getElementById('summaryDays').textContent = diff;
                    document.getElementById('summaryRental').textContent = 'Rp ' + rentalCost.toLocaleString('id-ID');
                    document.getElementById('summaryTotal').textContent = 'Rp ' + rentalCost.toLocaleString('id-ID');
                }
            }

            function closeModal() {
                document.getElementById('successModal').classList.add('hidden');
            }
        </script>

    </body>
@endsection