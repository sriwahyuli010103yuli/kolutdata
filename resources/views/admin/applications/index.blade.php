@extends('layouts.portal')

@section('title', 'Kelola Aplikasi - Rumah Inovasi BPS Kabupaten Kolaka Utara')

@section('content')
<div class="w-full px-4 sm:px-6 lg:px-8 py-6">

    <!-- Header Breadcrumb & Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-6 border-b border-slate-200">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                <a href="{{ route('portal.index') }}" class="hover:text-blue-600 transition">← Kembali ke Portal Utama</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Panel Administrator</span>
            </div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Manajemen Aplikasi & Inovasi BPS</h1>
            <p class="text-xs text-slate-500">Kelola katalog aplikasi yang tampil di dashboard Rumah Inovasi BPS Kabupaten Kolaka Utara.</p>
        </div>

        <div class="flex items-center gap-2.5">
            <div class="hidden sm:flex items-center gap-2 px-3 py-2 bg-slate-100 border border-slate-200 rounded-xl text-xs text-slate-700 font-medium">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                <span>{{ auth()->user()->name ?? 'Super Admin' }}</span>
            </div>

            <button type="button" 
                    onclick="openCreateModal()" 
                    class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-xs transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Tambah Aplikasi Baru</span>
            </button>

            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" 
                        class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-bold text-rose-700 bg-rose-50 hover:bg-rose-100 rounded-xl transition-colors border border-rose-200 shadow-xs">
                    <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013 3v1"/>
                    </svg>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Alert Success -->
    @if(session('success'))
        <div class="mt-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs px-4 py-3 rounded-xl flex items-center justify-between shadow-xs">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">✕</button>
        </div>
    @endif

    <!-- Table of Applications -->
    <div class="mt-6 bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold uppercase tracking-wider text-[11px]">
                        <th class="py-3 px-4">Aplikasi & PJ</th>
                        <th class="py-3 px-4">Tipe & Kategori</th>
                        <th class="py-3 px-4">Tautan (URL)</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4 text-center">Tampil</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($applications as $app)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-3">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-white font-bold text-[10px]"
                                          style="background-color: {{ $app->badge_color }};">
                                        {{ $app->name }}
                                    </span>
                                    <div>
                                        <div class="font-bold text-slate-900 text-xs">{{ $app->name }}</div>
                                        <div class="text-[11px] text-slate-500 line-clamp-1 max-w-xs">{{ $app->full_name ?? '-' }}</div>
                                        @if($app->pj)
                                            <div class="text-[10px] text-slate-400">PJ: {{ $app->pj }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="flex flex-col gap-1 items-start">
                                    <span class="inline-block px-2 py-0.5 rounded-md text-[10px] font-semibold {{ $app->type === 'internal' ? 'bg-indigo-50 text-indigo-700 border border-indigo-200' : 'bg-orange-50 text-orange-700 border border-orange-200' }}">
                                        {{ $app->type === 'internal' ? 'Layanan Internal' : 'Layanan Eksternal' }}
                                    </span>
                                    @if($app->sub_group)
                                        <span class="inline-block px-1.5 py-0.5 rounded text-[9px] font-bold bg-slate-100 text-slate-600 border border-slate-200 uppercase">
                                            {{ $app->sub_group === 'pst' ? 'PST' : ($app->sub_group === 'sektoral' ? 'Sektoral' : 'Mitra') }}
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600">
                                @if(!empty($app->link) && $app->link !== '#')
                                    <a href="{{ $app->link }}" target="_blank" class="text-blue-600 hover:underline max-w-[200px] truncate block">
                                        {{ $app->link }}
                                    </a>
                                @else
                                    <span class="text-slate-400 italic">Belum diset</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @if($app->status === 'template_development')
                                    <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">
                                        Hosting Setup
                                    </span>
                                @elseif($app->status === 'active')
                                    <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">
                                        Maintenance
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <form action="{{ route('admin.applications.toggle', $app) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-2.5 py-1 rounded-full text-[10px] font-bold transition {{ $app->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100' : 'bg-slate-100 text-slate-500 hover:bg-slate-200' }}">
                                        {{ $app->is_active ? 'Aktif' : 'Disembunyikan' }}
                                    </button>
                                </form>
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button" 
                                            onclick='openEditModal(@json($app))' 
                                            class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-[11px] font-semibold transition">
                                        Edit
                                    </button>
                                    <form action="{{ route('admin.applications.destroy', $app) }}" 
                                          method="POST" 
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus aplikasi {{ $app->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-lg text-[11px] font-semibold transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-500">Belum ada aplikasi yang ditambahkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Form Tambah / Edit Aplikasi -->
<div id="appFormModal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-xl w-full max-h-[90vh] overflow-hidden flex flex-col shadow-2xl">
        <form id="appForm" action="{{ route('admin.applications.store') }}" method="POST">
            @csrf
            <div id="methodSpoof"></div>

            <div class="px-6 py-4 border-b border-slate-200 bg-slate-50 flex items-center justify-between">
                <h3 id="formModalTitle" class="text-base font-bold text-slate-900">Tambah Inovasi / Aplikasi</h3>
                <button type="button" onclick="closeFormModal()" class="text-slate-400 hover:text-slate-600">✕</button>
            </div>

            <div class="p-6 overflow-y-auto space-y-4 text-xs text-slate-700 max-h-[70vh]">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold mb-1 text-slate-800">Nama Inovasi / Singkatan *</label>
                        <input type="text" name="name" id="inputName" required placeholder="Contoh: SIMPEL" class="w-full px-3 py-2 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block font-semibold mb-1 text-slate-800">Penanggung Jawab (PJ)</label>
                        <input type="text" name="pj" id="inputPj" placeholder="Contoh: Tim IPDS" class="w-full px-3 py-2 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                </div>

                <div>
                    <label class="block font-semibold mb-1 text-slate-800">Nama Lengkap / Kepanjangan Inovasi</label>
                    <input type="text" name="full_name" id="inputFullName" placeholder="Contoh: Sistem Informasi Manajemen..." class="w-full px-3 py-2 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold mb-1 text-slate-800">Tipe Layanan *</label>
                        <select name="type" id="inputType" class="w-full px-3 py-2 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                            <option value="internal">Layanan Internal (Pegawai BPS)</option>
                            <option value="external">Layanan Eksternal (Publik / OPD)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold mb-1 text-slate-800">Sub-Menu Eksternal</label>
                        <select name="sub_group" id="inputSubGroup" class="w-full px-3 py-2 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                            <option value="">-- Bukan Eksternal / Umum --</option>
                            <option value="pst">Pelayanan Statistik Terpadu (PST)</option>
                            <option value="sektoral">Pembinaan Statistik Sektoral</option>
                            <option value="mitra">Layanan Mitra Statistik</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold mb-1 text-slate-800">Status Kesiapan *</label>
                        <select name="status" id="inputStatus" class="w-full px-3 py-2 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                            <option value="active">Aktif (Bisa Langsung Dibuka)</option>
                            <option value="template_development">Template / Penyiapan Hosting</option>
                            <option value="maintenance">Maintenance</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold mb-1 text-slate-800">Warna Badge (Hex) *</label>
                        <input type="text" name="badge_color" id="inputColor" value="#0284c7" class="w-full px-3 py-2 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                </div>

                <div>
                    <label class="block font-semibold mb-1 text-slate-800">Tautan / Link Aplikasi</label>
                    <input type="text" name="link" id="inputLink" placeholder="https://..." class="w-full px-3 py-2 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <div>
                    <label class="block font-semibold mb-1 text-slate-800">Link Buku Panduan (Opsional)</label>
                    <input type="text" name="guide_link" id="inputGuideLink" placeholder="https://..." class="w-full px-3 py-2 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <div>
                    <label class="block font-semibold mb-1 text-slate-800">Latar Belakang Inovasi</label>
                    <textarea name="latar_belakang" id="inputLatarBelakang" rows="3" placeholder="Latar belakang isu/masalah core business BPS..." class="w-full px-3 py-2 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none"></textarea>
                </div>

                <div>
                    <label class="block font-semibold mb-1 text-slate-800">Proses Bisnis / Alur Kerja</label>
                    <textarea name="proses_bisnis" id="inputProsesBisnis" rows="3" placeholder="Tahapan dan alur kerja aplikasi..." class="w-full px-3 py-2 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none"></textarea>
                </div>
            </div>

            <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-200 flex items-center justify-end gap-2">
                <button type="button" onclick="closeFormModal()" class="px-4 py-2 text-xs font-semibold text-slate-600 bg-white border border-slate-200 rounded-xl hover:bg-slate-100">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-blue-600 hover:bg-blue-700 rounded-xl shadow-xs transition">
                    Simpan Data
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openCreateModal() {
        document.getElementById('formModalTitle').textContent = 'Tambah Inovasi / Aplikasi';
        document.getElementById('appForm').action = "{{ route('admin.applications.store') }}";
        document.getElementById('methodSpoof').innerHTML = '';

        document.getElementById('inputName').value = '';
        document.getElementById('inputPj').value = '';
        document.getElementById('inputFullName').value = '';
        document.getElementById('inputType').value = 'internal';
        document.getElementById('inputSubGroup').value = '';
        document.getElementById('inputStatus').value = 'active';
        document.getElementById('inputLink').value = '';
        document.getElementById('inputColor').value = '#0284c7';
        document.getElementById('inputGuideLink').value = '';
        document.getElementById('inputLatarBelakang').value = '';
        document.getElementById('inputProsesBisnis').value = '';

        document.getElementById('appFormModal').classList.remove('hidden');
    }

    function openEditModal(app) {
        document.getElementById('formModalTitle').textContent = 'Edit Inovasi / Aplikasi: ' + app.name;
        document.getElementById('appForm').action = "/admin/applications/" + app.id;
        document.getElementById('methodSpoof').innerHTML = '@method("PUT")';

        document.getElementById('inputName').value = app.name || '';
        document.getElementById('inputPj').value = app.pj || '';
        document.getElementById('inputFullName').value = app.full_name || '';
        document.getElementById('inputType').value = app.type || 'internal';
        document.getElementById('inputSubGroup').value = app.sub_group || '';
        document.getElementById('inputStatus').value = app.status || 'active';
        document.getElementById('inputLink').value = app.link || '';
        document.getElementById('inputColor').value = app.badge_color || '#0284c7';
        document.getElementById('inputGuideLink').value = app.guide_link || '';
        document.getElementById('inputLatarBelakang').value = app.latar_belakang || '';
        document.getElementById('inputProsesBisnis').value = app.proses_bisnis || '';

        document.getElementById('appFormModal').classList.remove('hidden');
    }

    function closeFormModal() {
        document.getElementById('appFormModal').classList.add('hidden');
    }
</script>
@endpush
@endsection
