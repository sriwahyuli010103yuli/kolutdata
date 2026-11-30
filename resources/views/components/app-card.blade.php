@props(['app'])

<div class="app-card bg-white rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-xl hover:border-slate-300 transition-all duration-300 flex flex-col justify-between overflow-hidden group"
     data-type="{{ $app->type }}"
     data-subgroup="{{ $app->sub_group ?? 'none' }}"
     data-name="{{ strtolower($app->name) }}"
     data-fullname="{{ strtolower($app->full_name ?? '') }}"
     data-pj="{{ strtolower($app->pj ?? '') }}">
    
    <!-- Bagian Atas: Logo Aplikasi / Brand Emblem -->
    <div class="p-5 pb-3 flex flex-col items-center text-center">
        <!-- App Logo Graphic Container -->
        <div class="w-full bg-slate-50/60 rounded-xl mb-3 border border-slate-100 transition-all duration-300 group-hover:bg-slate-50 group-hover:border-slate-200 relative overflow-hidden flex items-center justify-center">
            <x-app-logo :app="$app" />

            <!-- Badge Template / Hosting jika status belum aktif permanen -->
            @if($app->status === 'template_development')
                <div class="absolute top-2 right-2 bg-amber-500 text-white text-[9px] font-extrabold px-2 py-0.5 rounded-full shadow-xs">
                    TEMPLATE HOSTING
                </div>
            @endif
        </div>

        <!-- Badge Pill Nama Aplikasi -->
        <div class="inline-block px-3.5 py-1 rounded-full text-white font-bold text-xs shadow-xs mb-2.5 tracking-wide"
             style="background-color: {{ $app->badge_color }};">
            {{ $app->name }}
        </div>

        <!-- Deskripsi Ringkas / Subtitle -->
        <p class="text-[12px] text-slate-600 line-clamp-3 leading-relaxed mb-2 font-normal">
            {{ $app->full_name ?? ($app->category->name ?? 'Layanan BPS') }}
        </p>

        <!-- Penanggung Jawab -->
        @if($app->pj)
            <div class="text-[11px] font-semibold text-slate-500 mb-2">
                PJ: <span class="text-slate-700">{{ $app->pj }}</span>
            </div>
        @endif
    </div>

    <!-- Bagian Bawah: Panduan & Tombol Buka -->
    <div class="px-5 pb-5 pt-0 mt-auto border-t border-slate-100 flex flex-col gap-2.5">
        
        <!-- Link Panduan Hijau Persis Seperti di Gambar -->
        <div class="flex items-center justify-center pt-3">
            <button type="button" 
                    onclick="openDetailModal({{ json_encode($app) }})"
                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-blue-600 hover:text-blue-800 hover:underline transition">
                <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                <span>Panduan & Info Inovasi</span>
            </button>
        </div>

        <!-- Tombol Aksi Buka / Akses Layanan -->
        @if($app->status === 'template_development')
            <button type="button" 
                    onclick="openHostingNotice('{{ $app->name }}', '{{ $app->pj ?? 'Tim IPDS' }}')"
                    class="w-full py-2 px-3 rounded-xl text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 transition-colors flex items-center justify-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Template (Hosting Siap)</span>
            </button>
        @elseif(!empty($app->link) && $app->link !== '#')
            <a href="{{ route('portal.track', $app) }}" 
               target="_blank" 
               rel="noopener noreferrer"
               class="w-full py-2 px-3 rounded-xl text-xs font-bold text-white transition-all shadow-xs hover:shadow-md flex items-center justify-center gap-1.5 group-hover:brightness-105"
               style="background-color: {{ $app->badge_color }};">
                <span>Akses Aplikasi</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
            </a>
        @else
            <button type="button" 
                    onclick="openDetailModal({{ json_encode($app) }})"
                    class="w-full py-2 px-3 rounded-xl text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 transition-colors flex items-center justify-center gap-1.5">
                <span>Lihat Detail Alur</span>
            </button>
        @endif
    </div>
</div>
