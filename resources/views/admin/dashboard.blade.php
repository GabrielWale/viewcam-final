@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')

    {{-- =======================
    SECTION: Statistik Kartu
    ======================= --}}

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">

        {{-- Total Alat --}}
        <div class="bg-white shadow-md rounded-xl p-6 border-l-8 border-blue-500">
            <h3 class="text-lg font-semibold text-gray-700">Total Alat </h3>
            <p class="text-3xl font-bold mt-2">{{ $totalEquipment ?? 0 }}</p>
        </div>

        {{-- Total Pengguna --}}
        <div class="bg-white shadow-md rounded-xl p-6 border-l-8 border-green-500">
            <h3 class="text-lg font-semibold text-gray-700">Total Pengguna </h3>
            <p class="text-3xl font-bold mt-2">{{ $totalUser ?? 0 }}</p>
        </div>

        {{-- Total Peminjaman --}}
        <div class="bg-white shadow-md rounded-xl p-6 border-l-8 border-orange-500">
            <h3 class="text-lg font-semibold text-gray-700">Total Peminjaman </h3>
            <p class="text-3xl font-bold mt-2">{{ $totalPinjaman ?? $totalRental ?? 0 }}</p>
        </div>

        {{-- Total Pendapatan --}}
        <div class="bg-white shadow-md rounded-xl p-6 border-l-8 border-yellow-500">
            <h3 class="text-lg font-semibold text-gray-700">Total Pendapatan </h3>
            <p class="text-3xl font-bold mt-2">Rp {{ number_format($totalIncome ?? 0, 0, ',', '.') }}</p>
        </div>

    </div>


    {{-- =======================
    SECTION: Status Pembayaran
    ======================= --}}

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">

        {{-- Pending --}}
        <div class="bg-white shadow-md rounded-xl p-6 border-l-8 border-yellow-400">
            <h3 class="text-lg font-semibold text-gray-700">Pembayaran Pending </h3>
            <p class="text-3xl font-bold mt-2">{{ $pendingPayments ?? 0 }}</p>
        </div>

        {{-- Expired --}}
        <div class="bg-white shadow-md rounded-xl p-6 border-l-8 border-red-500">
            <h3 class="text-lg font-semibold text-gray-700">Pembayaran Expired </h3>
            <p class="text-3xl font-bold mt-2">{{ $expiredPayments ?? 0 }}</p>
        </div>

    </div>


    {{-- =======================
    SECTION: Tabel Alat
    ======================= --}}

    <div class="bg-white shadow-lg rounded-xl p-6 mb-12">

        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-bold"> Alat Tersedia</h2>
            <a href="{{ route('admin.equipment.create') }}"
                class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700">
                ➕ Tambah Alat
            </a>
        </div>

        <div class="overflow-x-auto rounded-lg">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-gray-100 border-b">
                        <th class="py-3 px-4 text-left">Nama</th>
                        <th class="py-3 px-4 text-left">Kategori</th>
                        <th class="py-3 px-4 text-left">Harga Sewa</th>
                        <th class="py-3 px-4 text-left">Stok</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($equipment as $alat)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-3 px-4">{{ $alat->nama }}</td>
                            <td class="py-3 px-4">{{ $alat->kategori }}</td>
                            <td class="py-3 px-4">Rp{{ number_format($alat->harga_sewa, 0, ',', '.') }}</td>
                            <td class="py-3 px-4">{{ $alat->stok }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-4 text-center text-gray-500 italic">
                                Belum ada data alat yang tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>


    {{-- =======================
    SECTION: Transaksi Terbaru
    ======================= --}}

    <div class="bg-white shadow-lg rounded-xl p-6">

        <h2 class="text-xl font-bold mb-4">Transaksi Pembayaran Terbaru</h2>

        <div class="overflow-x-auto rounded-lg">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-gray-100 border-b">
                        <th class="py-3 px-4 text-left">Order ID</th>
                        <th class="py-3 px-4 text-left">User</th>
                        <th class="py-3 px-4 text-left">Alat</th>
                        <th class="py-3 px-4 text-left">Total</th>
                        <th class="py-3 px-4 text-left">Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($recentPayments as $pay)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-3 px-4">{{ $pay->order_id }}</td>
                            <td class="py-3 px-4">{{ $pay->rental->user->name }}</td>
                            <td class="py-3 px-4">{{ $pay->rental->equipment->nama }}</td>
                            <td class="py-3 px-4">
                                Rp {{ number_format($pay->gross_amount, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-3 py-1 rounded-lg text-white 
                                                        @if($pay->status == 'success') bg-green-500 
                                                        @elseif($pay->status == 'pending') bg-yellow-500
                                                        @else bg-red-500 @endif">
                                    {{ ucfirst($pay->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-4 text-center text-gray-500 italic">
                                Tidak ada transaksi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

@endsection