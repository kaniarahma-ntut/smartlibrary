<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Library - Selamat Datang</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-body text-royal-ink min-h-screen flex flex-col">

    {{-- Header / Navigation (simple, no auth needed) --}}
    <header class="w-full bg-deep-navy shadow-md">
        <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img src="{{ asset('logo-full.png') }}" alt="Smart Library" class="h-10 w-auto">
                <span class="text-white font-header text-xl font-bold">Smart Library</span>
            </a>
            <a href="{{ route('login') }}" class="text-frost-white hover:text-white transition font-semibold">Masuk</a>
        </div>
    </header>

    {{-- Hero Section --}}
    <main class="flex-1 flex flex-col justify-center items-center px-4 py-16 text-center">
        <div class="max-w-2xl mx-auto">
            {{-- Logo with shadow --}}
            <img src="{{ asset('logo-full.png') }}" alt="Smart Library Logo" class="mx-auto h-24 md:h-32 w-auto drop-shadow-lg">

            <h1 class="mt-8 text-4xl md:text-6xl font-header font-bold text-deep-navy leading-tight">
                Selamat Datang di<br> <span class="text-electric-blue">Smart Library</span>
            </h1>

            <p class="mt-6 text-lg md:text-xl text-royal-ink/80 max-w-xl mx-auto">
                Sistem manajemen perpustakaan modern yang profesional, kokoh, dan tepercaya.
            </p>

            {{-- CTA Buttons --}}
            <div class="mt-10 flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('google.login') }}"
                   class="inline-flex items-center justify-center gap-2 px-8 py-3 bg-electric-blue text-white font-header font-semibold rounded-lg shadow-lg hover:bg-royal-ink transition-colors text-lg">
                    {{-- Google Icon --}}
                    <svg class="w-5 h-5" viewBox="0 0 24 24">
                        <path fill="currentColor" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 0 1-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z"/>
                        <path fill="currentColor" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                        <path fill="currentColor" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                        <path fill="currentColor" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                    </svg>
                    Masuk dengan Google
                </a>
            </div>

            <p class="mt-6 text-sm text-royal-ink/60">
                Hanya untuk anggota terdaftar. Hubungi admin jika belum memiliki akun.
            </p>
        </div>
    </main>

    {{-- Footer --}}
    <footer class="w-full bg-deep-navy py-6">
        <div class="max-w-6xl mx-auto px-4 text-center text-frost-white text-sm">
            &copy; {{ date('Y') }} Smart Library. All rights reserved.
        </div>
    </footer>
</body>
</html>
