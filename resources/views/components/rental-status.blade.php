@php
    $status = $status ?? null;
@endphp


@php
    $colors = [
        'pending' => 'bg-yellow-500',
        'menunggu_pembayaran' => 'bg-yellow-500',
        'diproses' => 'bg-blue-500',
        'diambil' => 'bg-indigo-500',
        'dipinjam' => 'bg-purple-500',
        'dikembalikan' => 'bg-green-500',
        'selesai' => 'bg-green-600',
        'dibatalkan' => 'bg-red-500',
    ];

    $color = $colors[$status] ?? 'bg-gray-500';
@endphp

<span class="px-3 py-1 rounded-full text-xs font-bold text-white {{ $color }}">
    {{ ucfirst($status) }}
</span>