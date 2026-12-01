@props(['app'])

<div class="w-full h-36 flex items-center justify-center p-2 select-none">
@php
    $uploadedPath = (!empty($app->icon_image) && file_exists(public_path(ltrim($app->icon_image, '/')))) 
        ? ltrim($app->icon_image, '/') 
        : null;

    $defaultSlugPath = 'images/apps/' . $app->slug . '.png';
    $slugPath = file_exists(public_path($defaultSlugPath)) ? $defaultSlugPath : null;

    $finalImagePath = $uploadedPath ?? $slugPath;
    $hasCustomImage = !empty($finalImagePath);
@endphp

@if($hasCustomImage)
    <!-- Official Uploaded Brand Image -->
    <div class="w-full h-full flex items-center justify-center p-1">
        <img src="{{ asset($finalImagePath) }}" 
             alt="Logo {{ $app->name }}" 
             class="max-h-28 max-w-full w-auto object-contain rounded-lg transition-transform duration-300 group-hover:scale-105 drop-shadow-xs">
    </div>

@elseif($app->slug === 'pst')
    <!-- PST Logo: Pelayanan Statistik Terpadu BPS -->
    <svg class="w-full h-full max-h-32" viewBox="0 0 220 120" fill="none" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="gradPstBlue" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#0284c7"/>
                <stop offset="100%" stop-color="#0369a1"/>
            </linearGradient>
            <linearGradient id="gradPstOrange" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#fb923c"/>
                <stop offset="100%" stop-color="#ea580c"/>
            </linearGradient>
        </defs>
        <!-- Service Portal Gateway & Data Columns -->
        <path d="M85 64V34C85 24 95 18 110 18C125 18 135 24 135 34V64" stroke="url(#gradPstBlue)" stroke-width="3" stroke-linecap="round"/>
        <rect x="94" y="38" width="8" height="26" rx="2" fill="url(#gradPstBlue)"/>
        <rect x="106" y="30" width="8" height="34" rx="2" fill="url(#gradPstOrange)"/>
        <rect x="118" y="44" width="8" height="20" rx="2" fill="url(#gradPstBlue)"/>
        <!-- Star Crest -->
        <circle cx="110" cy="18" r="6" fill="#f59e0b"/>
        <!-- Base Pillar -->
        <rect x="80" y="64" width="60" height="5" rx="2" fill="#0369a1"/>
        <text x="110" y="94" font-family="'Plus Jakarta Sans', sans-serif" font-weight="800" font-size="18" fill="#0369a1" text-anchor="middle" letter-spacing="3">PST ONLINE</text>
        <text x="110" y="108" font-family="'Plus Jakarta Sans', sans-serif" font-weight="600" font-size="8" fill="#64748b" text-anchor="middle" letter-spacing="1.5">PELAYANAN STATISTIK</text>
    </svg>

@elseif($app->slug === 'perpustakaan-online')
    <!-- Perpustakaan Online BPS Logo -->
    <svg class="w-full h-full max-h-32" viewBox="0 0 220 120" fill="none" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="gradPerpus" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#0d9488"/>
                <stop offset="100%" stop-color="#0f766e"/>
            </linearGradient>
        </defs>
        <!-- Open Digital Book with Charts -->
        <path d="M110 26C118 20 134 20 146 24V60C134 56 118 56 110 62C102 56 86 56 74 60V24C86 20 102 20 110 26Z" fill="#f0fdfa" stroke="url(#gradPerpus)" stroke-width="2.5"/>
        <line x1="110" y1="26" x2="110" y2="62" stroke="#0f766e" stroke-width="2.5"/>
        <!-- Chart Bars on Pages -->
        <rect x="82" y="42" width="4" height="10" rx="1" fill="#14b8a6"/>
        <rect x="88" y="34" width="4" height="18" rx="1" fill="#0d9488"/>
        <rect x="94" y="38" width="4" height="14" rx="1" fill="#14b8a6"/>
        <!-- Text lines on right page -->
        <line x1="118" y1="36" x2="138" y2="36" stroke="#0d9488" stroke-width="2" stroke-linecap="round"/>
        <line x1="118" y1="42" x2="134" y2="42" stroke="#14b8a6" stroke-width="2" stroke-linecap="round"/>
        <line x1="118" y1="48" x2="136" y2="48" stroke="#14b8a6" stroke-width="2" stroke-linecap="round"/>
        <text x="110" y="94" font-family="'Plus Jakarta Sans', sans-serif" font-weight="800" font-size="15" fill="#0f766e" text-anchor="middle" letter-spacing="1.5">PERPUSTAKAAN</text>
        <text x="110" y="108" font-family="'Plus Jakarta Sans', sans-serif" font-weight="600" font-size="8" fill="#64748b" text-anchor="middle" letter-spacing="1.5">DIGITAL BPS</text>
    </svg>

@elseif($app->slug === 'silastik')
    <!-- Silastik Logo: Sistem Informasi Layanan Statistik (Konsultasi Online) -->
    <svg class="w-full h-full max-h-32" viewBox="0 0 220 120" fill="none" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="gradSilastik" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#3b82f6"/>
                <stop offset="100%" stop-color="#1d4ed8"/>
            </linearGradient>
        </defs>
        <!-- Chat Dialogue Bubbles with Statistical Curve -->
        <path d="M78 22H126C131 22 135 26 135 31V47C135 52 131 56 126 56H94L82 64V56H78C73 56 69 52 69 47V31C69 26 73 22 78 22Z" fill="url(#gradSilastik)"/>
        <!-- Bell Curve / Normal Distribution inside Chat -->
        <path d="M78 48C88 48 94 30 102 30C110 30 116 48 126 48" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round"/>
        <!-- Assistant Dialogue Badge -->
        <circle cx="138" cy="22" r="8" fill="#f59e0b"/>
        <path d="M136 22L137.5 24L141 20" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round"/>
        <text x="110" y="94" font-family="'Plus Jakarta Sans', sans-serif" font-weight="800" font-size="17" fill="#1d4ed8" text-anchor="middle" letter-spacing="2">SILASTIK</text>
        <text x="110" y="108" font-family="'Plus Jakarta Sans', sans-serif" font-weight="600" font-size="8" fill="#64748b" text-anchor="middle" letter-spacing="1.5">KONSULTASI STATISTIK</text>
    </svg>

@elseif($app->slug === 'romantik')
    <!-- Romantik Logo: Rekomendasi Kegiatan Statistik -->
    <svg class="w-full h-full max-h-32" viewBox="0 0 220 120" fill="none" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="gradRomantik" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#9333ea"/>
                <stop offset="100%" stop-color="#6b21a8"/>
            </linearGradient>
        </defs>
        <!-- Certificate / Official Decree Sheet -->
        <rect x="85" y="16" width="50" height="52" rx="4" fill="#faf5ff" stroke="url(#gradRomantik)" stroke-width="2.5"/>
        <line x1="93" y1="26" x2="127" y2="26" stroke="#9333ea" stroke-width="2"/>
        <line x1="93" y1="32" x2="121" y2="32" stroke="#c084fc" stroke-width="2"/>
        <line x1="93" y1="38" x2="115" y2="38" stroke="#c084fc" stroke-width="2"/>
        <!-- Official Wax Stamp / Ribbon of Approval -->
        <circle cx="122" cy="52" r="11" fill="url(#gradRomantik)"/>
        <circle cx="122" cy="52" r="8" stroke="#f3e8ff" stroke-width="1.5" stroke-dasharray="2 2"/>
        <path d="M118 52L121 55L126 49" stroke="#ffffff" stroke-width="2" stroke-linecap="round"/>
        <text x="110" y="94" font-family="'Plus Jakarta Sans', sans-serif" font-weight="800" font-size="17" fill="#6b21a8" text-anchor="middle" letter-spacing="2">ROMANTIK</text>
        <text x="110" y="108" font-family="'Plus Jakarta Sans', sans-serif" font-weight="600" font-size="8" fill="#64748b" text-anchor="middle" letter-spacing="1.5">REKOMENDASI STATISTIK</text>
    </svg>

@elseif($app->slug === 'sobat')
    <!-- SOBAT BPS Logo: Sistem Manajemen Mitra Statistik -->
    <svg class="w-full h-full max-h-32" viewBox="0 0 220 120" fill="none" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="gradSobat" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#f97316"/>
                <stop offset="100%" stop-color="#c2410c"/>
            </linearGradient>
        </defs>
        <!-- Partnership Community & Handshake Network -->
        <circle cx="92" cy="30" r="7" fill="#f97316"/>
        <path d="M82 48C82 42 86 40 92 40C98 40 102 42 102 48" fill="#f97316"/>
        <circle cx="128" cy="30" r="7" fill="#0284c7"/>
        <path d="M118 48C118 42 122 40 128 40C134 40 138 42 138 48" fill="#0284c7"/>
        <circle cx="110" cy="24" r="8.5" fill="url(#gradSobat)"/>
        <path d="M98 46C98 38 103 36 110 36C117 36 122 38 122 46" fill="url(#gradSobat)"/>
        <!-- Connection Arc Bridge -->
        <path d="M86 54C94 59 126 59 134 54" stroke="#f97316" stroke-width="2.5" stroke-linecap="round"/>
        <text x="110" y="94" font-family="'Plus Jakarta Sans', sans-serif" font-weight="800" font-size="17" fill="#c2410c" text-anchor="middle" letter-spacing="2">SOBAT BPS</text>
        <text x="110" y="108" font-family="'Plus Jakarta Sans', sans-serif" font-weight="600" font-size="8" fill="#64748b" text-anchor="middle" letter-spacing="1.5">MITRA STATISTIK</text>
    </svg>

@elseif($app->slug === 'simple')
    <!-- SIMPLE Logo: Sistem Informasi Manajemen Pendataan Lapangan Secara Elektronik -->
    <svg class="w-full h-full max-h-32" viewBox="0 0 220 120" fill="none" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="gradSimpel" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#0284c7"/>
                <stop offset="100%" stop-color="#0369a1"/>
            </linearGradient>
            <linearGradient id="gradSimpelCyan" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#38bdf8"/>
                <stop offset="100%" stop-color="#0284c7"/>
            </linearGradient>
        </defs>
        <path d="M95 40C95 32 101 26 110 26C119 26 125 32 125 40C125 48 119 54 110 54C101 54 95 48 95 40Z" stroke="url(#gradSimpel)" stroke-width="4"/>
        <circle cx="85" cy="40" r="15" stroke="url(#gradSimpelCyan)" stroke-width="3.5" fill="#f0f9ff"/>
        <circle cx="135" cy="40" r="15" stroke="url(#gradSimpel)" stroke-width="3.5" fill="#f0f9ff"/>
        <circle cx="110" cy="40" r="5" fill="#f97316"/>
        <text x="110" y="94" font-family="'Plus Jakarta Sans', sans-serif" font-weight="800" font-size="18" fill="#0369a1" text-anchor="middle" letter-spacing="3">SIMPLE</text>
        <text x="110" y="108" font-family="'Plus Jakarta Sans', sans-serif" font-weight="600" font-size="7" fill="#64748b" text-anchor="middle" letter-spacing="1">PENDATAAN LAPANGAN ELEKTRONIK</text>
    </svg>

@elseif($app->slug === 'lke-susenas')
    <!-- LKE SUSENAS Logo: Dashboard Monitoring Susenas -->
    <svg class="w-full h-full max-h-32" viewBox="0 0 220 120" fill="none" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="gradSusenas" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#f43f5e"/>
                <stop offset="100%" stop-color="#be123c"/>
            </linearGradient>
        </defs>
        <rect x="88" y="16" width="44" height="52" rx="6" fill="#fff1f2" stroke="url(#gradSusenas)" stroke-width="2.5"/>
        <rect x="99" y="12" width="22" height="8" rx="3" fill="#be123c"/>
        <rect x="96" y="28" width="6" height="6" rx="1.5" fill="#f43f5e"/>
        <line x1="106" y1="31" x2="124" y2="31" stroke="#fda4af" stroke-width="2.5" stroke-linecap="round"/>
        <rect x="96" y="38" width="6" height="6" rx="1.5" fill="#f43f5e"/>
        <line x1="106" y1="41" x2="124" y2="41" stroke="#fda4af" stroke-width="2.5" stroke-linecap="round"/>
        <rect x="96" y="48" width="6" height="6" rx="1.5" fill="#10b981"/>
        <line x1="106" y1="51" x2="120" y2="51" stroke="#a7f3d0" stroke-width="2.5" stroke-linecap="round"/>
        <circle cx="128" cy="58" r="8" fill="#be123c"/>
        <path d="M125 58L127 60L131 56" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
        <text x="110" y="94" font-family="'Plus Jakarta Sans', sans-serif" font-weight="800" font-size="16" fill="#9f1239" text-anchor="middle" letter-spacing="1.5">LKE SUSENAS</text>
        <text x="110" y="108" font-family="'Plus Jakarta Sans', sans-serif" font-weight="600" font-size="8" fill="#64748b" text-anchor="middle" letter-spacing="1.5">MONITORING SURVEI</text>
    </svg>

@elseif($app->slug === 'sekar')
    <!-- SEKAR Logo: Sensus Ekonomi Kolaka Utara Akurat dan Reliabel -->
    <svg class="w-full h-full max-h-32" viewBox="0 0 220 120" fill="none" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="gradSekar" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#22c55e"/>
                <stop offset="100%" stop-color="#15803d"/>
            </linearGradient>
        </defs>
        <rect x="82" y="32" width="16" height="36" rx="2" fill="#86efac"/>
        <rect x="101" y="20" width="18" height="48" rx="2" fill="url(#gradSekar)"/>
        <rect x="122" y="38" width="16" height="30" rx="2" fill="#4ade80"/>
        <rect x="105" y="25" width="3" height="4" fill="#ffffff" opacity="0.8"/>
        <rect x="112" y="25" width="3" height="4" fill="#ffffff" opacity="0.8"/>
        <rect x="105" y="33" width="3" height="4" fill="#ffffff" opacity="0.8"/>
        <rect x="112" y="33" width="3" height="4" fill="#ffffff" opacity="0.8"/>
        <rect x="105" y="41" width="3" height="4" fill="#ffffff" opacity="0.8"/>
        <rect x="112" y="41" width="3" height="4" fill="#ffffff" opacity="0.8"/>
        <path d="M78 50C92 36 128 20 144 18" stroke="#f59e0b" stroke-width="3" stroke-linecap="round"/>
        <polygon points="145,14 148,22 140,20" fill="#f59e0b"/>
        <text x="110" y="94" font-family="'Plus Jakarta Sans', sans-serif" font-weight="800" font-size="17" fill="#15803d" text-anchor="middle" letter-spacing="2">SEKAR</text>
        <text x="110" y="108" font-family="'Plus Jakarta Sans', sans-serif" font-weight="600" font-size="8" fill="#64748b" text-anchor="middle" letter-spacing="1.5">SENSUS EKONOMI 2026</text>
    </svg>

@elseif($app->slug === 'si-peta-spj')
    <!-- Si Peta - SPJ Logo: Alur Keuangan & Pertanggungjawaban -->
    <svg class="w-full h-full max-h-32" viewBox="0 0 220 120" fill="none" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="gradSpj" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#d97706"/>
                <stop offset="100%" stop-color="#b45309"/>
            </linearGradient>
        </defs>
        <rect x="85" y="22" width="50" height="42" rx="6" fill="#fef3c7" stroke="url(#gradSpj)" stroke-width="2.5"/>
        <line x1="85" y1="34" x2="135" y2="34" stroke="#d97706" stroke-width="2"/>
        <circle cx="95" cy="48" r="4" fill="#d97706"/>
        <line x1="104" y1="48" x2="126" y2="48" stroke="#f59e0b" stroke-width="2" stroke-linecap="round"/>
        <circle cx="132" cy="22" r="12" fill="#ffffff" stroke="#b45309" stroke-width="2"/>
        <polygon points="132,14 135,22 132,20 129,22" fill="#ef4444"/>
        <polygon points="132,30 135,22 132,24 129,22" fill="#64748b"/>
        <text x="110" y="94" font-family="'Plus Jakarta Sans', sans-serif" font-weight="800" font-size="16" fill="#92400e" text-anchor="middle" letter-spacing="1.5">SI PETA - SPJ</text>
        <text x="110" y="108" font-family="'Plus Jakarta Sans', sans-serif" font-weight="600" font-size="8" fill="#64748b" text-anchor="middle" letter-spacing="1.5">KEUANGAN & IKPA</text>
    </svg>

@elseif($app->slug === 'quality-gates')
    <!-- Quality Gates Logo: Penjaminan Kualitas BPS -->
    <svg class="w-full h-full max-h-32" viewBox="0 0 220 120" fill="none" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="gradQg" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#2563eb"/>
                <stop offset="100%" stop-color="#1d4ed8"/>
            </linearGradient>
        </defs>
        <polygon points="110,12 138,26 138,54 110,68 82,54 82,26" fill="url(#gradQg)" stroke="#93c5fd" stroke-width="2"/>
        <circle cx="110" cy="12" r="3" fill="#60a5fa"/>
        <circle cx="138" cy="26" r="3" fill="#60a5fa"/>
        <circle cx="138" cy="54" r="3" fill="#60a5fa"/>
        <circle cx="110" cy="68" r="3" fill="#60a5fa"/>
        <circle cx="82" cy="54" r="3" fill="#60a5fa"/>
        <circle cx="82" cy="26" r="3" fill="#60a5fa"/>
        <path d="M98 38L106 46L122 30" stroke="#ffffff" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
        <text x="110" y="94" font-family="'Plus Jakarta Sans', sans-serif" font-weight="800" font-size="15" fill="#1e40af" text-anchor="middle" letter-spacing="1.5">QUALITY GATES</text>
        <text x="110" y="108" font-family="'Plus Jakarta Sans', sans-serif" font-weight="600" font-size="8" fill="#64748b" text-anchor="middle" letter-spacing="1.5">PENJAMINAN MUTU</text>
    </svg>

@elseif($app->slug === 'desa-madani')
    <!-- Desa Madani Logo: Statistik Sektoral Desa Cantik -->
    <svg class="w-full h-full max-h-32" viewBox="0 0 220 120" fill="none" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="gradDesa" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#10b981"/>
                <stop offset="100%" stop-color="#047857"/>
            </linearGradient>
        </defs>
        <circle cx="110" cy="30" r="14" fill="#fbbf24"/>
        <path d="M75 58C90 46 105 48 120 54C135 60 145 52 145 58H75Z" fill="#86efac"/>
        <path d="M72 62C92 48 116 52 148 62H72Z" fill="url(#gradDesa)"/>
        <polygon points="110,34 97,44 123,44" fill="#ffffff" stroke="#047857" stroke-width="1.5"/>
        <rect x="103" y="44" width="14" height="12" fill="#ffffff"/>
        <rect x="80" y="48" width="4" height="10" rx="1" fill="#047857"/>
        <rect x="87" y="42" width="4" height="16" rx="1" fill="#047857"/>
        <rect x="130" y="44" width="4" height="14" rx="1" fill="#047857"/>
        <rect x="137" y="38" width="4" height="20" rx="1" fill="#047857"/>
        <text x="110" y="94" font-family="'Plus Jakarta Sans', sans-serif" font-weight="800" font-size="16" fill="#065f46" text-anchor="middle" letter-spacing="1.5">DESA MADANI</text>
        <text x="110" y="108" font-family="'Plus Jakarta Sans', sans-serif" font-weight="600" font-size="8" fill="#64748b" text-anchor="middle" letter-spacing="1.5">DESA CANTIK DATA</text>
    </svg>

@else
    <!-- Default Dynamic Logo -->
    <svg class="w-full h-full max-h-32" viewBox="0 0 220 120" fill="none" xmlns="http://www.w3.org/2000/svg">
        <circle cx="110" cy="40" r="28" fill="{{ $app->badge_color }}15" stroke="{{ $app->badge_color }}" stroke-width="3"/>
        <path d="M100 40H120M110 30V50" stroke="{{ $app->badge_color }}" stroke-width="3" stroke-linecap="round"/>
        <text x="110" y="94" font-family="'Plus Jakarta Sans', sans-serif" font-weight="800" font-size="16" fill="{{ $app->badge_color }}" text-anchor="middle" letter-spacing="1.5">{{ strtoupper($app->name) }}</text>
        <text x="110" y="108" font-family="'Plus Jakarta Sans', sans-serif" font-weight="600" font-size="8" fill="#64748b" text-anchor="middle" letter-spacing="1.5">INOVASI BPS</text>
    </svg>
@endif
</div>
