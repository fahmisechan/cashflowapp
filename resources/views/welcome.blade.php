<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        
        <title>{{ config('app.name', 'Cashflow App') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            body { font-family: 'Plus Jakarta Sans', sans-serif; }
        </style>
    </head>
    <body class="bg-gray-50 text-gray-900 antialiased min-h-screen flex flex-col">
        
        <!-- Navbar -->
        <nav class="w-full bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-gray-900 rounded-lg flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="white" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm-1-13h2v6h-2zm0 8h2v2h-2z" />
                    </svg>
                </div>
                <span class="font-bold text-lg tracking-tight">Cashflow</span>
            </div>
            
            <div class="flex items-center gap-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900 transition">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900 transition">Login</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="px-4 py-2 bg-gray-900 text-white text-sm font-medium rounded-lg hover:bg-gray-800 transition shadow-sm">Daftar</a>
                    @endif
                @endauth
            </div>
        </nav>

        <!-- Hero Section -->
        <main class="flex-1 w-full max-w-5xl mx-auto px-6 py-16 flex flex-col items-center justify-center text-center">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-gray-100 border border-gray-200 text-sm font-medium text-gray-800 mb-8">
                <span class="w-2 h-2 rounded-full bg-green-500"></span>
                Sistem Pendukung Keputusan SAW
            </div>
            
            <h1 class="text-5xl md:text-6xl font-extrabold tracking-tight text-gray-900 mb-6 leading-tight">
                Kelola Prioritas Pengeluaran <br/> <span class="text-gray-400">Lebih Cerdas</span>
            </h1>
            
            <p class="text-lg text-gray-600 max-w-2xl mx-auto mb-10 leading-relaxed">
                Aplikasi pencatatan keuangan yang terintegrasi dengan algoritma SAW (Simple Additive Weighting) untuk membantu Anda menentukan prioritas pengeluaran berdasarkan pendapatan dan kebutuhan.
            </p>
            
            <div class="flex flex-col sm:flex-row items-center gap-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-8 py-3.5 bg-gray-900 text-white text-base font-semibold rounded-xl hover:bg-gray-800 transition shadow-sm w-full sm:w-auto">
                        Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('register') }}" class="px-8 py-3.5 bg-gray-900 text-white text-base font-semibold rounded-xl hover:bg-gray-800 transition shadow-sm w-full sm:w-auto">
                        Mulai Sekarang
                    </a>
                    <a href="{{ route('login') }}" class="px-8 py-3.5 bg-white border border-gray-200 text-gray-700 text-base font-semibold rounded-xl hover:bg-gray-50 transition w-full sm:w-auto">
                        Masuk
                    </a>
                @endauth
            </div>
            
            <div class="mt-20 border border-gray-200 bg-white p-6 md:p-10 rounded-3xl shadow-sm w-full">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-left">
                    <div>
                        <div class="w-12 h-12 bg-gray-50 rounded-2xl border border-gray-100 flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Catat Pengeluaran</h3>
                        <p class="text-sm text-gray-600">Catat setiap pengeluaran harian maupun bulanan dengan mudah dan cepat.</p>
                    </div>
                    <div>
                        <div class="w-12 h-12 bg-gray-50 rounded-2xl border border-gray-100 flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Metode SAW</h3>
                        <p class="text-sm text-gray-600">Sistem otomatis menghitung prioritas berdasarkan parameter dari profil keuangan Anda.</p>
                    </div>
                    <div>
                        <div class="w-12 h-12 bg-gray-50 rounded-2xl border border-gray-100 flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Keputusan Tepat</h3>
                        <p class="text-sm text-gray-600">Dapatkan rekomendasi terbaik tentang alokasi dana untuk masa depan yang lebih stabil.</p>
                    </div>
                </div>
            </div>
        </main>
        
        <footer class="w-full text-center py-6 text-sm text-gray-500 border-t border-gray-200 bg-white mt-auto">
            &copy; {{ date('Y') }} Cashflow App &middot; SPK Metode SAW.
        </footer>
    </body>
</html>