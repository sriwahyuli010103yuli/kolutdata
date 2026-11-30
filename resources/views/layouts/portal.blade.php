<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Rumah Inovasi - BPS Kabupaten Kolaka Utara')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-bps.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col selection:bg-orange-500 selection:text-white">

    <!-- Top Announcement / Topbar -->
    <header class="bg-white border-b border-slate-200/80 sticky top-0 z-40 backdrop-blur-md bg-white/95">
        <div class="w-full px-4 sm:px-6">
            <div class="flex items-center justify-between h-20">
                <!-- Sudut Kiri Atas: Logo BPS Resmi (Pintu Rahasia Login Super Admin) -->
                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-3">
                        <!-- Logo BPS: Klik untuk Masuk ke Halaman Login Super Admin (Tersembunyi) -->
                        <a href="{{ auth()->check() ? route('admin.applications.index') : route('login') }}" 
                           title="{{ auth()->check() ? 'Panel Kelola Super Admin' : 'Login Administrator' }}"
                           class="block cursor-pointer transition-transform hover:scale-105 active:scale-95 duration-200 select-none group/logo">
                            <img src="{{ asset('images/logo-bps.png') }}" 
                                 alt="Logo Badan Pusat Statistik" 
                                 class="h-12 w-auto object-contain drop-shadow-xs" 
                                 onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/2/28/Badan_Pusat_Statistik.png'">
                        </a>

                        <!-- Teks Brand: Menuju ke Beranda Portal Utama -->
                        <a href="{{ route('portal.index') }}" class="border-l-2 border-slate-200 pl-3 group hover:opacity-90 transition">
                            <span class="block text-xs font-semibold tracking-wider text-blue-900 uppercase">
                                Badan Pusat Statistik
                            </span>
                            <span class="block text-base sm:text-lg font-extrabold text-slate-900 tracking-tight leading-tight">
                                Rumah Inovasi
                            </span>
                            <span class="block text-[11px] font-semibold text-blue-600">
                                BPS Kabupaten Kolaka Utara
                            </span>
                        </a>
                    </div>
                </div>

                <!-- Sudut Kanan: Tanggal, Status & Menu Khusus Admin (Hanya Tampil Jika Login) -->
                <div class="flex items-center gap-3">
                    <div class="hidden md:flex flex-col text-right pr-3 {{ auth()->check() ? 'border-r border-slate-200' : '' }}">
                        <span class="text-xs font-semibold text-slate-700" id="liveClock">
                            {{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}
                        </span>
                        <span class="text-[11px] text-emerald-600 font-medium flex items-center justify-end gap-1">
                            <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            Portal Aktif & Terintegrasi
                        </span>
                    </div>

                    @auth
                        <!-- Menu Admin Panel & Logout (Hanya Terlihat Jika Sudah Login Super Admin) -->
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.applications.index') }}" 
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-blue-700 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors border border-blue-200">
                                <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span>Kelola Aplikasi</span>
                            </a>

                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" 
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 rounded-lg transition-colors border border-rose-200">
                                    <svg class="w-3.5 h-3.5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                    <span>Keluar</span>
                                </button>
                            </form>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow">
        @if(session('notice'))
            <div class="w-full px-4 sm:px-6 pt-4">
                <div class="bg-amber-50 border border-amber-200 text-amber-900 px-4 py-3 rounded-xl flex items-center justify-between text-sm shadow-sm">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>{{ session('notice') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-amber-500 hover:text-amber-700">✕</button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer BPS Resmi -->
    <footer class="bg-white border-t border-slate-200 mt-16 py-8">
        <div class="w-full px-4 sm:px-6">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-slate-500">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo-bps.png') }}" alt="Logo BPS" class="h-6 w-auto opacity-75">
                    <span>
                        &copy; {{ date('Y') }} <strong>Badan Pusat Statistik Kabupaten Kolaka Utara</strong>. Rumah Inovasi.
                    </span>
                </div>
                <div class="flex items-center gap-6">
                    <a href="https://kolutkab.bps.go.id" target="_blank" class="hover:text-blue-600 transition">Portal Resmi BPS Kolut</a>
                    <span class="text-slate-300">•</span>
                    <a href="https://sultra.bps.go.id" target="_blank" class="hover:text-blue-600 transition">BPS Sulawesi Tenggara</a>
                    <span class="text-slate-300">•</span>
                    <a href="https://www.bps.go.id" target="_blank" class="hover:text-blue-600 transition">BPS RI</a>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
