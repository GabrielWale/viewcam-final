@extends('layouts.admin')

@section('title', 'Detail Peminjaman')

@section('content')
    <div class="bg-white p-6 rounded-2xl shadow-lg">

        {{-- HEADER --}}
        <div class="mb-6">
            <h2 class="text-3xl font-bold text-gray-800"> Detail Peminjaman</h2>
            <p class="text-gray-500 text-sm">Informasi lengkap transaksi penyewaan</p>
        </div>

        {{-- INFO USER & ALAT --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- USER --}}
            <div class="p-5 border rounded-xl bg-gray-50 shadow-sm">
                <h3 class="text-lg font-semibold text-gray-700 mb-3"> Penyewa</h3>
                <p><strong>Nama:</strong> {{ $rental->user->name }}</p>
                <p><strong>Email:</strong> {{ $rental->user->email }}</p>
            </div>

            {{-- ALAT --}}
            <div class="p-5 border rounded-xl bg-gray-50 shadow-sm">
                <h3 class="text-lg font-semibold text-gray-700 mb-3">Alat Disewa</h3>
                <p><strong>Nama Alat:</strong> {{ $rental->equipment->nama }}</p>
                <p><strong>Kategori:</strong> {{ $rental->equipment->kategori }}</p>
                <p><strong>Harga Sewa / Hari:</strong> Rp{{ number_format($rental->equipment->harga_sewa, 0, ',', '.') }}
                </p>
            </div>

        </div>


        {{-- DURASI --}}
        <div class="mt-6 p-5 border rounded-xl bg-gray-50 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-700 mb-3"> Durasi Sewa</h3>
            <p><strong>Tanggal Mulai:</strong> {{ $rental->tanggal_mulai }}</p>
            <p><strong>Tanggal Selesai:</strong> {{ $rental->tanggal_selesai }}</p>
            <p><strong>Total Hari:</strong> {{ $rental->total_hari }} hari</p>
            <p class="text-green-600 font-bold text-xl mt-2">
                Total Harga: Rp{{ number_format($rental->total_harga, 0, ',', '.') }}
            </p>
        </div>


        {{-- PEMBAYARAN --}}
        <div class="mt-6 p-5 border rounded-xl bg-gray-50 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-700 mb-3">Pembayaran</h3>

            <p><strong>Metode:</strong> {{ strtoupper($rental->payment->payment_type ?? '-') }}</p>
            <p><strong>Status Pembayaran:</strong>
                <span class="px-3 py-1 rounded text-white text-sm
                            @if($rental->payment->status === 'paid') bg-green-600
                            @elseif($rental->payment->status === 'pending') bg-yellow-500
                            @elseif($rental->payment->status === 'expired') bg-red-600
                            @else bg-gray-600 @endif
                        ">
                    {{ ucfirst($rental->payment->status) }}
                </span>
            </p>

            @if($rental->payment->va_number)
                <p><strong>No. Virtual Account:</strong> {{ $rental->payment->va_number }}</p>
            @endif

            @if($rental->payment->qr_url)
                <p class="mt-3"><strong>QR Code:</strong></p>
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ urlencode($rental->payment->qr_url) }}"
                    class="w-40 border rounded-xl shadow mt-2">
            @endif
        </div>



        {{-- UPDATE STATUS PEMBAYARAN --}}
        <div class="mt-6 p-5 border rounded-xl bg-gray-50 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-700 mb-3"> Update Status Pembayaran</h3>

            <form action="{{ route('admin.rentals.updateStatus', $rental->id) }}" method="POST">
                @csrf

                <div class="flex items-center gap-3">
                    <select name="status" class="border rounded-lg px-3 py-2">
                        <option value="pending" {{ $rental->payment->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="approved">Approved</option>
                        <option value="paid">Paid (Lunas)</option>
                        <option value="failed">Failed</option>
                        <option value="expired">Expired</option>
                    </select>

                    <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow">
                        Update Status
                    </button>
                </div>
            </form>
        </div>



        {{-- STATUS PEMINJAMAN --}}
        <div class="mt-6 p-5 border rounded-xl bg-gray-50 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-700 mb-3">Status Peminjaman</h3>

            <form action="{{ route('admin.rentals.updateStatusRental', $rental->id) }}" method="POST">
                @csrf

                <div class="flex gap-3 items-center">
                    <select name="rental_status" class="border rounded-lg px-3 py-2">
                        <option value="pending" {{ $rental->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="on_going" {{ $rental->status == 'on_going' ? 'selected' : '' }}>On Going</option>
                        <option value="completed" {{ $rental->status == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="failed" {{ $rental->status == 'failed' ? 'selected' : '' }}>Failed</option>
                    </select>

                    <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow">
                        Update Status
                    </button>
                </div>
            </form>
        </div>

    </div>
@endsection