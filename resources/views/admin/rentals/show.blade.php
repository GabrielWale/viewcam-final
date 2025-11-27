@extends('layouts.admin')

@section('title', 'Detail Pinjaman')

@section('content')
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-2xl font-semibold mb-5 text-gray-800">📋 Detail Pinjaman</h2>

        <div class="grid grid-cols-2 gap-6">
            <div>
                <h3 class="text-lg font-semibold mb-3 text-yellow-600">Informasi Penyewa 👤</h3>
                <p><strong>Nama:</strong> {{ $rental->user->name ?? '-' }}</p>
                <p><strong>Email:</strong> {{ $rental->user->email ?? '-' }}</p>
            </div>

            <div>
                <h3 class="text-lg font-semibold mb-3 text-yellow-600">Informasi Alat</h3>
                <p><strong>Nama Kamera:</strong> {{ $rental->camera->nama ?? '-' }}</p>
                <p><strong>Jenis:</strong> {{ $rental->camera->jenis ?? '-' }}</p>
                <p><strong>Harga Sewa:</strong> Rp {{ number_format($rental->camera->harga_sewa, 0, ',', '.') }}</p>
            </div>
        </div>

        <hr class="my-5 border-gray-300">

        <div class="grid grid-cols-2 gap-6">
            <div>
                <h3 class="text-lg font-semibold mb-3 text-yellow-600">Detail Transaksi 💰</h3>
                <p><strong>Tanggal Sewa:</strong> {{ $rental->tanggal_sewa ?? '-' }}</p>
                <p><strong>Tanggal Kembali:</strong> {{ $rental->tanggal_kembali ?? '-' }}</p>
                <p><strong>Metode Pembayaran:</strong> {{ ucfirst($rental->metode_pembayaran ?? 'cash') }}</p>
                <p><strong>Status:</strong>
                    @if ($rental->status == 'menunggu')
                        <span class="bg-yellow-400 text-white px-3 py-1 rounded-full text-sm">Menunggu</span>
                    @elseif ($rental->status == 'disetujui')
                        <span class="bg-green-500 text-white px-3 py-1 rounded-full text-sm">Disetujui</span>
                    @elseif ($rental->status == 'selesai')
                        <span class="bg-blue-500 text-white px-3 py-1 rounded-full text-sm">Selesai</span>
                    @else
                        <span class="bg-red-500 text-white px-3 py-1 rounded-full text-sm">Ditolak</span>
                    @endif
                </p>
            </div>

            <div>
                <h3 class="text-lg font-semibold mb-3 text-yellow-600">Verifikasi Pengembalian 🔄</h3>
                <p class="mb-3">Tunjukkan kode atau barcode ini kepada admin untuk konfirmasi pengembalian.</p>

                {{-- Simulasi barcode dan kode --}}
                <div class="flex flex-col items-center justify-center bg-gray-50 border border-gray-200 rounded-lg p-4">
                    <p class="font-mono text-xl font-bold tracking-widest">
                        {{ strtoupper($rental->kode_pengembalian ?? 'VC-' . str_pad($rental->id, 6, '0', STR_PAD_LEFT)) }}
                    </p>
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ urlencode($rental->kode_pengembalian ?? 'VC-' . $rental->id) }}"
                        alt="QR Code" class="mt-3 rounded shadow">
                </div>

                @if($rental->status == 'disetujui')
                    <form action="{{ route('admin.rentals.updateStatus', $rental->id) }}" method="POST" class="mt-5">
                        @csrf
                        <input type="hidden" name="status" value="selesai">
                        <button class="w-full bg-blue-500 hover:bg-blue-600 text-white py-2 rounded-lg transition">
                            📦 Konfirmasi Pengembalian
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <div class="mt-6">
            <a href="{{ route('admin.rentals.index') }}" class="text-gray-600 hover:underline">
                ← Kembali ke daftar pinjaman
            </a>
        </div>
    </div>
@endsection