<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | ViewCam</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-b from-yellow-50 to-amber-100 min-h-screen flex flex-col">

    {{-- Sidebar --}}
    {{-- Sidebar --}}
    <aside
        class="fixed left-0 top-0 h-full w-20 bg-white shadow-2xl flex flex-col justify-between items-center py-8 z-50 border-r-2 border-amber-100">

        <div class="flex flex-col items-center space-y-8">

            {{-- HOME --}}
            <a href="{{ route('home') }}" class="sidebar-icon" title="Dashboard">
                <svg class="w-7 h-7 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                    <path
                        d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h10a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                </svg>
            </a>

            {{-- KERANJANG --}}
            <a href="{{ route('cart.index') }}" class="sidebar-icon" title="Keranjang">
                <svg class="w-7 h-7 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                    <path
                        d="M3 1a1 1 0 000 2h1.22l.305 1.222L5.883 9.63l-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3z" />
                </svg>
            </a>

            {{-- RIWAYAT PEMINJAMAN --}}
            <a href="{{ route('rental.myRentals') }}" class="sidebar-icon" title="Riwayat Peminjaman">
                <svg class="w-7 h-7 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </a>

            {{-- TENTANG --}}
            <a href="{{ route('about') }}" class="sidebar-icon" title="Tentang">
                <svg class="w-7 h-7 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                        clip-rule="evenodd" />
                </svg>
            </a>

        </div>

        {{-- LOGO BAWAH --}}
        <div class="text-center">
            <div
                class="w-10 h-10 bg-gradient-to-br from-amber-400 to-orange-500 rounded-full flex items-center justify-center text-white font-bold text-sm shadow-lg">
                V
            </div>
        </div>
    </aside>


    {{-- Header --}}
    <header
        class="ml-20 bg-gradient-to-r from-amber-400 to-orange-500 py-4 px-8 flex justify-between items-center shadow-md sticky top-0 z-40">

        <div class="flex items-center space-x-3">
            <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                <path d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" />
            </svg>
            <h1 class="text-2xl font-bold text-white">ViewCam</h1>
        </div>

        {{-- CART + USER --}}
        <div class="flex items-center space-x-4">

            {{-- ICON KERANJANG --}}
            <a href="{{ route('cart.index') }}" id="cart-icon"
                class="relative bg-white/90 p-2 rounded-full shadow-md hover:scale-105 transition">
                <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9m13-9l2 9m-5-6a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>

                {{-- Badge --}}
                @php $cartCount = session('cart') ? count(session('cart')) : 0; @endphp
                @if ($cartCount > 0)
                    <span class="absolute -top-1 -right-1 bg-red-600 text-white text-xs px-1.5 py-0.5 rounded-full">
                        {{ $cartCount }}
                    </span>
                @endif
            </a>

            {{-- USER NAME --}}
            <div class="bg-white/90 px-5 py-2 rounded-full text-amber-700 font-semibold shadow-md">
                @auth
                    Hi, {{ Auth::user()->name }}
                @else
                    Hi, Guest
                @endauth
            </div>
        </div>

    </header>

    {{-- Konten --}}
    <main class="ml-20 flex-1 p-8">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer
        class="ml-20 bg-gradient-to-r from-amber-400 to-orange-500 py-5 text-center text-white mt-auto shadow-inner">
        <p class="font-bold">ViewCam - Rental Kamera Terbaik</p>
        <p class="text-sm text-white/90">© 2025 ViewCam. Mengabadikan Setiap Momen Berharga Anda</p>
    </footer>

    {{-- ANIMASI SHAKE --}}
    <style>
        @keyframes shake {
            0% {
                transform: rotate(0deg);
            }

            25% {
                transform: rotate(-15deg);
            }

            50% {
                transform: rotate(15deg);
            }

            75% {
                transform: rotate(-10deg);
            }

            100% {
                transform: rotate(0deg);
            }
        }

        .shake {
            animation: shake 0.4s ease;
        }
    </style>

    <script>
        @if(session('success'))
            const cartIcon = document.getElementById('cart-icon');
            if (cartIcon) {
                cartIcon.classList.add('shake');
                setTimeout(() => {
                    cartIcon.classList.remove('shake');
                }, 400);
            }
        @endif
    </script>

</body>

</html>