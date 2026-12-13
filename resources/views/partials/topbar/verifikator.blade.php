<!-- Topbar Verifikator -->
<header class="flex items-center justify-between mb-6 gap-4">
    <div class="flex items-center gap-3">
        <!-- Tombol Burger Mobile -->
        <button type="button" @click="$dispatch('toggle-mobile-sidebar')" class="lg:hidden p-2.5 rounded-xl bg-white/80 hover:bg-white text-slate-700 shadow-sm transition" aria-label="Buka Menu">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" /></svg>
        </button>

        <div>
            <p class="text-xs font-medium text-emerald-600 mb-0.5">@yield('page_subtitle', 'Validasi Prestasi & Karya Mahasiswa')</p>
            <h1 class="text-2xl lg:text-3xl font-bold text-slate-900">@yield('page_title', 'Dashboard Verifikator')</h1>
        </div>
    </div>

    <div class="flex items-center gap-3">
        <!-- Search NIM / Judul Pengajuan -->
        <form action="{{ Route::has('verifikator.prestasi.index') ? route('verifikator.prestasi.index') : '#' }}" method="GET" class="hidden md:flex items-center gap-2 bg-white/85 backdrop-blur-sm border border-white rounded-full px-4 py-2 w-64 shadow-xs">
            <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
            <input type="text" name="q" placeholder="Cari NIM atau judul..." class="bg-transparent text-xs text-slate-700 placeholder-slate-400 focus:outline-none w-full">
        </form>

        <!-- Profil Verifikator -->
        <div class="flex items-center gap-2.5 bg-white/85 backdrop-blur-sm border border-white rounded-full pl-2 pr-3.5 py-1.5 shadow-xs">
            <div class="w-8 h-8 rounded-full bg-emerald-600 text-white font-bold text-xs flex items-center justify-center uppercase">
                {{ substr(Auth::user()->name ?? 'VR', 0, 2) }}
            </div>
            <div class="hidden sm:block leading-tight">
                <p class="text-xs font-bold text-slate-800">{{ Auth::user()->name ?? 'Verifikator' }}</p>
                <p class="text-[10px] font-semibold text-emerald-600">Verifikator</p>
            </div>
        </div>
    </div>
</header>