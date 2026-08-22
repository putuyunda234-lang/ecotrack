<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'EcoTrack') }} — Bank Sampah & Laporan Lingkungan</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link href="https://fonts.bunny.net/css?family=fraunces:400,600,700|ibm-plex-mono:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            /* Gradient lembut yang bergeser pelan di background */
            @keyframes drift-gradient {
                0%   { background-position: 0% 50%; }
                50%  { background-position: 100% 50%; }
                100% { background-position: 0% 50%; }
            }

            /* Daun melayang naik dengan sedikit ayunan dan rotasi */
            @keyframes leaf-rise {
                0%   { transform: translateY(0) translateX(0) rotate(0deg); opacity: 0; }
                10%  { opacity: 0.8; }
                50%  { transform: translateY(-55vh) translateX(25px) rotate(160deg); opacity: 0.65; }
                90%  { opacity: 0.25; }
                100% { transform: translateY(-115vh) translateX(-15px) rotate(320deg); opacity: 0; }
            }

            body {
                position: relative;
                overflow-x: hidden;
                background: linear-gradient(120deg, #EAF0E7, #F3EFE3, #E6EEE4, #EAF0E7);
                background-size: 300% 300%;
                animation: drift-gradient 18s ease-in-out infinite;
            }

            .leaf-layer {
                position: fixed;
                inset: 0;
                z-index: 1;
                pointer-events: none;
                overflow: hidden;
            }
        </style>
    </head>
    <body class="font-sans antialiased text-ink">

        <!-- Layer daun melayang -->
        <div class="leaf-layer">
            <span style="position:absolute; left:6%; bottom:-10vh; width:34px; height:34px; color:#1F4D36; animation: leaf-rise 13s linear infinite 0s;">
                <svg width="34" height="34" viewBox="0 0 24 24" fill="currentColor"><path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8z"/></svg>
            </span>
            <span style="position:absolute; left:18%; bottom:-10vh; width:22px; height:22px; color:#6FA287; animation: leaf-rise 17s linear infinite 2s;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8z"/></svg>
            </span>
            <span style="position:absolute; left:32%; bottom:-10vh; width:28px; height:28px; color:#B98530; animation: leaf-rise 11s linear infinite 5s;">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor"><path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8z"/></svg>
            </span>
            <span style="position:absolute; left:50%; bottom:-10vh; width:20px; height:20px; color:#1F4D36; animation: leaf-rise 15s linear infinite 1s;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8z"/></svg>
            </span>
            <span style="position:absolute; left:68%; bottom:-10vh; width:30px; height:30px; color:#6FA287; animation: leaf-rise 19s linear infinite 4s;">
                <svg width="30" height="30" viewBox="0 0 24 24" fill="currentColor"><path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8z"/></svg>
            </span>
            <span style="position:absolute; left:82%; bottom:-10vh; width:24px; height:24px; color:#B98530; animation: leaf-rise 12s linear infinite 7s;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8z"/></svg>
            </span>
            <span style="position:absolute; left:92%; bottom:-10vh; width:26px; height:26px; color:#1F4D36; animation: leaf-rise 16s linear infinite 3s;">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor"><path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8z"/></svg>
            </span>
        </div>

        <!-- Navigasi -->
        <nav class="max-w-6xl mx-auto px-6 py-6 flex items-center justify-between relative z-10">
            <div class="flex items-center gap-2">
                <svg class="w-7 h-7 text-forest" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .672-3 1.5S10.343 11 12 11s3 .672 3 1.5-1.343 1.5-3 1.5m0-6V6m0 8v1m0-9c1.11 0 2.08.402 2.599 1M9.401 16c.519.598 1.489 1 2.599 1m9-5a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="font-display text-xl text-forest-dark">EcoTrack</span>
            </div>
            <div class="flex items-center gap-4">
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="text-sm font-medium text-ink/70 hover:text-forest transition">Dashboard</a>
                @else
                    <a href="{{ route('login') }}"
                       class="text-sm font-medium text-ink/70 hover:text-forest transition">Masuk</a>
                    <a href="{{ route('register') }}"
                       class="inline-flex items-center px-4 py-2 bg-forest text-white text-sm font-medium rounded-full hover:bg-forest-dark transition">
                        Daftar
                    </a>
                @endauth
            </div>
        </nav>

        <!-- Hero -->
        <section class="relative overflow-hidden">
            <div class="max-w-6xl mx-auto px-6 pt-12 pb-20 relative z-10">
            <div class="max-w-2xl">
                <span class="inline-block text-xs font-semibold uppercase tracking-wider text-forest bg-forest/10 px-3 py-1 rounded-full mb-5">
                    Bank Sampah Digital
                </span>
                <h1 class="font-display text-4xl sm:text-5xl text-forest-dark leading-tight mb-5">
                    Setor sampah, dapat poin. Lapor lingkungan, buat perubahan.
                </h1>
                <p class="text-ink/60 text-lg mb-8 leading-relaxed">
                    EcoTrack membantu warga mencatat setoran sampah untuk ditukar poin, sekaligus melaporkan
                    titik-titik sampah liar di lingkungan sekitar agar cepat ditindaklanjuti.
                </p>
                <div class="flex flex-wrap gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="inline-flex items-center gap-2 px-6 py-3 bg-forest text-white rounded-full font-medium hover:bg-forest-dark transition">
                            Buka Dashboard
                        </a>
                    @else
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center gap-2 px-6 py-3 bg-forest text-white rounded-full font-medium hover:bg-forest-dark transition">
                            Mulai Sekarang
                        </a>
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center gap-2 px-6 py-3 bg-white text-forest border border-forest/30 rounded-full font-medium hover:bg-forest/5 transition">
                            Saya Sudah Punya Akun
                        </a>
                    @endauth
                </div>
            </div>
            </div>
        </section>

        <!-- Fitur -->
        <section class="max-w-6xl mx-auto px-6 pb-24">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">

                <div class="bg-white rounded-xl shadow-sm border-l-4 border-forest p-6">
                    <div class="w-10 h-10 rounded-full bg-forest/10 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-forest" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                    </div>
                    <h3 class="font-display text-lg text-ink mb-2">Setor Sampah</h3>
                    <p class="text-sm text-ink/60 leading-relaxed">
                        Catat jenis dan berat sampah yang kamu setor. Poin dihitung otomatis
                        setelah diverifikasi petugas.
                    </p>
                </div>

                <div class="bg-white rounded-xl shadow-sm border-l-4 border-leaf p-6">
                    <div class="w-10 h-10 rounded-full bg-leaf/15 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-leaf" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3 class="font-display text-lg text-ink mb-2">Lapor Lingkungan</h3>
                    <p class="text-sm text-ink/60 leading-relaxed">
                        Temukan tumpukan sampah liar? Laporkan lokasinya lengkap dengan foto,
                        pantau statusnya sampai selesai ditangani.
                    </p>
                </div>

                <div class="bg-white rounded-xl shadow-sm border-l-4 border-gold p-6">
                    <div class="w-10 h-10 rounded-full bg-gold/15 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <h3 class="font-display text-lg text-ink mb-2">Pantau Poin</h3>
                    <p class="text-sm text-ink/60 leading-relaxed">
                        Lihat riwayat setoran dan total poin yang sudah terkumpul lewat
                        dashboard pribadi kamu, kapan saja.
                    </p>
                </div>

            </div>
        </section>

        <!-- Footer -->
        <footer class="border-t border-ink/10">
            <div class="max-w-6xl mx-auto px-6 py-6 flex flex-col sm:flex-row items-center justify-between gap-2">
                <p class="text-xs text-ink/40">
                    &copy; {{ date('Y') }} EcoTrack &mdash; Final Project ITB STIKOM Bali
                </p>
                <p class="text-xs text-ink/40 font-mono">
                    Bank Sampah &amp; Pelaporan Lingkungan
                </p>
            </div>
        </footer>

    </body>
</html>