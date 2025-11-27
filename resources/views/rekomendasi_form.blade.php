@extends('layouts.viewcam')

@section('title', 'Sistem Rekomendasi Kamera')

@section('content')

    {{-- CAMERA ANIMATION (HTML + CSS + JS) --}}
    <style>
        .camera-character {
            display: flex;
            justify-content: center;
        }

        .camera-body {
            width: 150px;
            height: 100px;
            background: #fbbf24;
            border-radius: 20px;
            padding: 14px;
            position: relative;
            box-shadow: 0 6px 20px rgba(251, 191, 36, 0.5);
            animation: float 3s ease-in-out infinite;
        }

        .flash {
            width: 20px;
            height: 20px;
            background: white;
            border-radius: 5px;
            position: absolute;
            top: 10px;
            right: 14px;
        }

        .lens {
            display: flex;
            justify-content: center;
            margin-top: 8px;
        }

        .eye {
            width: 38px;
            height: 38px;
            background: white;
            border-radius: 50%;
            margin: 0 6px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .pupil {
            width: 14px;
            height: 14px;
            background: black;
            border-radius: 50%;
            transition: transform 0.1s linear;
        }

        .smile {
            width: 50px;
            height: 20px;
            border-bottom: 4px solid black;
            border-radius: 0 0 40px 40px;
            position: absolute;
            bottom: 12px;
            left: 50%;
            transform: translateX(-50%);
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-6px);
            }
        }
    </style>

    <script>
        // Pupil follow cursor
        document.addEventListener("mousemove", e => {
            document.querySelectorAll(".pupil").forEach(pupil => {
                const rect = pupil.getBoundingClientRect();
                const x = e.clientX - (rect.left + rect.width / 2);
                const y = e.clientY - (rect.top + rect.height / 2);
                pupil.style.transform = `translate(${x / 18}px, ${y / 18}px)`;
            });
        });
    </script>

    <div class="flex justify-center mb-4">
        <div class="camera-character">
            <div class="camera-body">
                <div class="flash"></div>

                <div class="lens">
                    <div class="eye">
                        <div class="pupil"></div>
                    </div>
                    <div class="eye">
                        <div class="pupil"></div>
                    </div>
                </div>

                <div class="smile"></div>
            </div>
        </div>
    </div>

    <h1 class="text-4xl font-extrabold text-gray-800 mb-3 leading-tight">
        Temukan Kamera Impianmu
    </h1>
    <p class="text-gray-600 text-lg">
        Dapatkan rekomendasi kamera terbaik sesuai kebutuhan dan budgetmu
    </p>
    </div>


    <!-- ERROR MESSAGE -->
    @if ($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-lg mb-6 shadow-sm animate-slide-up">
            <div class="flex items-start">
                <svg class="w-5 h-5 text-red-500 mt-0.5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z">
                    </path>
                </svg>
                <div>
                    <h3 class="font-semibold text-red-800 mb-2">Ada yang perlu diperbaiki:</h3>
                    <ul class="list-disc pl-5 space-y-1 text-red-700">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif


    <!-- FORM -->
    <div class="bg-white rounded-2xl shadow-xl p-8 mb-10 border border-amber-100 animate-scale-in">
        <form action="{{ route('rekom.process') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label class="block text-gray-800 font-semibold mb-3 text-lg">
                    Ceritakan apa yang kamu cari:
                </label>

                <div class="relative">
                    <textarea name="query" rows="4"
                        placeholder="Contoh: Kamera murah untuk vlog, autofocus cepat, dan bisa low light"
                        class="w-full p-4 pr-12 rounded-xl border-2 border-gray-200 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 transition-all duration-200 resize-none shadow-sm">{{ old('query') }}</textarea>

                    <svg class="absolute right-4 top-4 w-6 h-6 text-gray-400" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
            </div>

            <button type="submit"
                class="w-full bg-gradient-to-r from-amber-500 to-orange-500 text-white font-semibold px-8 py-4 rounded-xl hover:from-amber-600 hover:to-orange-600 transform hover:scale-[1.02] transition-all duration-200 shadow-lg hover:shadow-xl">
                <span class="flex items-center justify-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                    Cari Rekomendasi Sekarang
                </span>
            </button>
            <a href="javascript:history.back()"
                class="mt-6 block text-center bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3 rounded-xl shadow-md hover:shadow-lg transition-all duration-200">
                Kembali ke Halaman Sebelumnya ?
            </a>
        </form>
    </div>



    <!-- TIPS -->
    <div class="grid md:grid-cols-3 gap-4">
        @php
            $tips = [
                ['color' => 'blue', 'title' => 'Budget', 'desc' => 'Sertakan kisaran harga yang kamu mau'],
                ['color' => 'green', 'title' => 'Kebutuhan', 'desc' => 'Untuk foto, video, vlog, atau semuanya?'],
                ['color' => 'purple', 'title' => 'Fitur', 'desc' => 'Sebutkan fitur wajib (stabilizer, low light, dll)']
            ];
        @endphp

        @foreach ($tips as $t)
            <div class="bg-white rounded-xl p-5 shadow-md hover:shadow-lg transition-all duration-200">
                <div class="flex items-start">
                    <div class="p-2 rounded-lg mr-3 bg-{{ $t['color'] }}-100">
                        <svg class="w-5 h-5 text-{{ $t['color'] }}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-800 mb-1">{{ $t['title'] }}</h3>
                        <p class="text-sm text-gray-600">{{ $t['desc'] }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>


    <!-- POPULAR SEARCH -->
    <div class="mt-10 text-center">
        <p class="text-gray-600 mb-3 font-medium">Pencarian Populer:</p>
        <div class="flex flex-wrap justify-center gap-2">
            @foreach ([' Kamera untuk pemula', ' Kamera vlog murah', ' Kamera profesional', 'Mirrorless terbaik'] as $search)
                <span
                    class="inline-block bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-full text-sm cursor-pointer transition-colors duration-200">
                    {{ $search }}
                </span>
            @endforeach
        </div>
    </div>

    </div>

@endsection