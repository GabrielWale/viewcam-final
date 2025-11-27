@extends('layouts.admin')

@section('title', 'Kelola Peminjaman')

@section('content')
    <div class="bg-white p-6 rounded-lg shadow-md">

        <div class="flex justify-between items-center mb-5">
            <h3 class="text-2xl font-semibold text-gray-700"> Kelola Peminjaman</h3>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <table class="w-full border-collapse">
            <thead class="bg-yellow-100 text-gray-800">
                <tr>
                    <th class="p-3 text-left">#</th>
                    <th class="p-3 text-left">Penyewa</th>
                    <th class="p-3 text-left">Alat</th>
                    <th class="p-3 text-left">Pembayaran</th>
                    <th class="p-3 text-left">Total</th>
                    <th class="p-3 text-center">Status</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($rentals as $index => $rental)
                    @php
                        $payment = $rental->payment;
                    @endphp

                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="p-3">{{ $index + 1 }}</td>

                        <td class="p-3">
                            {{ $rental->user->name ?? '-' }}<br>
                            <span class="text-xs text-gray-500">{{ $rental->user->email ?? '-' }}</span>
                        </td>

                        <td class="p-3">
                            {{ $rental->equipment->nama ?? '-' }}<br>
                            <span class="text-xs text-gray-500">Stok: {{ $rental->equipment->stok }}</span>
                        </td>

                        <td class="p-3 capitalize">
                            @if ($payment)
                                <span class="font-semibold text-gray-700">{{ $payment->payment_type }}</span>
                                <br>
                                <span class="text-xs text-gray-500">
                                    {{ ucfirst($payment->status) }}
                                </span>
                            @else
                                <span class="text-red-600 font-semibold">Belum Dibayar</span>
                            @endif
                        </td>

                        <td class="p-3">
                            Rp{{ number_format($rental->total_harga, 0, ',', '.') }}
                        </td>

                        <td class="p-3 text-center">
                            {{-- STATUS STYLE --}}
                            @php
                                $colors = [
                                    'pending' => 'bg-yellow-400',
                                    'approved' => 'bg-blue-500',
                                    'dipinjam' => 'bg-purple-500',
                                    'selesai' => 'bg-green-500',
                                    'expired' => 'bg-red-500',
                                    'failed' => 'bg-red-600',
                                ];
                            @endphp

                            <span
                                class="{{ $colors[$rental->status] ?? 'bg-gray-400' }} text-white px-3 py-1 rounded-full text-sm">
                                {{ ucfirst($rental->status) }}
                            </span>
                        </td>

                        <td class="p-3 text-center space-y-1">

                            {{-- TOMBOL DETAIL --}}
                            <a href="{{ route('admin.rentals.show', $rental->id) }}"
                                class="bg-gray-600 hover:bg-gray-700 text-white px-3 py-1 rounded text-sm block">
                                Detail
                            </a>

                            {{-- STATUS BUTTON --}}
                            @if ($rental->status === 'pending')
                                <form action="{{ route('admin.rentals.updateStatus', $rental->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="approved">
                                    <button class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm w-full">
                                        Setujui
                                    </button>
                                </form>

                                <form action="{{ route('admin.rentals.updateStatus', $rental->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="failed">
                                    <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm w-full">
                                        Tolak
                                    </button>
                                </form>
                            @endif

                            @if ($rental->status === 'approved')
                                <form action="{{ route('admin.rentals.updateStatus', $rental->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="dipinjam">
                                    <button class="bg-purple-500 hover:bg-purple-600 text-white px-3 py-1 rounded text-sm w-full">
                                        Tandai Dipinjam
                                    </button>
                                </form>
                            @endif

                            @if ($rental->status === 'dipinjam')
                                <form action="{{ route('admin.rentals.updateStatus', $rental->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="selesai">
                                    <button class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-sm w-full">
                                        Tandai Selesai
                                    </button>
                                </form>
                            @endif

                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="7" class="py-4 text-center text-gray-500 italic">
                            Belum ada data peminjaman.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection