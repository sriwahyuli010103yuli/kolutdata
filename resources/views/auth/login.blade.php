@extends('layouts.portal')

@section('title', 'Login Super Admin - Rumah Inovasi BPS Kabupaten Kolaka Utara')

@section('content')
<div class="min-h-[75vh] flex items-center justify-center px-4 sm:px-6 py-12">
    <div class="max-w-md w-full">

        <!-- Card Container -->
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xl overflow-hidden">
            
            <!-- Header Brand Banner -->
            <div class="bg-gradient-to-br from-blue-900 via-blue-800 to-indigo-900 p-8 text-center text-white relative overflow-hidden">
                <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-white/5 rounded-full blur-2xl pointer-events-none"></div>
                <div class="absolute -left-10 -top-10 w-40 h-40 bg-orange-500/10 rounded-full blur-2xl pointer-events-none"></div>

                <!-- BPS Official Logo -->
                <div class="inline-flex p-3 bg-white rounded-2xl shadow-lg mb-4 ring-4 ring-white/10">
                    <img src="{{ asset('images/logo-bps.png') }}" 
                         alt="Logo BPS" 
                         class="h-12 w-auto object-contain"
                         onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/2/28/Badan_Pusat_Statistik.png'">
                </div>

                <h1 class="text-xl font-extrabold tracking-tight">Login Super Admin</h1>
                <p class="text-xs text-blue-200 mt-1">Rumah Inovasi BPS Kabupaten Kolaka Utara</p>
                <div class="mt-3 inline-block px-3 py-1 bg-white/10 backdrop-blur-xs rounded-full text-[10px] font-semibold text-blue-100 border border-white/20">
                    🔒 Akses Khusus Pengelolaan Aplikasi & Inovasi
                </div>
            </div>

            <!-- Form Content -->
            <div class="p-8">
                <!-- Error Validation Alert -->
                @if($errors->any())
                    <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs">
                        <div class="flex items-center gap-2 font-bold mb-1">
                            <svg class="w-4 h-4 text-rose-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            <span>Gagal Masuk</span>
                        </div>
                        <p class="leading-relaxed">{{ $errors->first() }}</p>
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST" class="space-y-5">
                    @csrf

                    <!-- Email / Username -->
                    <div>
                        <label for="inputLogin" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Email / Username Super Admin
                        </label>
                        <div class="relative">
                            <input type="text" 
                                   id="inputLogin" 
                                   name="login" 
                                   value="{{ old('login') }}" 
                                   required 
                                   autofocus 
                                   placeholder="admin@bpskolut.go.id atau username" 
                                   class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="inputPassword" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Password
                        </label>
                        <div class="relative">
                            <input type="password" 
                                   id="inputPassword" 
                                   name="password" 
                                   required 
                                   placeholder="••••••••" 
                                   class="w-full pl-10 pr-10 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </div>
                            <button type="button" 
                                    onclick="togglePasswordVisibility()" 
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                                <svg id="eyeIcon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between text-xs">
                        <label class="flex items-center gap-2 cursor-pointer select-none text-slate-600">
                            <input type="checkbox" name="remember" class="w-4 h-4 rounded text-blue-600 focus:ring-blue-500 border-slate-300">
                            <span>Ingat sesi saya di perangkat ini</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" 
                            class="w-full py-3 px-4 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-xs sm:text-sm font-bold rounded-xl shadow-md hover:shadow-lg transition-all duration-200 flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                        </svg>
                        <span>Masuk ke Panel Super Admin</span>
                    </button>
                </form>

                <!-- Back to Portal Link -->
                <div class="mt-6 pt-6 border-t border-slate-100 text-center">
                    <a href="{{ route('portal.index') }}" class="text-xs font-semibold text-slate-500 hover:text-blue-600 transition inline-flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        <span>Kembali ke Halaman Portal Utama</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Privacy & Security Note -->
        <div class="mt-6 text-center text-[11px] text-slate-400">
            Halaman ini hanya untuk Administrator Rumah Inovasi BPS Kabupaten Kolaka Utara.
        </div>
    </div>
</div>

@push('scripts')
<script>
    function togglePasswordVisibility() {
        const passwordInput = document.getElementById('inputPassword');
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
        } else {
            passwordInput.type = 'password';
        }
    }
</script>
@endpush
@endsection
