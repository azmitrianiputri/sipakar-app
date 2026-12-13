<!-- Topbar Mahasiswa -->
<header class="flex items-center justify-between mb-6 gap-4">
    <div class="flex items-center gap-3">
        <!-- Tombol Burger Mobile -->
        <button type="button" @click="$dispatch('toggle-mobile-sidebar')" class="lg:hidden p-2.5 rounded-xl bg-white/80 hover:bg-white text-slate-700 shadow-sm transition" aria-label="Buka Menu">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" /></svg>
        </button>

        <div>
            <p class="text-xs font-medium text-[#5B6EE1] mb-0.5">@yield('page_subtitle', 'Halo, ' . (Auth::user()->name ?? 'Mahasiswa') . ' 👋')</p>
            <h1 class="text-2xl lg:text-3xl font-bold text-slate-900">@yield('page_title', 'Dashboard Mahasiswa')</h1>
        </div>
    </div>

    <div class="flex items-center gap-2.5 sm:gap-3">
        <!-- Tombol Cepat Tambah Prestasi -->
        <a href="{{ Route::has('mahasiswa.prestasi.create') ? route('mahasiswa.prestasi.create') : '#' }}" class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-[#5B6EE1] hover:bg-[#4c5ed1] text-white text-xs font-semibold shadow-sm transition">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
            <span>Prestasi</span>
        </a>

        <!-- Tombol Cepat Tambah Karya -->
        <a href="{{ Route::has('mahasiswa.karya.create') ? route('mahasiswa.karya.create') : '#' }}" class="hidden md:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-white hover:bg-indigo-50 text-[#5B6EE1] border border-indigo-100 text-xs font-semibold shadow-xs transition">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
            <span>Karya</span>
        </a>

        <!-- Profil Mahasiswa (Nama + NIM & Angkatan) -->
        <div class="flex items-center gap-2.5 bg-white/85 backdrop-blur-sm border border-white rounded-full pl-2 pr-3.5 py-1.5 shadow-xs">
            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-[#5B6EE1] to-[#3B4CCA] text-white font-bold text-xs flex items-center justify-center uppercase">
                {{ substr(Auth::user()->name ?? 'MH', 0, 2) }}
            </div>
            <div class="hidden lg:block leading-tight">
                <p class="text-xs font-bold text-slate-800">{{ Auth::user()->name ?? 'Mahasiswa' }}</p>
                <p class="text-[10px] font-semibold text-slate-500">{{ Auth::user()->nim ?? '-' }} • Angk. {{ Auth::user()->angkatan ?? '-' }}</p>
            </div>
        </div>
    </div>
</header>