<x-guest-layout>
    <!-- BAGIAN KIRI -->
    <div class="md:w-1/2 bg-white flex flex-col justify-center items-center p-8">
        <img src="{{ asset('storage/uploads/logo.png') }}" alt="ViewCam Logo" class="w-80 mb-7">
        <img src="{{ asset('storage/uploads/au-torr.jpg') }}" alt="Autor wajah sekarat" class="w-80 mb-5">
        <h2 class="text-2xl font-semibold text-gray-800 text-center leading-tight">
            Lebih Mudah, Lebih Cepat, dan Aman <br>
            bersama <span class="text-yellow-500 font-bold">tigaoranggila</span>
        </h2>
    </div>
    <!--<h2 class="text-2xl font-semibold text-gray-800 text-center leading-tight">
        Lebih Mudah, Lebih Cepat, dan Aman <br>
        bersama <span class="text-yellow-500 font-bold">ViewCam</span>
    </h2>
    </div>-->

    <!-- BAGIAN KANAN -->
    <div class="md:w-1/2 flex flex-col justify-center items-center bg-gray-50 p-8 shadow-inner">
        <div class="w-full max-w-md space-y-6">

            <!-- 🔥 ANIMASI KAMERA KUNING -->
            <div class="flex justify-center mb-4">
                <div class="camera-character">
                    <div class="camera-body" id="camera">
                        <div class="flash" id="flash"></div>
                        <div class="lens">
                            <div class="eye">
                                <div class="pupil"></div>
                            </div>
                            <div class="eye">
                                <div class="pupil"></div>
                            </div>
                        </div>
                        <div class="smile" id="smile"></div>
                    </div>
                </div>
            </div>

            <h2 class="text-3xl font-bold text-gray-900 text-center">Log in or sign up</h2>
            <p class="text-gray-600 text-center text-sm">Masuk untuk mengelola sewa kamera Anda </p>

            <!-- LOGIN SOSIAL -->
            <div class="space-y-3">
                <a href="{{ route('auth.google') }}"
                    class="w-full flex items-center justify-center gap-2 border rounded-full py-2 shadow hover:bg-gray-100 transition">
                    <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google" class="w-5 h-5">
                    Continue with Google
                </a>
                <button disabled
                    class="w-full flex items-center justify-center gap-2 border rounded-full py-2 shadow text-gray-400 cursor-not-allowed">
                    <img src="https://www.svgrepo.com/show/452196/microsoft.svg" alt="Microsoft" class="w-5 h-5">
                    Continue with Microsoft Account
                </button>
                <button disabled
                    class="w-full flex items-center justify-center gap-2 border rounded-full py-2 shadow text-gray-400 cursor-not-allowed">
                    <img src="https://www.svgrepo.com/show/452210/apple-black.svg" alt="Apple" class="w-5 h-5">
                    Continue with Apple
                </button>
            </div>

            <div class="flex items-center justify-center my-4">
                <span class="border-t border-gray-300 w-24"></span>
                <span class="mx-2 text-gray-500 text-sm">OR</span>
                <span class="border-t border-gray-300 w-24"></span>
            </div>

            <!-- FORM LOGIN -->
            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <div>
                    <x-input-label for="email" :value="__('Email')" />
                    <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" required autofocus />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="password" :value="__('Password')" />
                    <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center">
                        <input type="checkbox" name="remember"
                            class="rounded border-gray-300 text-yellow-500 focus:ring-yellow-400">
                        <span class="ml-2 text-sm text-gray-600">Remember me</span>
                    </label>
                    <a href="{{ route('password.request') }}" class="text-sm text-yellow-500 hover:text-yellow-600">
                        Lupa Password?
                    </a>
                </div>

                <x-primary-button id="loginBtn"
                    class="w-full justify-center bg-yellow-500 hover:bg-yellow-600 text-black">
                    {{ __('Log in') }}
                </x-primary-button>
            </form>

            <p class="text-center text-sm text-gray-600 mt-6">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-yellow-500 hover:underline font-semibold">
                    Daftar Sekarang
                </a>
            </p>

            <div class="text-center text-xs text-gray-400 mt-8">
                <a href="#" class="hover:text-gray-600">Terms of Use</a> |
                <a href="#" class="hover:text-gray-600">Privacy Policy</a>
            </div>
        </div>
    </div>

    <!-- ✨ STYLE KAMERA -->
    <style>
        .camera-character {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .camera-body {
            position: relative;
            width: 160px;
            height: 110px;
            background: #FFD54F;
            border-radius: 20px;
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.15);
            transition: transform 0.3s ease;
        }

        .camera-body:hover {
            transform: scale(1.05);
        }

        .flash {
            position: absolute;
            top: 10px;
            right: 20px;
            width: 20px;
            height: 20px;
            background: #fff;
            border-radius: 50%;
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.3);
            transition: box-shadow 0.2s ease;
        }

        .lens {
            position: absolute;
            top: 30px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 10px;
        }

        .eye {
            width: 40px;
            height: 40px;
            background: white;
            border-radius: 50%;
            overflow: hidden;
            position: relative;
        }

        .pupil {
            position: absolute;
            top: 13px;
            left: 13px;
            width: 12px;
            height: 12px;
            background: black;
            border-radius: 50%;
            transition: transform 0.05s linear;
        }

        .smile {
            position: absolute;
            bottom: 15px;
            left: 50%;
            transform: translateX(-50%);
            width: 50px;
            height: 8px;
            background: #333;
            border-radius: 20px;
            transition: height 0.2s ease, border-radius 0.2s ease;
        }

        .smile.happy {
            height: 15px;
            border-radius: 50px / 15px;
        }
    </style>

    <!-- ✨ SCRIPT ANIMASI -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const pupils = document.querySelectorAll('.pupil');
            const flash = document.getElementById('flash');
            const smile = document.getElementById('smile');
            const loginBtn = document.getElementById('loginBtn');
            const camera = document.getElementById('camera');

            // Mata ngikutin kursor
            document.addEventListener('mousemove', (e) => {
                const x = (e.clientX / window.innerWidth - 0.5) * 25;
                const y = (e.clientY / window.innerHeight - 0.5) * 25;
                pupils.forEach(p => {
                    p.style.transform = `translate(${x}px, ${y}px)`;
                });
            });

            // Kamera kedip tiap 3 detik
            setInterval(() => {
                pupils.forEach(p => p.style.height = '2px');
                setTimeout(() => {
                    pupils.forEach(p => p.style.height = '12px');
                }, 150);
            }, 3000);

            // Flash nyala pas hover tombol login
            loginBtn.addEventListener('mouseenter', () => {
                flash.style.boxShadow = '0 0 20px 8px rgba(255,255,255,0.9)';
                smile.classList.add('happy');
            });
            loginBtn.addEventListener('mouseleave', () => {
                flash.style.boxShadow = '0 0 10px rgba(255,255,255,0.3)';
                smile.classList.remove('happy');
            });

            // Flash blink pas diklik (login)
            loginBtn.addEventListener('click', () => {
                flash.style.boxShadow = '0 0 40px 15px rgba(255,255,255,1)';
                setTimeout(() => {
                    flash.style.boxShadow = '0 0 10px rgba(255,255,255,0.3)';
                }, 300);
            });
        });
    </script>
</x-guest-layout>