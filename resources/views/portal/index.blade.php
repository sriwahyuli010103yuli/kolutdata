@extends('layouts.portal')

@section('title', 'Rumah Inovasi - BPS Kabupaten Kolaka Utara')

@section('content')
<div class="w-full px-4 sm:px-6 lg:px-8 py-6">

    <!-- Filter Buttons (Model Sesuai Tangkap Layar Pengguna) & Search Bar -->
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mb-6">
        <!-- Center Tabs (Semua Layanan, Layanan Internal, Layanan Eksternal) -->
        <div class="inline-flex p-1 bg-slate-200/70 rounded-xl shadow-inner border border-slate-200 w-full sm:w-auto justify-center">
            <a href="{{ route('portal.index') }}" 
               data-type="all"
               onclick="filterCategory('all', this, event)"
               class="tab-btn px-5 py-2 rounded-lg text-xs sm:text-sm font-bold transition-all duration-200 cursor-pointer {{ $activeType === 'all' ? 'bg-orange-500 text-white shadow-md' : 'text-slate-700 hover:text-slate-900 hover:bg-white/60' }}">
                Semua Layanan ({{ $stats['total'] }})
            </a>
            <a href="{{ route('portal.index', ['type' => 'internal']) }}" 
               data-type="internal"
               onclick="filterCategory('internal', this, event)"
               class="tab-btn px-5 py-2 rounded-lg text-xs sm:text-sm font-bold transition-all duration-200 cursor-pointer {{ $activeType === 'internal' ? 'bg-orange-500 text-white shadow-md' : 'text-slate-700 hover:text-slate-900 hover:bg-white/60' }}">
                Layanan Internal ({{ $stats['internal'] }})
            </a>
            <a href="{{ route('portal.index', ['type' => 'external']) }}" 
               data-type="external"
               onclick="filterCategory('external', this, event)"
               class="tab-btn px-5 py-2 rounded-lg text-xs sm:text-sm font-bold transition-all duration-200 cursor-pointer {{ $activeType === 'external' ? 'bg-orange-500 text-white shadow-md' : 'text-slate-700 hover:text-slate-900 hover:bg-white/60' }}">
                Layanan Eksternal ({{ $stats['external'] }})
            </a>
        </div>

        <!-- Live Instant Search Bar -->
        <div class="relative w-full sm:w-80">
            <input type="text" 
                   id="searchInput" 
                   onkeyup="searchApps()"
                   placeholder="Cari inovasi / layanan BPS..." 
                   class="w-full pl-9 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-xs">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            <button type="button" id="clearSearch" onclick="clearSearchInput()" class="hidden absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600">
                ✕
            </button>
        </div>
    </div>

    <!-- Quick Stats Pill (Informasi Ringkas Ekosistem) -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-8 w-full">
        <div class="bg-white p-3.5 rounded-xl border border-slate-200/80 shadow-xs flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-lg">
                {{ $stats['total'] }}
            </div>
            <div>
                <div class="text-xs text-slate-500 font-medium">Total Inovasi</div>
                <div class="text-sm font-bold text-slate-800">18 Aplikasi</div>
            </div>
        </div>
        <div class="bg-white p-3.5 rounded-xl border border-slate-200/80 shadow-xs flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-lg">
                {{ $stats['internal'] }}
            </div>
            <div>
                <div class="text-xs text-slate-500 font-medium">Layanan Internal</div>
                <div class="text-sm font-bold text-slate-800">8 Sistem Pegawai</div>
            </div>
        </div>
        <div class="bg-white p-3.5 rounded-xl border border-slate-200/80 shadow-xs flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-lg">
                {{ $stats['external'] }}
            </div>
            <div>
                <div class="text-xs text-slate-500 font-medium">Layanan Eksternal</div>
                <div class="text-sm font-bold text-slate-800">3 Menu Terpadu</div>
            </div>
        </div>
        <div class="bg-white p-3.5 rounded-xl border border-slate-200/80 shadow-xs flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center font-bold text-lg">
                {{ $stats['development'] }}
            </div>
            <div>
                <div class="text-xs text-slate-500 font-medium">Template / Hosting</div>
                <div class="text-sm font-bold text-slate-800">2 Siap Rilis</div>
            </div>
        </div>
    </div>

    <!-- Sub-menu Quick Jump untuk Layanan Eksternal (Sesuai Sketsa 3 Menu) -->
    <div id="externalSubmenuNav" class="mb-6 p-3 bg-white rounded-xl border border-slate-200/80 shadow-xs flex flex-wrap items-center justify-between gap-3 {{ $activeType === 'external' ? '' : 'hidden' }}">
        <div class="flex items-center gap-2">
            <span class="text-xs font-bold text-slate-800 uppercase tracking-wide flex items-center gap-1.5">
                <span class="w-2.5 h-2.5 rounded-full bg-orange-500"></span>
                Struktur 3 Menu Layanan Eksternal:
            </span>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="#section-pst" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-blue-50 text-blue-700 hover:bg-blue-100 transition border border-blue-200 flex items-center gap-1.5">
                <span>🏛️ Pelayanan Statistik Terpadu (PST)</span>
                <span class="px-1.5 py-0.2 bg-blue-200 text-blue-800 rounded-full text-[10px] font-bold">{{ $stats['pst'] }}</span>
            </a>
            <a href="#section-sektoral" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 transition border border-emerald-200 flex items-center gap-1.5">
                <span>📊 Pembinaan Statistik Sektoral</span>
                <span class="px-1.5 py-0.2 bg-emerald-200 text-emerald-800 rounded-full text-[10px] font-bold">{{ $stats['sektoral'] }}</span>
            </a>
            <a href="#section-mitra" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-amber-50 text-amber-700 hover:bg-amber-100 transition border border-amber-200 flex items-center gap-1.5">
                <span>🤝 Layanan Mitra Statistik</span>
                <span class="px-1.5 py-0.2 bg-amber-200 text-amber-800 rounded-full text-[10px] font-bold">{{ $stats['mitra'] }}</span>
            </a>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- TAMPILAN 1: GRID STANDAR (SEMUA LAYANAN & LAYANAN INTERNAL)    -->
    <!-- Model Awal Rapi, Bersih & Seragam Sesuai Tangkap Layar Awal    -->
    <!-- ============================================================== -->
    <div id="standardGridView" class="{{ $activeType === 'external' ? 'hidden' : '' }}">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 w-full">
            @foreach($allApplications as $app)
                <x-app-card :app="$app" />
            @endforeach
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- TAMPILAN 2: LAYOUT BERJENJANG KHUSUS LAYANAN EKSTERNAL         -->
    <!-- Model Diagram Sesuai Sketsa Gambar Tangan Pengguna             -->
    <!-- ============================================================== -->
    <div id="externalFlowView" class="space-y-10 {{ $activeType === 'external' ? '' : 'hidden' }}">

        <!-- ========================================================== -->
        <!-- MENU 1: PELAYANAN STATISTIK TERPADU (PST) -->
        <!-- ========================================================== -->
        <section id="section-pst" class="portal-section" data-section-type="external" data-subgroup="pst">
            <!-- Section Header Sesuai Sketsa Gambar -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-3 mb-6 border-b-2 border-blue-500/30 gap-2">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-blue-600 text-white flex items-center justify-center font-bold text-lg shadow-sm">
                        🏛️
                    </div>
                    <div>
                        <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">
                            Pelayanan Statistik Terpadu (PST)
                        </h2>
                        <p class="text-xs text-slate-500">Layanan konsultasi online, perpustakaan digital, rekomendasi statistik, & pengaduan masyarakat.</p>
                    </div>
                </div>
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-50 border border-blue-200 text-blue-700 text-xs font-bold self-start sm:self-auto">
                    <span>{{ $stats['pst'] }} Layanan Terpadu</span>
                </div>
            </div>

            <!-- Bagian Atas: HANYA 2 APLIKASI (SIUL & LAKU) Sesuai Sketsa Gambar Tangan -->
            <div class="mb-8">
                <div class="text-center mb-4">
                    <span class="inline-block px-3 py-1 rounded-full bg-blue-100 text-blue-800 text-[11px] font-extrabold uppercase tracking-wider">
                        ★ Layanan Utama PST Kolaka Utara (SIUL & LAKU) ★
                    </span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 max-w-2xl mx-auto gap-6">
                    @foreach($pstTopApps as $app)
                        <x-app-card :app="$app" />
                    @endforeach
                </div>
            </div>

            <!-- Bagian Bawah: 4 APLIKASI (PST Online, Perpustakaan Online BPS, Silastik, Romantik) -->
            <div>
                <div class="text-center mb-4">
                    <span class="inline-block px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-[11px] font-bold uppercase tracking-wider border border-slate-200">
                        Portal Layanan Statistik Terpadu Nasional & Rekomendasi
                    </span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach($pstBottomApps as $app)
                        <x-app-card :app="$app" />
                    @endforeach
                </div>
            </div>

            <!-- Down Arrow Connector Persis Seperti Sketsa Gambar -->
            <div class="flow-indicator flex flex-col items-center justify-center pt-8 pb-2 text-slate-400 select-none">
                <div class="flex items-center gap-3">
                    <div class="w-16 h-px bg-slate-300"></div>
                    <div class="flex items-center gap-1 px-3 py-1 rounded-full bg-slate-100 border border-slate-200 text-[11px] font-bold text-slate-600">
                        <span>↕</span>
                        <span>Alur Layanan Daerah</span>
                        <span>↕</span>
                    </div>
                    <div class="w-16 h-px bg-slate-300"></div>
                </div>
            </div>
        </section>

        <!-- ========================================================== -->
        <!-- MENU 2: PEMBINAAN STATISTIK SEKTORAL -->
        <!-- ========================================================== -->
        <section id="section-sektoral" class="portal-section" data-section-type="external" data-subgroup="sektoral">
            <!-- Section Header Sesuai Sketsa Gambar -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-3 mb-6 border-b-2 border-emerald-500/30 gap-2">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-emerald-600 text-white flex items-center justify-center font-bold text-lg shadow-sm">
                        📊
                    </div>
                    <div>
                        <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">
                            Pembinaan Statistik Sektoral
                        </h2>
                        <p class="text-xs text-slate-500">Integrasi data sektoral Satu Data Kolaka Utara & pembinaan statistik desa mandiri (Desa Cantik).</p>
                    </div>
                </div>
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold self-start sm:self-auto">
                    <span>{{ $stats['sektoral'] }} Layanan Sektoral</span>
                </div>
            </div>

            <!-- Cards Grid: SAMATURU, Desa Madani Sesuai Sketsa -->
            <div class="grid grid-cols-1 sm:grid-cols-2 max-w-2xl mx-auto gap-6 w-full">
                @foreach($sektoralApps as $app)
                    <x-app-card :app="$app" />
                @endforeach
            </div>

            <!-- Down Arrow Connector Persis Seperti Sketsa Gambar -->
            <div class="flow-indicator flex flex-col items-center justify-center pt-8 pb-2 text-slate-400 select-none">
                <div class="flex items-center gap-3">
                    <div class="w-16 h-px bg-slate-300"></div>
                    <div class="flex items-center gap-1 px-3 py-1 rounded-full bg-slate-100 border border-slate-200 text-[11px] font-bold text-slate-600">
                        <span>↕</span>
                        <span>Alur Kemitraan Statistik</span>
                        <span>↕</span>
                    </div>
                    <div class="w-16 h-px bg-slate-300"></div>
                </div>
            </div>
        </section>

        <!-- ========================================================== -->
        <!-- MENU 3: LAYANAN MITRA STATISTIK -->
        <!-- ========================================================== -->
        <section id="section-mitra" class="portal-section" data-section-type="external" data-subgroup="mitra">
            <!-- Section Header Sesuai Sketsa Gambar -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-3 mb-6 border-b-2 border-amber-500/30 gap-2">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-amber-600 text-white flex items-center justify-center font-bold text-lg shadow-sm">
                        🤝
                    </div>
                    <div>
                        <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">
                            Layanan Mitra Statistik
                        </h2>
                        <p class="text-xs text-slate-500">Pendaftaran, seleksi, manajemen tugas, & evaluasi mitra statistik lapangan BPS.</p>
                    </div>
                </div>
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-xs font-bold self-start sm:self-auto">
                    <span>{{ $stats['mitra'] }} Layanan Mitra</span>
                </div>
            </div>

            <!-- Cards Grid: SIMPLE, SOBAT BPS Sesuai Sketsa -->
            <div class="grid grid-cols-1 sm:grid-cols-2 max-w-2xl mx-auto gap-6 w-full">
                @foreach($mitraApps as $app)
                    <x-app-card :app="$app" />
                @endforeach
            </div>
        </section>

    </div>

    <!-- Empty State saat pencarian tidak menemukan hasil -->
    <div id="noResults" class="hidden text-center py-16 bg-white rounded-2xl border border-dashed border-slate-300 mt-6">
        <svg class="w-12 h-12 text-slate-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <p class="text-slate-700 font-semibold text-base">Inovasi atau aplikasi tidak ditemukan</p>
        <p class="text-slate-400 text-xs mt-1">Coba gunakan kata kunci lain seperti "PST", "Silastik", "Romantik", "Sobat", atau "Desa".</p>
    </div>
</div>

<!-- Modal Panduan & Detail Inovasi -->
<div id="detailModal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-2xl w-full max-h-[90vh] overflow-hidden flex flex-col shadow-2xl animate-fade-in">
        <!-- Modal Header -->
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50">
            <div class="flex items-center gap-3">
                <img id="modalLogoImg" class="h-10 w-auto object-contain rounded-md hidden" alt="Logo">
                <div id="modalBadge" class="px-3 py-1 rounded-full text-white font-bold text-xs"></div>
                <div>
                    <h3 id="modalTitle" class="text-lg font-bold text-slate-900 leading-tight"></h3>
                    <p id="modalPj" class="text-xs text-slate-500 font-medium"></p>
                </div>
            </div>
            <button type="button" onclick="closeDetailModal()" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-200">
                ✕
            </button>
        </div>

        <!-- Modal Body -->
        <div class="p-6 overflow-y-auto space-y-5 text-sm text-slate-700 leading-relaxed">
            <!-- Full Name / Singkatan -->
            <div id="modalFullNameBox" class="bg-blue-50 border border-blue-100 p-3.5 rounded-xl">
                <span class="block text-xs font-semibold text-blue-900 uppercase tracking-wide">Nama / Kepanjangan</span>
                <p id="modalFullName" class="text-sm font-medium text-blue-950 mt-0.5"></p>
            </div>

            <!-- Latar Belakang Inovasi -->
            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-900 mb-2 flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                    Latar Belakang Inovasi (Isu / Masalah Core Business BPS)
                </h4>
                <div id="modalLatarBelakang" class="bg-slate-50 p-4 rounded-xl border border-slate-200 text-xs text-slate-700 whitespace-pre-line leading-relaxed"></div>
            </div>

            <!-- Proses Bisnis / Alur Kerja -->
            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-900 mb-2 flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                    Proses Bisnis & Alur Kerja
                </h4>
                <div id="modalProsesBisnis" class="bg-slate-50 p-4 rounded-xl border border-slate-200 text-xs text-slate-700 whitespace-pre-line leading-relaxed"></div>
            </div>

            <!-- Link Panduan Khusus jika ada -->
            <div id="modalGuideBox" class="hidden">
                <a id="modalGuideBtn" href="#" target="_blank" class="inline-flex items-center gap-2 text-xs font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 px-4 py-2 rounded-xl transition">
                    📖 Buka Dokumen Buku Panduan Lengkap
                </a>
            </div>
        </div>

        <!-- Modal Footer -->
        <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-200 flex items-center justify-between">
            <span id="modalStatusText" class="text-xs font-semibold text-slate-500"></span>
            <div class="flex items-center gap-2">
                <button type="button" onclick="closeDetailModal()" class="px-4 py-2 text-xs font-semibold text-slate-700 bg-white border border-slate-200 rounded-xl hover:bg-slate-100">
                    Tutup
                </button>
                <a id="modalDirectLink" href="#" target="_blank" class="px-4 py-2 text-xs font-bold text-white rounded-xl shadow-xs transition">
                    Buka Aplikasi Sekarang
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Modal Penjelasan Hosting (Khusus SAMATURU & SIMPLE) -->
<div id="hostingNoticeModal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 text-center shadow-2xl animate-fade-in">
        <div class="w-14 h-14 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
            </svg>
        </div>
        <h3 class="text-lg font-bold text-slate-900 mb-1">
            Template Aplikasi <span id="hostingAppName" class="text-blue-600"></span>
        </h3>
        <p class="text-xs text-slate-600 mb-4 leading-relaxed">
            Template inovasi ini telah siap di dalam <strong>Rumah Inovasi BPS Kabupaten Kolaka Utara</strong>. Sesuai status saat ini, aplikasi sedang dalam tahap penyelesaian penyiapan server hosting.
        </p>
        <div class="bg-slate-50 border border-slate-200 p-3 rounded-xl text-left text-xs text-slate-600 mb-5">
            <span class="block font-semibold text-slate-800 mb-1">Status Kesiapan:</span>
            <div class="flex items-center gap-1.5 text-amber-700 font-medium">
                <span class="w-2 h-2 rounded-full bg-amber-500 animate-ping"></span>
                Penyiapan domain & hosting server (Tim: <span id="hostingAppPJ">IPDS</span>)
            </div>
        </div>
        <button type="button" onclick="closeHostingNotice()" class="w-full py-2.5 px-4 rounded-xl text-xs font-bold text-white bg-blue-600 hover:bg-blue-700 transition">
            Saya Mengerti
        </button>
    </div>
</div>

@push('scripts')
<script>
    let currentFilter = '{{ $activeType }}';

    function filterCategory(type, element, event) {
        if (event) {
            event.preventDefault();
        }
        currentFilter = type;
        
        // Update URL tanpa reload
        const url = type === 'all' ? '/' : '/?type=' + type;
        if (window.history && window.history.pushState) {
            window.history.pushState({ type: type }, '', url);
        }

        // Update tab styling
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('bg-orange-500', 'text-white', 'shadow-md');
            btn.classList.add('text-slate-700', 'hover:text-slate-900', 'hover:bg-white/60');
        });
        element.classList.remove('text-slate-700', 'hover:text-slate-900', 'hover:bg-white/60');
        element.classList.add('bg-orange-500', 'text-white', 'shadow-md');

        applyFilters();
    }

    window.addEventListener('popstate', function(event) {
        const urlParams = new URLSearchParams(window.location.search);
        const type = urlParams.get('type') || 'all';
        const targetBtn = document.querySelector(`.tab-btn[data-type="${type}"]`);
        if (targetBtn) {
            filterCategory(type, targetBtn);
        }
    });

    function searchApps() {
        const query = document.getElementById('searchInput').value.trim();
        const clearBtn = document.getElementById('clearSearch');
        if (query.length > 0) {
            clearBtn.classList.remove('hidden');
        } else {
            clearBtn.classList.add('hidden');
        }
        applyFilters();
    }

    function clearSearchInput() {
        const input = document.getElementById('searchInput');
        input.value = '';
        document.getElementById('clearSearch').classList.add('hidden');
        applyFilters();
    }

    function applyFilters() {
        const query = document.getElementById('searchInput').value.toLowerCase().trim();
        const standardView = document.getElementById('standardGridView');
        const externalView = document.getElementById('externalFlowView');
        const extNav = document.getElementById('externalSubmenuNav');
        const noResults = document.getElementById('noResults');

        let totalVisibleCards = 0;

        if (currentFilter === 'external') {
            // Mode Layanan Eksternal (Model Sketsa Diagram 3 Menu)
            standardView.classList.add('hidden');
            externalView.classList.remove('hidden');
            extNav.classList.remove('hidden');

            const extCards = externalView.querySelectorAll('.app-card');
            extCards.forEach(card => {
                const name = card.getAttribute('data-name');
                const fullName = card.getAttribute('data-fullname');
                const pj = card.getAttribute('data-pj');

                const matchesQuery = !query || name.includes(query) || fullName.includes(query) || pj.includes(query);

                if (matchesQuery) {
                    card.classList.remove('hidden');
                    totalVisibleCards++;
                } else {
                    card.classList.add('hidden');
                }
            });
        } else {
            // Mode Semua Layanan & Layanan Internal (Grid Datar Standar Awal)
            externalView.classList.add('hidden');
            extNav.classList.add('hidden');
            standardView.classList.remove('hidden');

            const stdCards = standardView.querySelectorAll('.app-card');
            stdCards.forEach(card => {
                const cardType = card.getAttribute('data-type');
                const name = card.getAttribute('data-name');
                const fullName = card.getAttribute('data-fullname');
                const pj = card.getAttribute('data-pj');

                const matchesCategory = (currentFilter === 'all') || (cardType === currentFilter);
                const matchesQuery = !query || name.includes(query) || fullName.includes(query) || pj.includes(query);

                if (matchesCategory && matchesQuery) {
                    card.classList.remove('hidden');
                    totalVisibleCards++;
                } else {
                    card.classList.add('hidden');
                }
            });
        }

        // Tampilkan empty state jika tidak ada kartu yang cocok
        if (totalVisibleCards === 0) {
            noResults.classList.remove('hidden');
        } else {
            noResults.classList.add('hidden');
        }
    }

    function openDetailModal(app) {
        const modalLogoImg = document.getElementById('modalLogoImg');
        if (app.icon_image) {
            modalLogoImg.src = '/' + app.icon_image;
            modalLogoImg.classList.remove('hidden');
        } else {
            modalLogoImg.classList.add('hidden');
        }

        document.getElementById('modalTitle').textContent = app.name;
        document.getElementById('modalBadge').textContent = app.name;
        document.getElementById('modalBadge').style.backgroundColor = app.badge_color || '#0284c7';
        document.getElementById('modalPj').textContent = app.pj ? ('Penanggung Jawab: ' + app.pj) : '';
        document.getElementById('modalFullName').textContent = app.full_name || '-';

        document.getElementById('modalLatarBelakang').textContent = app.latar_belakang || 'Belum ada data latar belakang.';
        document.getElementById('modalProsesBisnis').textContent = app.proses_bisnis || 'Belum ada rincian proses bisnis.';

        // Guide link
        const guideBox = document.getElementById('modalGuideBox');
        const guideBtn = document.getElementById('modalGuideBtn');
        if (app.guide_link) {
            guideBox.classList.remove('hidden');
            guideBtn.href = app.guide_link;
        } else {
            guideBox.classList.add('hidden');
        }

        // Direct link button
        const directLink = document.getElementById('modalDirectLink');
        const statusText = document.getElementById('modalStatusText');

        if (app.status === 'template_development') {
            statusText.textContent = 'Status: Template (Hosting Sedang Disiapkan)';
            directLink.textContent = 'Tahap Penyiapan Hosting';
            directLink.style.backgroundColor = '#f59e0b';
            directLink.onclick = function(e) {
                e.preventDefault();
                closeDetailModal();
                openHostingNotice(app.name, app.pj);
            };
        } else if (app.link && app.link !== '#') {
            statusText.textContent = 'Status: Layanan Aktif';
            directLink.textContent = 'Buka Aplikasi Sekarang';
            directLink.style.backgroundColor = app.badge_color || '#0284c7';
            directLink.href = app.link;
            directLink.onclick = null;
        } else {
            statusText.textContent = 'Status: Inovasi BPS';
            directLink.classList.add('hidden');
        }

        document.getElementById('detailModal').classList.remove('hidden');
    }

    function closeDetailModal() {
        document.getElementById('detailModal').classList.add('hidden');
    }

    function openHostingNotice(appName, appPJ) {
        document.getElementById('hostingAppName').textContent = appName;
        document.getElementById('hostingAppPJ').textContent = appPJ || 'Tim IPDS';
        document.getElementById('hostingNoticeModal').classList.remove('hidden');
    }

    function closeHostingNotice() {
        document.getElementById('hostingNoticeModal').classList.add('hidden');
    }

    // Close modal on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeDetailModal();
            closeHostingNotice();
        }
    });

    // Jalankan filter awal saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function() {
        applyFilters();
    });
</script>
@endpush
@endsection
