@extends('layouts.viewcam')

@section('title', 'Detail Pembayaran')

@section('content')

    <div class="max-w-3xl mx-auto mt-10 p-6">

        <h1
            class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-amber-600 to-orange-600 mb-6">
            Detail Pembayaran
        </h1>

        <div class="bg-white rounded-2xl shadow-xl p-6 border border-amber-200">

            <!-- Status -->
            <div class="mb-5">
                <p class="text-gray-700 font-semibold text-lg">Status Pembayaran:</p>

                @if($payment->status === 'waiting_payment')
                    <span class="px-4 py-2 bg-yellow-400 text-white rounded-full text-sm font-bold">
                        Menunggu Pembayaran
                    </span>
                @elseif($payment->status === 'paid')
                    <span class="px-4 py-2 bg-green-500 text-white rounded-full text-sm font-bold">
                        Pembayaran Berhasil ✔
                    </span>
                @else
                    <span class="px-4 py-2 bg-red-500 text-white rounded-full text-sm font-bold">
                        {{ ucfirst($payment->status) }}
                    </span>
                @endif
            </div>

            <!-- Countdown -->
            @if($payment->expiry_time)
                <div class="mb-6">
                    <p class="text-gray-700 font-semibold">Waktu Kadaluarsa:</p>
                    <p id="countdown" class="text-xl font-bold text-red-600 mt-1"></p>
                </div>
            @endif


            <!-- BANK TRANSFER -->
            @if($payment->payment_type === 'bank')
                <div class="p-5 bg-gray-50 border rounded-xl mb-5">
                    <p class="font-bold text-gray-800">Virtual Account:</p>

                    @if($payment->va_number)
                        <p class="text-3xl font-bold text-amber-600 mt-2 tracking-widest">{{ $payment->va_number }}</p>
                    @else
                        <p class="text-red-600 font-semibold">VA number belum tersedia</p>
                    @endif

                    <p class="text-gray-500 mt-2">Transfer sesuai nominal yang tertera. Pembayaran otomatis diverifikasi.</p>
                </div>
            @endif


            <!-- QRIS -->
            @if($payment->payment_type === 'qris')
                <div class="p-5 bg-gray-50 border rounded-xl text-center">
                    <p class="font-bold text-gray-800 mb-3">Scan QRIS</p>

                    @if($payment->qr_url)
                        <img src="{{ $payment->qr_url }}" class="w-64 h-64 mx-auto border rounded-xl shadow-md">
                    @else
                        <p class="text-red-600 font-semibold">QRIS belum tersedia</p>
                    @endif

                    <p class="text-gray-500 mt-3 text-sm">Gunakan aplikasi apa saja (Dana, OVO, GoPay, Shopee, dll).</p>
                </div>
            @endif


            <!-- E-WALLET -->
            @if(in_array($payment->payment_type, ['gopay', 'shopeepay']))
                <div class="p-5 bg-gray-50 border rounded-xl text-center">
                    <p class="font-bold text-gray-800 mb-3">{{ strtoupper($payment->payment_type) }} QR</p>

                    @if($payment->qr_url)
                        <img src="{{ $payment->qr_url }}" class="w-64 h-64 mx-auto border rounded-xl shadow-md">
                    @else
                        <p class="text-red-600 font-semibold">QR belum tersedia</p>
                    @endif
                </div>
            @endif


            <!-- CASH -->
            @if($payment->payment_type === 'cash')
                <div class="p-5 bg-gray-50 border rounded-xl text-center">
                    <p class="font-bold text-gray-800 mb-3">QR Verifikasi Cash</p>

                    @if($payment->qr_image)
                        <img src="{{ $payment->qr_image }}" class="w-64 h-64 mx-auto border rounded-xl shadow-md">
                    @else
                        <p class="text-red-600 font-semibold">QR tidak ditemukan</p>
                    @endif

                    <p class="text-gray-600 text-sm mt-3">
                        Tunjukkan QR ini ke admin saat pengambilan barang.
                    </p>
                </div>
            @endif

            <a href="{{ route('rental.myRentals') }}" class="mt-8 block w-full text-center bg-gradient-to-r from-amber-500 to-orange-500 
                           text-white py-3 rounded-xl font-bold shadow-md hover:shadow-xl transition">
                Kembali ke Riwayat
            </a>

        </div>

    </div>


    @if($payment->expiry_time)
        <script>
            function countdown() {
                let expiry = new Date("{{ $payment->expiry_time }}").getTime();
                let x = setInterval(() => {
                    let now = new Date().getTime();
                    let diff = expiry - now;

                    if (diff <= 0) {
                        clearInterval(x);
                        document.getElementById("countdown").innerHTML = "Waktu habis ❌";
                        return;
                    }

                    let m = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                    let s = Math.floor((diff % (1000 * 60)) / 1000);

                    document.getElementById("countdown").innerHTML = m + "m " + s + "s";
                }, 1000);
            }

            countdown();
        </script>
    @endif

@endsection