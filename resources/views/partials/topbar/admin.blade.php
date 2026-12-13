<header class="w-full px-6 sm:px-8 pt-6 pb-2 flex items-center justify-between gap-4">
    {{-- Kiri: Breadcrumb & Judul Halaman Dinamis --}}
    <div class="flex items-center gap-3">
        <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-2 rounded-xl bg-white/80 text-slate-600 hover:text-slate-900 shadow-xs">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
            </svg>
        </button>

        <div>
            <p class="text-xs font-medium text-[#5B65DC]">
                @yield('breadcrumb', 'Manajemen Sistem SIPAKAR')
            </p>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">
                @yield('header_title', 'Dashboard')
            </h1>
        </div>
    </div>

    {{-- Kanan: Tombol Web Publik & Profil Admin --}}
    <div class="flex items-center gap-3">
        <a href="{{ route('beranda') }}" target="_blank"
           class="hidden sm:inline-flex items-center gap-2 px-4 py-2 bg-white/85 hover:bg-white text-slate-700 text-xs font-semibold rounded-xl border border-white shadow-xs transition">
            <span>Web Publik</span>
            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
            </svg>
        </a>

        <div class="flex items-center gap-2.5 pl-2">
            <div class="w-9 h-9 rounded-full bg-slate-900 text-white text-xs font-bold flex items-center justify-center shadow-xs">
                {{ strtoupper(substr(Auth::user()->name ?? 'AD', 0, 2)) }}
            </div>
            <div class="hidden md:block leading-tight">
                <div class="text-xs font-bold text-slate-800">{{ Auth::user()->name ?? 'Admin Prodi Pilkom' }}</div>
                <div class="text-[11px] text-slate-400">Administrator</div>
            </div>
        </div>
    </div>
</header>