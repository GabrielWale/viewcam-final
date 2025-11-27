{{-- resources/views/rekomendasi/result.blade.php --}}
@extends('layouts.viewcam')

@section('title', 'Hasil Rekomendasi')

@section('content')
    <main class="max-w-7xl mx-auto px-6 py-12">



        {{-- ================= HEADER ================= --}}
        <div class="mb-8 animate-fade-in">
            <div class="flex items-center gap-4 mb-4">
                <div
                    class="w-16 h-16 bg-gradient-to-br from-amber-400 to-orange-500 rounded-2xl flex items-center justify-center shadow-xl">
                    <svg class="w-9 h-9 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                    </svg>
                </div>

                <div>
                    <h1
                        class="text-3xl md:text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-amber-600 to-orange-600">
                        Rekomendasi Terbaik Untukmu
                    </h1>
                    <p class="text-gray-600 mt-1">Hasil pencarian dan peringkat berdasarkan kebutuhanmu.</p>
                </div>
            </div>
        </div>

        <!-- Recommendation System -->
        <section class="px-8 pb-8">
            <div class="max-w-7xl mx-auto pt-6">

                <!-- FORM ONLY (tanpa judul kecil karena sudah ada judul besar di atas) -->
                <form action="{{ route('rekom.process') }}" method="POST" class="flex gap-4 items-center">
                    @csrf

                    <input type="text" name="query" required placeholder="Contoh: Saya butuh kamera murah buat vlog..."
                        class="flex-1 p-6 text-lg border-2 border-amber-300 rounded-3xl shadow-md 
                                                       focus:ring-4 focus:ring-amber-300 focus:border-amber-400 focus:outline-none
                                                       text-gray-800 font-medium bg-white">

                    <button class="bg-gradient-to-r from-amber-500 to-orange-500 text-white px-10 py-6 
                                                       rounded-3xl font-bold text-lg shadow-xl flex items-center gap-2 
                                                       hover:from-amber-600 hover:to-orange-600 transition">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                clip-rule="evenodd" />
                        </svg>
                        Cari Sekarang
                    </button>
                </form>

            </div>
        </section>



        {{-- ================= QUERY DISPLAY ================= --}}
        <div
            class="query-display rounded-3xl p-6 mb-10 shadow-md bg-gradient-to-br from-amber-50 to-orange-50 border border-amber-200">
            <div class="flex items-start gap-4">
                <div class="flex-shrink-0 w-10 h-10 bg-amber-500 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-1a1 1 0 011-1 1 1 0 100-2zm0 8a1 1 0 100-2 1 1 0 000 2z"
                            clip-rule="evenodd" />
                    </svg>
                </div>

                <div class="flex-1">
                    <p class="text-sm font-semibold text-amber-800 mb-1">Pencarian Kamu:</p>
                    <p class="text-lg font-bold text-gray-800">"{{ $data['query'] ?? '' }}"</p>
                    <p class="text-sm text-gray-600 mt-2">
                        Sistem telah menganalisis semua alat dan menampilkan hasil terbaik untukmu
                    </p>
                </div>
            </div>
        </div>

        {{-- ================= RESULTS ================= --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-10">

            @php
                $results = $data['results'] ?? [];
            @endphp

            @forelse ($results as $index => $item)

                @php
                    $final = floatval($item['final_score'] ?? 0);
                    $similarity = floatval($item['similarity'] ?? 0);
                    $price = $item['harga_sewa'] ?? 0;
                    $rank = $index + 1;
                    $percent = round(min(max($final * 100, 0), 100), 1);
                    $img = $item['gambar'] ?? null;
                    $imgFallback = asset('images/no-image.png');

                    // Badge styling
                    $badgeText = "#$rank";
                    $badgeBg = "bg-gradient-to-r from-gray-400 to-gray-500 text-white";

                    if ($rank == 1) {
                        $badgeText = "#1 BEST MATCH";
                        $badgeBg = "bg-gradient-to-r from-amber-500 to-orange-500 text-white";
                    } elseif ($rank == 2) {
                        $badgeText = "#2 RUNNER UP";
                        $badgeBg = "bg-gradient-to-r from-gray-500 to-gray-600 text-white";
                    } elseif ($rank == 3) {
                        $badgeText = "#3 GOOD MATCH";
                        $badgeBg = "bg-gradient-to-r from-orange-400 to-amber-500 text-white";
                    }
                @endphp

                {{-- ===== CARD ===== --}}
                <article
                    class="result-card bg-white rounded-3xl shadow-lg overflow-hidden border-2 border-amber-100 hover:border-amber-300 p-6">

                    {{-- BADGE --}}
                    <div class="flex items-start justify-between mb-4">
                        <div class="{{ $badgeBg }} font-black text-xs px-4 py-2 rounded-full flex items-center gap-2">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                            {{ $badgeText }}
                        </div>

                        <div
                            class="bg-green-100 text-green-700 font-bold text-xs px-3 py-1.5 rounded-full flex items-center gap-1">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd" />
                            </svg>
                            Tersedia
                        </div>
                    </div>

                    {{-- CONTENT --}}
                    <div class="flex gap-5">

                        {{-- IMAGE --}}
                        <div
                            class="flex-shrink-0 w-40 h-32 bg-gradient-to-br from-gray-100 to-gray-200 rounded-2xl overflow-hidden shadow-md">
                            <img src="{{ $img ?: $imgFallback }}" class="w-full h-full object-cover"
                                alt="{{ $item['nama'] ?? 'Item' }}">
                        </div>

                        {{-- INFO --}}
                        <div class="flex-1 space-y-3">
                            <h3 class="text-2xl font-extrabold text-gray-800">{{ $item['nama'] ?? '-' }}</h3>
                            <p class="text-sm text-gray-600 leading-relaxed">{{ $item['deskripsi'] ?? 'Tidak ada deskripsi.' }}
                            </p>

                            <div class="flex items-center gap-4">
                                <div
                                    class="bg-gradient-to-r from-amber-500 to-orange-500 text-white font-bold text-lg px-4 py-2 rounded-xl shadow-md">
                                    Rp {{ number_format($price, 0, ',', '.') }}
                                </div>
                                <span class="text-gray-500 text-sm font-medium">/ 24 jam</span>
                            </div>

                            <div
                                class="inline-block bg-amber-50 text-amber-700 font-semibold text-xs px-3 py-1.5 rounded-lg border border-amber-200">
                                📂 Kategori: {{ $item['kategori'] ?? '-' }}
                            </div>
                        </div>
                    </div>

                    {{-- SCORE --}}
                    <div class="mt-6 p-4 bg-gradient-to-br from-amber-50 to-orange-50 rounded-2xl border-2 border-amber-200">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-bold text-gray-700">Match Score</span>
                            <span
                                class="text-2xl font-black text-transparent bg-clip-text bg-gradient-to-r from-amber-600 to-orange-600">
                                {{ $percent }}%
                            </span>
                        </div>

                        <div class="bg-gray-200 rounded-full h-2 mb-3 overflow-hidden">
                            <div class="score-bar bg-amber-500 h-full" style="width: {{ $percent }}%"></div>
                        </div>

                        <div class="flex items-center justify-between text-xs">
                            <span class="text-gray-600">
                                Similarity:
                                <strong class="text-gray-800">{{ number_format($similarity, 3) }}</strong>
                            </span>

                            @if($percent >= 85)
                                <span class="text-amber-600 font-bold">Highly Recommended</span>
                            @elseif($percent >= 70)
                                <span class="text-amber-600 font-bold">Great Match</span>
                            @elseif($percent >= 50)
                                <span class="text-amber-600 font-bold">Good Option</span>
                            @else
                                <span class="text-gray-600">— Alternative</span>
                            @endif
                        </div>
                    </div>

                    {{-- ACTION BUTTONS --}}
                    <div class="mt-5 grid grid-cols-2 gap-3">
                        <a href="{{ route('rental.show', $item['id']) }}"
                            class="block text-center bg-gradient-to-r from-amber-500 to-orange-500 text-white font-bold py-3.5 rounded-2xl shadow-lg hover:shadow-xl transition-all">
                            Lihat Detail Lengkap
                        </a>

                        <form action="{{ route('cart.add', $item['id']) }}" method="POST" class="w-full">
                            @csrf
                            <button type="submit"
                                class="w-full bg-amber-500 hover:bg-amber-600 text-white font-semibold py-3 rounded-xl shadow-md transition">
                                🛒 Tambah ke Keranjang
                            </button>
                        </form>
                    </div>

                    <a href="javascript:history.back()"
                        class="mt-6 block text-center bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3 rounded-xl shadow-md hover:shadow-lg transition-all duration-200">
                        Kembali
                    </a>

                    <a href="{{ route('rekom.form', $item['id']) }}"
                        class="mt-6 block text-center  bg-gradient-to-r from-amber-500 to-orange-500 text-white font-bold py-3.5 rounded-2xl shadow-lg hover:shadow-xl transition-all">
                        Cari lagi?
                    </a>


                </article>

            @empty

                {{-- EMPTY STATE --}}
                <div class="col-span-full">
                    <div class="empty-state rounded-3xl p-10 text-center shadow-md border border-amber-200">
                        <h3 class="text-2xl font-bold text-amber-800 mb-2">Belum ada hasil</h3>
                        <p class="text-gray-600 mb-6">Coba ubah kata kunci atau periksa kembali query-mu.</p>
                        <a href="{{ route('rekom.form') }}"
                            class="inline-block bg-gradient-to-r from-amber-500 to-orange-500 text-white px-6 py-3 rounded-2xl font-bold shadow-lg">
                            Cari Lagi
                        </a>
                    </div>
                </div>

            @endforelse

        </div>

        {{-- FOOTER --}}
        <div class="text-center text-sm text-gray-500">
            Hasil diproses oleh layanan rekomendasi Jika ada yang ganjil, cek data kategori / deskripsi item di admin(masih
            dalam tahap pengembangan oleh @triostres)
        </div>

    </main>
@endsection