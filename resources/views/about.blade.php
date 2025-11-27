@extends('layouts.viewcam')

@section('title', 'Tentang Kami')

@section('content')

        {{-- HERO SECTION --}}
        <section class="relative overflow-hidden py-28">

            {{-- Background Image --}}
            <div class="absolute inset-0">
                <img src="{{ asset('storage/uploads/IM.jpeg') }}" class="w-full h-full object-cover object-center opacity-90">
            </div>

            {{-- Overlay agar teks tetap terbaca --}}
            <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/40 to-black/60"></div>

            <div class="relative max-w-7xl mx-auto px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto text-white">

                    {{-- Badge kecil --}}
                    <div
                        class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-md text-white px-4 py-2 rounded-full text-sm font-semibold mb-6 shadow-lg">
                        <span class="w-2 h-2 bg-amber-400 rounded-full animate-pulse"></span>
                        Dipercaya oleh ribuan kreator
                    </div>

                    {{-- Title --}}
                    <h1 class="text-5xl md:text-6xl lg:text-7xl font-black mb-6 tracking-tight leading-tight">
                        Wujudkan Kreativitas
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 to-orange-400">
                            Tanpa Batas
                        </span>
                    </h1>

                    {{-- Subtitle --}}
                    <p class="text-xl md:text-2xl text-gray-100 mb-8 leading-relaxed">
                        Platform penyewaan kamera modern dengan AI-powered recommendation system
                        yang membantu kamu menemukan gear sempurna untuk setiap momen.
                    </p>

                    {{-- Buttons --}}
                    <div class="flex flex-wrap gap-4 justify-center">
                        <a href="#features"
                            class="px-8 py-4 bg-gradient-to-r from-amber-500 to-orange-600 text-white rounded-xl font-bold shadow-xl hover:shadow-2xl hover:scale-105 transition-all duration-200">
                            Jelajahi Fitur
                        </a>

                        <a href="#contact"
                            class="px-8 py-4 bg-white/20 backdrop-blur text-white rounded-xl font-bold border border-white/30 hover:bg-white/30 hover:shadow-lg transition-all duration-200">
                            Hubungi Kami
                        </a>
                    </div>

                </div>
            </div>
        </section>


        {{-- STATS SECTION --}}
        <section class="py-16 bg-white border-y border-gray-100">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                    @foreach ([
        ['number' => '5000+', 'label' => 'Happy Customers'],
        ['number' => '200+', 'label' => 'Camera Collections'],
        ['number' => '15+', 'label' => 'City Coverage'],
        ['number' => '4.9/5', 'label' => 'Customer Rating']
    ] as $stat)
                        <div class="text-center">
                            <div class="text-4xl md:text-5xl font-black text-transparent bg-clip-text bg-gradient-to-r from-amber-600 to-orange-600 mb-2">
                                {{ $stat['number'] }}
                            </div>
                            <div class="text-gray-600 font-medium">{{ $stat['label'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ABOUT STORY SECTION --}}
        <section class="py-20 bg-gradient-to-b from-white to-slate-50">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="grid lg:grid-cols-2 gap-16 items-center">
                    <div>
                        <div class="inline-block px-4 py-2 bg-amber-100 text-amber-800 rounded-full text-sm font-bold mb-6">
                            TENTANG VIEWCAM
                        </div>
                        <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-6 leading-tight">
                            Mengubah Cara Kamu <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-600 to-orange-600">Menyewa Kamera</span>
                        </h2>
                        <p class="text-lg text-gray-600 mb-6 leading-relaxed">
                            ViewCam lahir dari pengalaman pribadi saat mencari kamera untuk project kreatif. 
                            Kami sadar betapa sulitnya menemukan gear yang tepat dengan budget yang pas.
                        </p>
                        <p class="text-lg text-gray-600 mb-8 leading-relaxed">
                            Dengan menggabungkan teknologi AI dan database lengkap, kami hadir sebagai solusi 
                            yang membuat proses rental jadi cepat, mudah, dan menyenangkan—mulai dari pemula 
                            hingga profesional.
                        </p>

                        <div class="space-y-4">
                            @foreach ([
        ['icon' => '✓', 'text' => 'Sistem rekomendasi berbasis AI yang akurat'],
        ['icon' => '✓', 'text' => 'Database lengkap dengan 200+ pilihan gear'],
        ['icon' => '✓', 'text' => 'Proses booking yang simple dan transparan'],
        ['icon' => '✓', 'text' => 'Customer support yang responsif 24/7']
    ] as $item)
                                <div class="flex items-start gap-3">
                                    <div class="w-6 h-6 rounded-full bg-gradient-to-r from-amber-600 to-orange-600 flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                                        {{ $item['icon'] }}
                                    </div>
                                    <p class="text-gray-700 font-medium">{{ $item['text'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="relative">
                        <div class="absolute inset-0 bg-gradient-to-r from-amber-400 to-orange-500 rounded-3xl transform rotate-3 opacity-20"></div>
                        <div class="relative bg-white rounded-3xl shadow-2xl p-8 border border-gray-100">
                            <div class="aspect-square bg-gradient-to-br from-amber-100 to-orange-100 rounded-2xl flex items-center justify-center">
                                <svg class="w-32 h-32 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- FEATURES SECTION --}}
        <section id="features" class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto mb-16">
                    <div class="inline-block px-4 py-2 bg-amber-100 text-amber-800 rounded-full text-sm font-bold mb-6">
                        KENAPA PILIH KAMI
                    </div>
                    <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-6">
                        Fitur yang Membuat <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-600 to-orange-600">Perbedaan</span>
                    </h2>
                    <p class="text-xl text-gray-600">
                        Teknologi terdepan untuk pengalaman rental terbaik
                    </p>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ([
        [
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>',
            'title' => 'AI Recommendation',
            'desc' => 'Machine learning yang menganalisis kebutuhanmu dan memberikan rekomendasi gear paling cocok'
        ],
        [
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>',
            'title' => 'Real-time Availability',
            'desc' => 'Cek ketersediaan gear secara real-time dan booking langsung tanpa perlu konfirmasi manual'
        ],
        [
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>',
            'title' => 'Asuransi & Garansi',
            'desc' => 'Semua gear dilindungi asuransi dan garansi, jadi kamu bisa fokus berkarya tanpa khawatir'
        ],
        [
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>',
            'title' => 'Expert Support',
            'desc' => 'Tim ahli siap membantu kamu memilih gear dan memberikan tips untuk hasil maksimal'
        ],
        [
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>',
            'title' => 'Harga Transparan',
            'desc' => 'Tidak ada biaya tersembunyi. Yang kamu lihat adalah yang kamu bayar, simple & jelas'
        ],
        [
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>',
            'title' => 'Fast Delivery',
            'desc' => 'Pengiriman cepat ke lokasi kamu atau ambil langsung di store terdekat'
        ]
    ] as $feature)
                        <div class="group relative p-8 bg-gradient-to-br from-white to-slate-50 rounded-2xl border-2 border-gray-100 hover:border-amber-400 hover:shadow-xl transition-all duration-300">
                            <div class="w-14 h-14 bg-gradient-to-br from-amber-500 to-orange-500 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    {!! $feature['icon'] !!}
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-3">{{ $feature['title'] }}</h3>
                            <p class="text-gray-600 leading-relaxed">{{ $feature['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- CTA SECTION --}}
        <section class="py-20 bg-gradient-to-br from-amber-600 via-orange-600 to-red-600 text-white relative overflow-hidden">
            <div class="absolute inset-0 bg-black opacity-10"></div>
            <div class="max-w-5xl mx-auto px-6 lg:px-8 text-center relative z-10">
                <h2 class="text-4xl md:text-5xl font-black mb-6">
                    Siap Mulai Project Berikutnya?
                </h2>
                <p class="text-xl md:text-2xl mb-10 opacity-90">
                    Dapatkan gear terbaik dan wujudkan ide kreatifmu hari ini
                </p>
                <a href="/dashboard" class="inline-block px-10 py-5 bg-white text-amber-600 rounded-xl font-bold text-lg shadow-2xl hover:scale-105 hover:shadow-3xl transition-all duration-200">
                    Mulai Explore Gear
                </a>
            </div>
        </section>

        {{-- CONTACT SECTION --}}
        <section id="contact" class="py-20 bg-slate-50">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto mb-16">
                    <div class="inline-block px-4 py-2 bg-amber-100 text-amber-800 rounded-full text-sm font-bold mb-6">
                        HUBUNGI KAMI
                    </div>
                    <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-6">
                        Mari <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-600 to-orange-600">Terhubung</span>
                    </h2>
                    <p class="text-xl text-gray-600">
                        Ada pertanyaan atau ingin bekerja sama? Tim kami siap membantu!
                    </p>
                </div>

                <div class="grid md:grid-cols-3 gap-8 max-w-5xl mx-auto">
                    @foreach ([
                                                [
                                                    'icon' => 'https://cdn-icons-png.flaticon.com/512/733/733585.png',
                                                    'title' => 'WhatsApp',
                                                    'subtitle' => 'Chat langsung dengan kami',
                                                    'action' => 'Kirim Pesan',
                                                    'link' => 'https://wa.me/6282144501807?text=' . urlencode('Halo kak, saya ingin bertanya terkait layanan penyewaan kamera,kamu gay yaa'),
                                                    'gradient' => 'from-green-500 to-emerald-600'
                                                ],
                                                [
                                                    'icon' => 'https://cdn-icons-png.flaticon.com/512/174/174855.png',
                                                    'title' => 'Instagram',
                                                    'subtitle' => 'Follow untuk update terbaru',
                                                    'action' => 'Follow Kami',
                                                    'link' => 'https://www.instagram.com/anothergery_?utm_source=qr',
                                                    'gradient' => 'from-pink-500 to-purple-600'
                                                ],
                                                [
                                                    'icon' => 'https://cdn-icons-png.flaticon.com/512/732/732200.png',
                                                    'title' => 'Email',
                                                    'subtitle' => 'Untuk pertanyaan detail',
                                                    'action' => 'Kirim Email',
                                                    'link' => 'mailto:smpsslametriyadisoa@gmail.com',
                                                    'gradient' => 'from-blue-500 to-cyan-600'
                                                ]
                        ] as $contact)
                                <a href="{{ $contact['link'] }}" class="group relative bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-transparent hover:shadow-2xl transition-all duration-300 overflow-hidden">
                                    <div class="absolute inset-0 bg-gradient-to-br {{ $contact['gradient'] }} opacity-0 group-hover:opacity-5 transition-opacity duration-300"></div>

                                    <div class="relative">
                                        <div class="w-16 h-16 bg-gradient-to-br {{ $contact['gradient'] }} rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                                            <img src="{{ $contact['icon'] }}" class="w-8 h-8" alt="{{ $contact['title'] }}">
                                        </div>

                                        <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $contact['title'] }}</h3>
                                        <p class="text-gray-600 mb-6">{{ $contact['subtitle'] }}</p>

                                        <div class="inline-flex items-center gap-2 text-transparent bg-clip-text bg-gradient-to-r {{ $contact['gradient'] }} font-bold group-hover:gap-3 transition-all">
                                            {{ $contact['action'] }}
                                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                            </svg>
                                        </div>
                                    </div>
                                </a>
                    @endforeach
                </div>
            </div>
        </section>

@endsection