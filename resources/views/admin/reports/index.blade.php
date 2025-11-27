@extends('layouts.admin')

@section('title', 'Laporan Transaksi')

@section('content')
    <div class="bg-white p-6 rounded-lg shadow-md space-y-6">

        <h2 class="text-2xl font-semibold text-gray-700"> Laporan Transaksi</h2>

        {{-- Filter tanggal --}}
        <form method="GET" class="flex items-center space-x-3">
            <div>
                <label class="text-sm text-gray-600">Dari</label>
                <input type="date" name="start_date" value="{{ $start }}" class="border rounded px-2 py-1">
            </div>
            <div>
                <label class="text-sm text-gray-600">Sampai</label>
                <input type="date" name="end_date" value="{{ $end }}" class="border rounded px-2 py-1">
            </div>
            <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg">
                Filter
            </button>
        </form>

        {{-- Tabel laporan --}}
        <table class="w-full border-collapse mt-4">
            <thead class="bg-yellow-100 border-b">
                <tr>
                    <th class="p-2 text-left">#</th>
                    <th class="p-2 text-left">Nama Penyewa</th>
                    <th class="p-2 text-left">Kamera</th>
                    <th class="p-2 text-left">Tanggal Sewa</th>
                    <th class="p-2 text-left">Tanggal Kembali</th>
                    <th class="p-2 text-left">Metode</th>
                    <th class="p-2 text-left">Harga Sewa</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rentals as $index => $rental)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-2">{{ $index + 1 }}</td>
                        <td class="p-2">{{ $rental->user->name ?? '-' }}</td>
                        <td class="p-2">{{ $rental->camera->nama ?? '-' }}</td>
                        <td class="p-2">{{ $rental->tanggal_sewa ?? '-' }}</td>
                        <td class="p-2">{{ $rental->tanggal_kembali ?? '-' }}</td>
                        <td class="p-2">{{ ucfirst($rental->metode_pembayaran ?? '-') }}</td>
                        <td class="p-2">Rp{{ number_format($rental->camera->harga_sewa ?? 0, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-gray-500 italic py-3">
                            Belum ada transaksi selesai.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Total pendapatan --}}
        <div class="text-right font-semibold text-lg text-gray-700 mt-4">
            Total Pendapatan: <span class="text-green-600">Rp{{ number_format($totalPendapatan, 0, ',', '.') }}</span>
        </div>

    </div>
@endsection