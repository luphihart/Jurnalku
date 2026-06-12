<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'JURNALKU') }}</title>

        <!-- Google Fonts: Inter -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Favicon SVG (Book Icon) -->
        <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>📘</text></svg>">

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Force dark class on HTML root for guest auth screens -->
        <script>
            document.documentElement.classList.add('dark');
        </script>

        <style>
            body {
                font-family: 'Inter', sans-serif;
            }
        </style>
    </head>
    <body class="antialiased text-slate-100 bg-slate-950 selection:bg-blue-600/30">
        <div class="min-h-screen flex flex-col justify-center items-center p-6 relative overflow-hidden bg-[radial-gradient(ellipse_80%_80%_at_50%_-20%,rgba(30,58,138,0.25),rgba(255,255,255,0))]">
            <!-- Modern Grid/Mesh background pattern -->
            <div class="absolute inset-0 bg-[linear-gradient(to_right,#1e293b_1px,transparent_1px),linear-gradient(to_bottom,#1e293b_1px,transparent_1px)] bg-[size:4rem_4rem] [mask-image:radial-gradient(ellipse_60%_50%_at_50%_40%,#000_70%,transparent_100%)] opacity-[0.15] pointer-events-none"></div>

            <!-- Premium Deep Space Neon Glows in the Background -->
            <div class="absolute top-[-10%] left-[-10%] w-[50%] h-[50%] bg-blue-500/10 rounded-full blur-[120px] pointer-events-none animate-pulse" style="animation-duration: 8s;"></div>
            <div class="absolute bottom-[-10%] right-[-10%] w-[50%] h-[50%] bg-indigo-500/10 rounded-full blur-[120px] pointer-events-none animate-pulse" style="animation-duration: 12s;"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[60%] h-[60%] bg-purple-500/5 rounded-full blur-[120px] pointer-events-none"></div>

            <!-- Brand Header -->
            <div class="mb-8 z-10 flex flex-col items-center">
                <a href="/" class="flex items-center gap-3">
                    @if(setting('brand_logo'))
                        <img src="{{ asset('storage/' . setting('brand_logo')) }}" class="w-12 h-12 rounded-2xl object-cover drop-shadow-[0_0_15px_rgba(59,130,246,0.35)] border border-slate-800">
                    @else
                        <x-application-logo class="w-12 h-12 drop-shadow-[0_0_15px_rgba(59,130,246,0.35)]" />
                    @endif
                    <span class="font-extrabold text-3xl tracking-wider bg-gradient-to-r from-blue-400 via-indigo-300 to-indigo-400 bg-clip-text text-transparent">{{ setting('brand_nama_sekolah', 'JURNALKU') }}</span>
                </a>
                <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-[0.3em] mt-3">Catat. Pantau. Berkembang.</p>
            </div>

            <!-- Sleek Glassmorphic Dark Container (Permanently Dark) -->
            <div class="w-full sm:max-w-md bg-slate-900/40 backdrop-blur-xl border border-slate-800/60 rounded-3xl shadow-[0_20px_50px_rgba(0,0,0,0.5)] overflow-hidden p-8 sm:p-10 transition-all relative z-10">
                {{ $slot }}
            </div>

            <!-- Dynamic footer copyright at the bottom of login page -->
            <div class="mt-6 text-center text-xs text-slate-500 dark:text-slate-400 relative z-10">
                {{ setting('brand_teks_footer', '© 2026 JURNALKU') }}
            </div>
        </div>
    </body>
</html>
