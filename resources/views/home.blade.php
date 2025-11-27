<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ViewCam - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

        * {
            font-family: 'Inter', sans-serif;
        }

        .sidebar-icon {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            opacity: 0.7;
            position: relative;
        }

        .sidebar-icon:hover {
            opacity: 1;
            transform: translateX(4px);
        }

        .sidebar-icon::after {
            content: attr(title);
            position: absolute;
            left: 100%;
            top: 50%;
            transform: translateY(-50%);
            margin-left: 16px;
            padding: 8px 12px;
            background: rgba(0, 0, 0, 0.9);
            color: white;
            border-radius: 8px;
            font-size: 12px;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.2s;
        }

        .sidebar-icon:hover::after {
            opacity: 1;
        }

        .product-card {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
            position: relative;
        }

        .product-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(251, 146, 60, 0.05), rgba(245, 158, 11, 0.05));
            opacity: 0;
            transition: opacity 0.4s;
            z-index: 0;
        }

        .product-card:hover::before {
            opacity: 1;
        }

        .product-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 20px 40px -15px rgba(251, 146, 60, 0.5);
        }

        .product-card img {
            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .product-card:hover img {
            transform: scale(1.1);
        }

        .pulse-badge {
            animation: pulse-soft 2.5s ease-in-out infinite;
        }

        @keyframes pulse-soft {

            0%,
            100% {
                transform: scale(1);
                opacity: 1;
            }

            50% {
                transform: scale(1.08);
                opacity: 0.92;
            }
        }

        .search-bar {
            transition: all 0.3s ease;
        }

        .search-bar:focus {
            box-shadow: 0 0 0 4px rgba(251, 191, 36, 0.3);
            transform: translateY(-1px);
        }

        .animate-slide-down {
            animation: slideDown 0.5s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .recommendation-card {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            border: 2px solid #fbbf24;
        }

        .btn-primary {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(251, 146, 60, 0.4);
        }

        .header-gradient {
            background: linear-gradient(135deg, #f59e0b 0%, #f97316 50%, #fb923c 100%);
        }

        .footer-gradient {
            background: linear-gradient(135deg, #fb923c 0%, #f97316 50%, #f59e0b 100%);
        }
    </style>
</head>

<body class="bg-gradient-to-br from-yellow-50 via-amber-50 to-orange-50 min-h-screen flex flex-col">

    <!-- Sidebar -->
    <aside
        class="fixed left-0 top-0 h-full w-20 bg-white shadow-2xl flex flex-col justify-between items-center py-8 z-50 border-r-2 border-amber-100">
        <div class="flex flex-col items-center space-y-8">
            <a href="{{ route('home') }}" class="sidebar-icon" title="Dashboard">
                <svg class="w-7 h-7 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                    <path
                        d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h10a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                </svg>
            </a>

            <a href="{{ route('cart.index') }}" class="sidebar-icon" title="Keranjang">
                <svg class="w-7 h-7 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                    <path
                        d="M3 1a1 1 0 000 2h1.22l.305 1.222L5.883 9.63l-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3z" />
                </svg>
            </a>

            <a href="{{ route('rental.myRentals') }}" class="sidebar-icon" title="Riwayat Peminjaman">
                <svg class="w-7 h-7 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </a>

            <a href="{{ route('about') }}" class="sidebar-icon" title="Tentang">
                <svg class="w-7 h-7 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                        clip-rule="evenodd" />
                </svg>
            </a>
        </div>

        <div class="text-center">
            <div
                class="w-10 h-10 bg-gradient-to-br from-amber-400 to-orange-500 rounded-full flex items-center justify-center text-white font-bold text-sm shadow-lg">
                V
            </div>
        </div>
    </aside>

    <!-- Main -->
    <main class="ml-20 flex-1 flex flex-col">

        <!-- Header -->
        <header class="header-gradient shadow-xl sticky top-0 z-40">
            <div class="px-8 py-5 flex justify-between items-center gap-6">

                <!-- Logo -->
                <div class="flex items-center space-x-3 flex-shrink-0">
                    <svg class="w-10 h-10 text-white drop-shadow-lg" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z"
                            clip-rule="evenodd" />
                    </svg>
                    <h1 class="text-2xl font-extrabold text-white tracking-tight">ViewCam</h1>
                </div>

                <!-- Search Bar -->
                <form action="{{ route('search.equipment') }}" method="GET" class="relative flex-1 max-w-xl">
                    <input type="text" name="q" placeholder="Cari kamera impianmu..." class="search-bar w-full rounded-2xl py-3 pl-6 pr-12 text-gray-800 placeholder-gray-500
                         bg-white focus:outline-none shadow-lg border-2 border-transparent
                            focus:border-yellow-300">
                    <span class="absolute right-4 top-3.5 text-amber-500">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                clip-rule="evenodd" />
                        </svg>
                    </span>
                </form>

                <!-- User -->
                <div class="flex items-center space-x-3 flex-shrink-0">
                    <div
                        class="bg-white/95 backdrop-blur px-5 py-2.5 rounded-2xl text-amber-700 font-semibold shadow-lg border border-amber-200">
                        👋 Hi,
                        <span class="font-bold">
                            @auth {{ Auth::user()->name }} @else Tamu @endauth
                        </span>
                    </div>

                    @auth
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                class="bg-white px-5 py-2.5 rounded-2xl text-amber-600 font-bold hover:bg-yellow-50 shadow-lg transition-all hover:shadow-xl border border-amber-200">
                                Log out
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                            class="bg-white px-5 py-2.5 rounded-2xl text-amber-600 font-bold hover:bg-yellow-50 shadow-lg transition-all hover:shadow-xl border border-amber-200">
                            Log in
                        </a>
                    @endauth
                </div>
            </div>
        </header>

        <!-- Welcome Section -->
        <section class="px-8 pt-10 pb-6 animate-slide-down">
            <div class="max-w-7xl mx-auto">
                <h2
                    class="text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-amber-600 to-orange-600 mb-3">
                    Halo, Selamat Datang!
                </h2>
                <p class="text-gray-600 text-lg font-medium">Temukan kamera terbaik untuk mengabadikan momen berhargamu.
                </p>
            </div>
        </section>

        <!-- 🎯 SECTION 1: USER-BASED RECOMMENDATION -->
        @if(Auth::check() && isset($ubResults) && count($ubResults) > 0)
            <section class="px-8 pb-10">
                <div class="max-w-7xl mx-auto">
                    <h3 class="text-3xl font-bold text-gray-800 mb-6">
                        🎯 Untukmu, {{ Auth::user()->name }}
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                        @foreach ($ubResults as $rec)
                            @php
                                $alat = \App\Models\Equipment::find($rec['equipment_id']);
                            @endphp

                            @if($alat)
                                <div class="product-card bg-white rounded-3xl shadow-lg overflow-hidden border-2 border-amber-200">
                                    <div class="h-56 overflow-hidden bg-gray-100">
                                        @if($alat->gambar)
                                            <img src="{{ asset('storage/' . $alat->gambar) }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="flex justify-center items-center h-full text-gray-400">📷 Tidak ada gambar</div>
                                        @endif
                                    </div>

                                    <div class="p-6 space-y-3">
                                        <h3 class="text-xl font-bold text-gray-800">{{ $alat->nama }}</h3>
                                        <div class="flex justify-between items-center">
                                            <span class="text-amber-600 font-bold">
                                                Rp {{ number_format($alat->harga_sewa, 0, ',', '.') }}
                                            </span>
                                            <span class="text-gray-600 text-sm">/ 24 jam</span>
                                        </div>

                                        <a href="{{ route('rental.show', $alat->id) }}"
                                            class="block text-center bg-gradient-to-r from-amber-500 to-orange-500 text-white font-bold py-3 rounded-xl shadow-lg">
                                            Lihat Detail
                                        </a>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <!--  SECTION 2: CONTENT-BASED RECOMMENDATION -->
        @if(isset($cbResults['content_based']) && count($cbResults['content_based']) > 0)
            @php
                $firstItemId = array_key_first($cbResults['content_based']);
                $recommendedIds = $cbResults['content_based'][$firstItemId];
                $cbEquipments = \App\Models\Equipment::whereIn('id', $recommendedIds)->get();
            @endphp

            <section class="px-8 pb-10">
                <div class="max-w-7xl mx-auto">
                    <h3 class="text-3xl font-bold text-gray-800 mb-6">
                        Rekomendasi Mirip Untukmu
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                        @foreach ($cbEquipments as $alat)
                            <div class="product-card bg-white rounded-3xl shadow-lg overflow-hidden border-2 border-blue-200">
                                <div class="h-56 overflow-hidden bg-gray-100">
                                    @if($alat->gambar)
                                        <img src="{{ asset('storage/' . $alat->gambar) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="flex justify-center items-center h-full text-gray-400">📷 Tidak ada gambar</div>
                                    @endif
                                </div>

                                <div class="p-6 space-y-3">
                                    <h3 class="text-xl font-bold text-gray-800">{{ $alat->nama }}</h3>
                                    <div class="flex justify-between items-center">
                                        <span class="text-amber-600 font-bold">
                                            Rp {{ number_format($alat->harga_sewa, 0, ',', '.') }}
                                        </span>
                                        <span class="text-gray-600 text-sm">/ 24 jam</span>
                                    </div>

                                    <a href="{{ route('rental.show', $alat->id) }}"
                                        class="block text-center bg-gradient-to-r from-amber-500 to-orange-500 text-white font-bold py-3 rounded-xl shadow-lg">
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <!-- 🔎 SECTION 3: KNOWLEDGE-BASED (Form Pencarian) -->
        <section class="px-8 pb-8">
            <div class="max-w-7xl mx-auto recommendation-card rounded-3xl shadow-xl p-8 animate-slide-down">

                <div class="flex items-start gap-4 mb-5">
                    <div
                        class="flex-shrink-0 w-12 h-12 bg-amber-500 rounded-2xl flex items-center justify-center shadow-lg">
                        <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                    </div>

                    <div class="flex-1">
                        <h2 class="text-2xl font-bold text-gray-800 mb-2"> Cari Rekomendasi Alat Anda</h2>
                        <p class="text-gray-700 font-medium">Tulis kebutuhanmu, sistem kami akan mencarikan alat terbaik
                            dan sesuai untukmu</p>
                    </div>
                </div>

                <form action="{{ route('rekom.process') }}" method="POST" class="flex gap-4">
                    @csrf
                    <input type="text" name="query" required placeholder="Contoh: Saya butuh kamera murah buat vlog..."
                        class="flex-1 p-4 border-2 border-amber-300 rounded-2xl shadow-md focus:ring-4 focus:ring-amber-300 focus:border-amber-400 focus:outline-none text-gray-800 font-medium bg-white">

                    <button
                        class="btn-primary bg-gradient-to-r from-amber-500 to-orange-500 text-white px-8 py-4 rounded-2xl font-bold shadow-xl flex items-center gap-2 hover:from-amber-600 hover:to-orange-600">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                clip-rule="evenodd" />
                        </svg>
                        Cari Sekarang
                    </button>
                </form>

            </div>
        </section>

        <!-- ✨ SECTION 4: KATALOG LENGKAP -->
        <section class="px-8 pb-16 flex-1">
            <div class="max-w-7xl mx-auto">
                <div class="flex items-center gap-3 mb-8">
                    <h3 class="text-3xl font-bold text-gray-800">✨ Katalog Kamera Premium</h3>
                    <span
                        class="bg-gradient-to-r from-amber-500 to-orange-500 text-white text-sm font-bold px-4 py-1.5 rounded-full shadow-lg">
                        Terbaru
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                    @foreach ($equipment as $alat)
                        <div
                            class="product-card bg-white rounded-3xl shadow-lg hover:shadow-2xl overflow-hidden border-2 border-transparent hover:border-amber-200">

                            <div class="h-56 relative overflow-hidden bg-gray-100">
                                @if($alat->gambar)
                                    <img src="{{ asset('storage/' . $alat->gambar) }}" alt="{{ $alat->nama }}"
                                        class="w-full h-full object-cover">
                                @else
                                    <div class="flex items-center justify-center h-full text-gray-400 text-sm">
                                        📷 Tidak ada gambar
                                    </div>
                                @endif

                                <div
                                    class="absolute top-4 right-4 bg-green-500 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-lg pulse-badge flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    Stok: {{ $alat->stok }}
                                </div>
                            </div>

                            <div class="p-6 space-y-4 relative z-10">
                                <h3 class="text-xl font-bold text-gray-800 tracking-tight">
                                    {{ $alat->nama }}
                                </h3>

                                <div class="flex items-center justify-between">
                                    <div
                                        class="bg-gradient-to-r from-yellow-400 to-amber-500 text-white font-bold text-sm px-4 py-2 rounded-xl shadow-md">
                                        Rp {{ number_format($alat->harga_sewa, 0, ',', '.') }}
                                    </div>
                                    <span class="text-gray-500 text-sm font-medium">/ 24 jam</span>
                                </div>

                                <a href="{{ route('rental.show', $alat->id) }}"
                                    class="btn-primary block w-full text-center bg-gradient-to-r from-amber-500 to-orange-500 text-white font-bold py-3 rounded-xl shadow-lg hover:shadow-xl">
                                    Lihat Detail
                                </a>
                            </div>

                        </div>
                    @endforeach
                </div>

            </div>
        </section>

        <!-- Footer -->
        <footer class="footer-gradient py-8 text-center text-white mt-auto shadow-inner">
            <div class="max-w-7xl mx-auto px-8">
                <div class="flex items-center justify-center gap-2 mb-3">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z"
                            clip-rule="evenodd" />
                    </svg>
                    <p class="font-bold text-lg">ViewCam - Rental Kamera Terbaik</p>
                </div>

                <p class="text-sm text-white/90">© 2025 ViewCam. Mengabadikan Setiap Momen Berharga Anda</p>
                <p class="text-xs text-white/75 mt-2">Made with ❤️ by @triogilayajanganditiru</p>
            </div>
        </footer>

    </main>

</body>

</html>