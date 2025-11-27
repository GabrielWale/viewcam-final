<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard | ViewCam')</title>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        @keyframes snowfall {
            0% {
                transform: translateY(-10vh) translateX(0) rotate(0deg);
                opacity: 1;
            }

            100% {
                transform: translateY(110vh) translateX(50px) rotate(360deg);
                opacity: 0.3;
            }
        }

        @keyframes ornamentfall {
            0% {
                transform: translateY(-10vh) rotate(0deg);
                opacity: 1;
            }

            100% {
                transform: translateY(110vh) rotate(360deg);
                opacity: 0;
            }
        }

        @keyframes twinkle {

            0%,
            100% {
                opacity: 1;
                transform: scale(1);
            }

            50% {
                opacity: 0.3;
                transform: scale(0.8);
            }
        }

        .snowflake {
            position: fixed;
            top: -10vh;
            color: white;
            font-size: 1.5em;
            user-select: none;
            z-index: 9999;
            pointer-events: none;
            animation: snowfall linear infinite;
        }

        .ornament {
            position: fixed;
            top: -10vh;
            font-size: 2em;
            user-select: none;
            z-index: 9999;
            pointer-events: none;
            animation: ornamentfall ease-in infinite;
        }

        .twinkle {
            animation: twinkle 1.5s ease-in-out infinite;
        }

        .christmas-gradient {
            background: linear-gradient(135deg, #c41e3a 0%, #165b33 50%, #fbbf24 100%);
        }

        .christmas-header {
            background: linear-gradient(90deg, #165b33 0%, #c41e3a 50%, #165b33 100%);
            background-size: 200% 100%;
            animation: shimmer 3s ease infinite;
        }

        @keyframes shimmer {

            0%,
            100% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }
        }

        .christmas-button {
            background: linear-gradient(135deg, #c41e3a 0%, #165b33 100%);
            transition: all 0.3s ease;
        }

        .christmas-button:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(196, 30, 58, 0.4);
        }
    </style>
</head>

<body class="flex bg-gray-100 min-h-screen font-sans">


    <div id="christmas-effects"></div>

    {{-- SIDEBAR --}}
    <aside class="w-64 christmas-gradient text-white flex flex-col shadow-2xl relative z-10">
        <div class="p-5 text-center border-b border-white/20">
            <h1 class="text-2xl font-bold tracking-wide flex items-center justify-center gap-2">
                ViewCam 🎅
            </h1>
            <p class="text-sm opacity-90">Admin Panel - Merry Christmas! ✨</p>
        </div>

        <nav class="flex-1 mt-4">
            <ul class="space-y-2 px-3">
                <li><a href="{{ route('admin.dashboard') }}"
                        class="flex items-center px-4 py-2 rounded-lg hover:bg-white/20 transition"> Dashboard</a>
                </li>
                <li><a href="{{ route('admin.equipment.index') }}"
                        class="flex items-center px-4 py-2 rounded-lg hover:bg-white/20 transition"> Kelola Alat</a>
                </li>
                <li><a href="{{ route('admin.users.index') }}"
                        class="flex items-center px-4 py-2 rounded-lg hover:bg-white/20 transition"> Kelola
                        Pengguna</a></li>
                <li><a href="{{ route('admin.rentals.index') }}"
                        class="flex items-center px-4 py-2 rounded-lg hover:bg-white/20 transition"> Kelola
                        Pinjaman</a></li>
                <li><a href="{{ route('admin.reports.index') }}"
                        class="flex items-center px-4 py-2 rounded-lg hover:bg-white/20 transition"> Laporan</a></li>
            </ul>
        </nav>

        <div class="p-4 border-t border-white/20">
            <form id="logoutForm" method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="button" id="logoutBtn"
                    class="w-full christmas-button text-white py-3 rounded-lg shadow-lg font-semibold flex items-center justify-center gap-2">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- CONTENT --}}
    <main class="flex-1 flex flex-col relative z-10">

        <header class="shadow-lg p-4 flex justify-between items-center christmas-header">
            <h2 class="text-lg font-semibold text-white flex items-center gap-2">
                @yield('title') 🎄
            </h2>

            <div class="flex items-center gap-3">
                <span class="text-white text-sm">Halo, Santa Admin 🎅</span>
                <img src="https://ui-avatars.com/api/?name=Admin&background=c41e3a&color=fff"
                    class="w-10 h-10 rounded-full border-2 border-white shadow-lg">
            </div>
        </header>

        <section class="p-6">
            @yield('content')
        </section>

    </main>

    <script>
        function createSnowflake() {
            const snow = document.createElement('div');
            snow.classList.add('snowflake');
            snow.innerHTML = '❄';
            snow.style.left = Math.random() * 100 + 'vw';
            snow.style.animationDuration = (Math.random() * 3 + 5) + 's';
            snow.style.fontSize = (Math.random() * 1.5 + 0.5) + 'em';
            snow.style.opacity = Math.random();
            document.getElementById('christmas-effects').appendChild(snow);
            setTimeout(() => snow.remove(), 8000);
        }

        function createOrnament() {
            const icons = ['🎄', '🎅', '🎁', '⛄', '🔔', '⭐', '🕯️', '🎀', '🦌'];
            const item = document.createElement('div');
            item.classList.add('ornament');
            item.innerHTML = icons[Math.floor(Math.random() * icons.length)];
            item.style.left = Math.random() * 100 + 'vw';
            item.style.animationDuration = (Math.random() * 4 + 6) + 's';
            document.getElementById('christmas-effects').appendChild(item);
            setTimeout(() => item.remove(), 10000);
        }

        setInterval(createSnowflake, 230);
        setInterval(createOrnament, 2400);

        // Logout
        document.getElementById('logoutBtn').addEventListener('click', function () {
            Swal.fire({
                title: '🎅 Mau Logout?',
                text: 'Jangan lupa comeback yaa!',
                text: 'Tapi kalo jomblo ga usah natal 🎄✨',
                imageUrl: '{{ asset("storage/uploads/au-torr.jpg") }}',
                imageWidth: 150,
                imageHeight: 150,
                background: '#fff5f5',
                showCancelButton: true,
                confirmButtonColor: '#c41e3a',
                cancelButtonColor: '#165b33',
                confirmButtonText: 'Ya, Logout 🎁',
                cancelButtonText: 'Batal 🎄',
            }).then((result) => {
                if (result.isConfirmed) document.getElementById('logoutForm').submit();
            });
        });
    </script>

</body>

</html>