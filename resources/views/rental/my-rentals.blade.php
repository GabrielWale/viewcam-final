@extends('layouts.viewcam')

@section('title', 'Riwayat Peminjaman')

@section('content')

        <div class="min-h-screen px-6 lg:px-12 py-12 bg-gradient-to-br from-amber-50 via-yellow-50 to-orange-50">

            <div class="max-w-7xl mx-auto">

                {{-- HEADER --}}
                <div class="text-center mb-12 animate-fade-in">
                    <div class="inline-block">
                        <div class="flex items-center justify-center space-x-3 mb-4">
                            <svg class="w-10 h-10 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                            </svg>

                            <h1 class="text-4xl font-extrabold bg-clip-text text-transparent bg-gradient-to-r from-amber-600 to-orange-600">
                                Riwayat Peminjaman Saya
                            </h1>
                        </div>

                        <p class="text-gray-600 text-sm">
                            Kelola dan pantau status peminjaman alat Anda
                        </p>
                    </div>
                </div>

                {{-- FLASH MESSAGE --}}
                @if(session('success'))
                    <div class="max-w-3xl mx-auto mb-10 animate-slide-down">
                        <div class="bg-gradient-to-r from-green-400 to-emerald-500 text-white px-6 py-4 rounded-2xl shadow-lg flex items-center space-x-4">
                            <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span class="font-semibold">{{ session('success') }}</span>
                        </div>
                    </div>
                @endif


                {{-- STATS --}}
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12">

                    {{-- Pending --}}
                    <x-rental-status 
                        color="yellow" 
                        title="Pending" 
                        :count="$rentals->where('status', 'pending')->count()" 
                        icon="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                    />

                    {{-- Disetujui --}}
                    <x-rental-status 
                        color="green" 
                        title="Disetujui" 
                        :count="$rentals->where('status', 'disetujui')->count()" 
                        icon="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                    />

                    {{-- Ditolak --}}
                    <x-rental-status
                        color="red" 
                        title="Ditolak" 
                        :count="$rentals->where('status', 'ditolak')->count()" 
                        icon="M6 18L18 6M6 6l12 12"
                    />

                    {{-- Dikembalikan --}}
                    <x-rental-status 
                        color="blue" 
                        title="Dikembalikan" 
                        :count="$rentals->where('status', 'dikembalikan')->count()" 
                        icon="M5 13l4 4L19 7"
                    />

                </div>


                {{-- TABLE --}}
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                    <div class="overflow-x-auto">

                        <table class="min-w-full divide-y divide-gray-200">

                            {{-- THEAD --}}
                            <thead class="bg-gradient-to-r from-amber-500 to-orange-500 text-white">
                                <tr>
                                    @foreach ([
        'Nama Alat',
        'Tanggal Pinjam',
        'Tanggal Kembali',
        'Status',
        'Catatan'
    ] as $col)
                                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">
                                            {{ $col }}
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>

                            {{-- TBODY --}}
                            <tbody class="bg-white divide-y divide-gray-200">

                                @forelse ($rentals as $index => $rental)

                                                                <tr class="hover:bg-amber-50 transition" 
                                                                    style="animation: fadeInUp 0.5s ease-out {{ $index * 0.1 }}s both;">

                                                                    {{-- ALAT --}}
                                                                    <td class="px-6 py-4 font-semibold text-gray-800">
                                                                        {{ $rental->equipment->nama ?? '-' }}
                                                                    </td>

                                                                    {{-- PINJAM --}}
                                                                    <td class="px-6 py-4">
                                                                        <div class="text-sm font-medium">
                                                                            {{ \Carbon\Carbon::parse($rental->tanggal_pinjam)->translatedFormat('d M Y') }}
                                                                        </div>
                                                                    </td>

                                                                    {{-- KEMBALI --}}
                                                                    <td class="px-6 py-4">
                                                                        <div class="text-sm font-medium">
                                                                            {{ \Carbon\Carbon::parse($rental->tanggal_kembali)->translatedFormat('d M Y') }}
                                                                        </div>
                                                                    </td>

                                                                    {{-- STATUS --}}
                                                                    <td class="px-6 py-4 text-center">
                                                                        @include('components.rental-status', ['status' => $rental->status])
                                                                    </td>

                                                                    {{-- CATATAN --}}
                                                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ $rental->catatan ?? 'Tidak ada catatan' }}

                                        {{-- Tombol Review --}}
                                        @if ($rental->status === 'selesai')
                                            <button 
                                                onclick="openReviewModal({{ $rental->id }}, {{ $rental->equipment_id }})"
                                                class="mt-2 bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1.5 rounded-lg text-xs shadow">
                                                ⭐ Beri Review
                                            </button>
                                        @endif
                                    </td>
                                                                </tr>

                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-14 text-center text-gray-600">
                                            Belum ada riwayat peminjaman.
                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>
                </div>

            </div>
        </div>


        {{-- Animations --}}
        <style>
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in { animation: fadeIn .6s ease-out; }
        .animate-slide-down { animation: slideDown .5s ease-out; }
        </style>
    {{-- =======================
          REVIEW MODAL
    ======================= --}}
    <div id="reviewModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-[999]">
        <div class="bg-white rounded-2xl shadow-2xl p-6 w-96 animate-fade">
            <h2 class="text-xl font-bold mb-3 text-gray-800">Beri Review</h2>

            <form id="reviewForm" method="POST" action="{{ route('review.store') }}">
                @csrf

                <input type="hidden" name="rental_id" id="modal_rental_id">
                <input type="hidden" name="equipment_id" id="modal_equipment_id">
                <input type="hidden" name="rating" id="modal_rating">

                {{-- RATING BINTANG --}}
                <div class="flex space-x-1 mb-4" id="ratingStars">
                    @for ($i = 1; $i <= 5; $i++)
                        <svg data-star="{{ $i }}"
                            class="star w-8 h-8 cursor-pointer text-gray-300 hover:text-yellow-400 transition"
                            fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                        </svg>
                    @endfor
                </div>

                {{-- TEXT REVIEW --}}
                <textarea name="review" rows="4"
                    class="w-full border rounded-xl p-3 text-sm focus:ring-2 focus:ring-amber-300"
                    placeholder="Ceritakan pengalamanmu..." required></textarea>

                {{-- BUTTON --}}
                <div class="flex justify-end space-x-2 mt-4">
                    <button type="button" onclick="closeReviewModal()"
                        class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">
                        Batal
                    </button>

                    <button type="submit"
                        class="px-4 py-2 bg-amber-500 text-white rounded-lg hover:bg-amber-600">
                        Kirim
                    </button>
                </div>
            </form>
        </div>
    </div>

    <style>
        .animate-fade {
            animation: fadeIn .25s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: scale(.95); }
            to   { opacity: 1; transform: scale(1); }
        }
    </style>
    <script>
        let selectedRating = 0;

        function openReviewModal(rentalId, equipmentId) {
            document.getElementById('modal_rental_id').value = rentalId;
            document.getElementById('modal_equipment_id').value = equipmentId;

            document.getElementById('reviewModal').classList.remove('hidden');
        }

        function closeReviewModal() {
            document.getElementById('reviewModal').classList.add('hidden');
        }

        // Klik BINTANG
        document.querySelectorAll('.star').forEach(star => {
            star.addEventListener('click', function () {
                selectedRating = this.dataset.star;
                document.getElementById('modal_rating').value = selectedRating;

                // reset warna
                document.querySelectorAll('.star').forEach(s => {
                    s.classList.add('text-gray-300');
                    s.classList.remove('text-yellow-400');
                });

                // warnai sesuai rating
                for (let i = 1; i <= selectedRating; i++) {
                    const s = document.querySelector(`svg[data-star="${i}"]`);
                    s.classList.remove('text-gray-300');
                    s.classList.add('text-yellow-400');
                }
            });
        });
    </script>


@endsection
