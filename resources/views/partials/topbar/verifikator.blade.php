<header class="w-full px-4 sm:px-6 lg:px-8 pt-2 pb-4 flex items-center justify-between gap-4">
    {{-- Kiri: Breadcrumb & Judul Halaman Dinamis --}}
    <div class="flex items-center gap-3">
        <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-2 rounded-xl bg-white/80 text-slate-600 hover:text-slate-900 shadow-xs cursor-pointer">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
            </svg>
        </button>

        <div>
            <p class="text-xs font-medium text-[#5B65DC]">
                @yield('breadcrumb', 'Portal Verifikator SIPAKAR')
            </p>
            <h1 class="text-2xl sm:text-[28px] font-bold text-slate-900 tracking-tight leading-tight">
                @yield('page_title', 'Dashboard')
            </h1>
        </div>
    </div>

    {{-- Kanan: Tombol Web Publik & Profil Verifikator --}}
    <div class="flex items-center gap-2.5 sm:gap-3">
        <a href="{{ route('beranda') }}" target="_blank"
           class="hidden sm:inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white/85 hover:bg-white text-slate-700 text-xs font-semibold border border-white shadow-xs transition">
            <span>Web Publik</span>
            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
            </svg>
        </a>

        <a href="{{ route('verifikator.profil.index') }}" class="flex items-center gap-2.5 pl-1 group" title="Profil Saya">
            @if(Auth::user()?->foto_profil)
                <img src="{{ asset('storage/' . Auth::user()->foto_profil) }}" alt="{{ Auth::user()->name }}"
                     class="w-9 h-9 rounded-full object-cover border-2 border-white shadow-xs group-hover:ring-2 group-hover:ring-[#5B65DC]/40 transition">
            @else
                <div class="w-9 h-9 rounded-full bg-[#5B65DC] text-white text-xs font-bold flex items-center justify-center shadow-xs group-hover:ring-2 group-hover:ring-[#5B65DC]/40 transition">
                    {{ strtoupper(substr(Auth::user()->name ?? 'VR', 0, 2)) }}
                </div>
            @endif
            <div class="hidden md:block leading-tight">
                <div class="text-xs font-bold text-slate-800 group-hover:text-[#5B65DC] transition">{{ Auth::user()->name ?? 'Verifikator' }}</div>
                <div class="text-[11px] text-slate-400">Verifikator</div>
            </div>
        </a>
    </div>
</header>