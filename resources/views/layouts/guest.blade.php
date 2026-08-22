<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'EcoTrack') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link href="https://fonts.bunny.net/css?family=fraunces:400,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            @keyframes drift-gradient {
                0%   { background-position: 0% 50%; }
                50%  { background-position: 100% 50%; }
                100% { background-position: 0% 50%; }
            }
            @keyframes leaf-rise {
                0%   { transform: translateY(0) translateX(0) rotate(0deg); opacity: 0; }
                10%  { opacity: 0.7; }
                50%  { transform: translateY(-55vh) translateX(25px) rotate(160deg); opacity: 0.55; }
                90%  { opacity: 0.2; }
                100% { transform: translateY(-115vh) translateX(-15px) rotate(320deg); opacity: 0; }
            }
            body {
                background: linear-gradient(120deg, #EAF0E7, #F3EFE3, #E6EEE4, #EAF0E7);
                background-size: 300% 300%;
                animation: drift-gradient 18s ease-in-out infinite;
            }
            .leaf-layer {
                position: fixed;
                inset: 0;
                z-index: 0;
                pointer-events: none;
                overflow: hidden;
            }
        </style>
    </head>
    <body class="font-sans text-ink antialiased">

        <div class="leaf-layer">
            <span style="position:absolute; left:10%; bottom:-10vh; width:26px; height:26px; color:#1F4D36; animation: leaf-rise 15s linear infinite 0s;">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor"><path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8z"/></svg>
            </span>
            <span style="position:absolute; left:80%; bottom:-10vh; width:20px; height:20px; color:#B98530; animation: leaf-rise 18s linear infinite 4s;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8z"/></svg>
            </span>
            <span style="position:absolute; left:45%; bottom:-10vh; width:22px; height:22px; color:#6FA287; animation: leaf-rise 13s linear infinite 7s;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8z"/></svg>
            </span>
        </div>

        <div class="min-h-screen flex flex-col items-center justify-center px-4 relative z-10">

            <a href="/" class="flex items-center gap-2 mb-6">
                <svg class="w-8 h-8 text-forest" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .672-3 1.5S10.343 11 12 11s3 .672 3 1.5-1.343 1.5-3 1.5m0-6V6m0 8v1m0-9c1.11 0 2.08.402 2.599 1M9.401 16c.519.598 1.489 1 2.599 1m9-5a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="font-display text-2xl text-forest-dark">EcoTrack</span>
            </a>

            <div class="w-full sm:max-w-md px-8 py-8 bg-white shadow-sm rounded-2xl border-t-4 border-forest">
                {{ $slot }}
            </div>

        </div>
    </body>
</html>
