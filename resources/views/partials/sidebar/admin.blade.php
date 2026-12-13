<!-- Sidebar Admin -->
<div x-data="{ collapsed: false, mobileOpen: false }" @toggle-mobile-sidebar.window="mobileOpen = !mobileOpen" class="flex shrink-0">

    <!-- Backdrop Mobile -->
    <div x-show="mobileOpen" @click="mobileOpen = false" x-transition.opacity style="display: none;" class="fixed inset-0 z-40 bg-slate-900/40 backdrop-blur-xs lg:hidden"></div>

    <aside :class="[collapsed ? 'lg:w-20 lg:px-3' : 'lg:w-64 lg:p-6', mobileOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0']"
       class="fixed inset-y-0 left-0 z-50 w-64 h-screen p-6 lg:static bg-white/85 lg:bg-white/75 backdrop-blur-md border-r border-white/60 flex flex-col justify-between transition-all duration-300 ease-in-out shrink-0 overflow-y-auto">
        <div>
            <!-- Header Sidebar: Logo CSE + SIPAKAR + Burger -->
            <div :class="collapsed ? 'lg:flex-col lg:gap-3 lg:px-0' : 'justify-between px-2'" class="flex items-center mb-6">
                <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : url('/') }}" class="flex items-center gap-2.5 overflow-hidden">
                    <img src="{{ asset('images/cse-logo.png') }}" alt="Computer Science Education" class="h-9 w-9 object-contain shrink-0">
                    <div x-show="!collapsed" class="leading-tight whitespace-nowrap">
                        <span class="block text-base font-extrabold tracking-wider text-slate-900 uppercase">SIPAKAR</span>
                        <span class="block text-[9px] font-semibold tracking-wider text-[#5B6EE1] uppercase">Admin Panel</span>
                    </div>
                </a>

                <button type="button" @click="window.innerWidth >= 1024 ? collapsed = !collapsed : mobileOpen = false" class="p-2 rounded-xl text-slate-500 hover:bg-white hover:text-[#5B6EE1] transition focus:outline-none" aria-label="Toggle Sidebar">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" /></svg>
                </button>
            </div>

            @php
                $activeClass = 'bg-gradient-to-r from-[#5B6EE1] to-[#7485F2] text-white shadow-md shadow-indigo-500/20';
                $inactiveClass = 'text-slate-600 hover:bg-white/80 hover:text-[#5B6EE1]';
            @endphp

            <!-- Menu Utama -->
            <nav class="space-y-1">
                <!-- Dashboard -->
                <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : '#' }}" title="Dashboard" :class="collapsed ? 'lg:justify-center lg:px-0' : 'px-4'" class="flex items-center gap-3 py-2.5 rounded-xl font-medium text-sm transition {{ request()->routeIs('admin.dashboard') ? $activeClass : $inactiveClass }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" /></svg>
                    <span x-show="!collapsed" class="whitespace-nowrap">Dashboard</span>
                </a>
            </nav>

            <!-- Kelompok: Manajemen Pengguna -->
            <div class="my-3.5 border-t border-slate-200/70"></div>
            <p x-show="!collapsed" class="px-4 mb-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">Manajemen Pengguna</p>
            <nav class="space-y-1">
                <!-- Data Mahasiswa -->
                <a href="{{ route('admin.mahasiswa.index') }}" :class="collapsed ? 'lg:justify-center lg:px-0' : 'px-4'" class="flex items-center gap-3 py-2 rounded-xl font-medium text-sm transition {{ request()->routeIs('admin.mahasiswa.*') 
                    ? 'bg-[#5B65DC] text-white shadow-md shadow-[#5B65DC]/30' 
                    : 'text-slate-600 hover:bg-indigo-50/70 hover:text-[#5B65DC]' }}">
                    
                    {{-- Ikon Topi Toga / Mahasiswa --}}
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5"/>
                    </svg>
                    <span x-show="!collapsed" class="whitespace-nowrap">Data Mahasiswa</span>
                </a>

                <!-- Data Verifikator -->
                <a href="{{ route('admin.verifikator.index') }}" title="Data Verifikator" :class="collapsed ? 'lg:justify-center lg:px-0' : 'px-4'" class="flex items-center gap-3 py-2 rounded-xl font-medium text-sm transition {{ request()->routeIs('admin.verifikator.*') ? $activeClass : $inactiveClass }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                    <span x-show="!collapsed" class="whitespace-nowrap">Data Verifikator</span>
                </a>

                <!-- Data Admin -->
                <a href="{{ route('admin.admin.index') }}" title="Data Admin" :class="collapsed ? 'lg:justify-center lg:px-0' : 'px-4'" class="flex items-center gap-3 py-2 rounded-xl font-medium text-sm transition {{ request()->routeIs('admin.admin.*') ? $activeClass : $inactiveClass }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    <span x-show="!collapsed" class="whitespace-nowrap">Data Admin</span>
                </a>
            </nav>

            <!-- Kelompok: Master & Data Arsip -->
            <div class="my-3.5 border-t border-slate-200/70"></div>
            <p x-show="!collapsed" class="px-4 mb-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">Master & Arsip</p>
            <nav class="space-y-1">
                <!-- Data Prestasi -->
                <a href="{{ route('admin.prestasi.index') }}" title="Data Prestasi" :class="collapsed ? 'lg:justify-center lg:px-0' : 'px-4'" class="flex items-center gap-3 py-2 rounded-xl font-medium text-sm transition {{ request()->routeIs('admin.prestasi.*') ? $activeClass : $inactiveClass }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" /></svg>
                    <span x-show="!collapsed" class="whitespace-nowrap">Data Prestasi</span>
                </a>

                <!-- Data Karya -->
                <a href="{{ route('admin.karya.index') }}" title="Data Karya" :class="collapsed ? 'lg:justify-center lg:px-0' : 'px-4'" class="flex items-center gap-3 py-2 rounded-xl font-medium text-sm transition {{ request()->routeIs('admin.karya.*') ? $activeClass : $inactiveClass }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" /></svg>
                    <span x-show="!collapsed" class="whitespace-nowrap">Data Karya</span>
                </a>

                <!-- Kategori -->
                <a href="{{ Route::has('admin.kategori.index') ? route('admin.kategori.index') : '#' }}" title="Kategori" :class="collapsed ? 'lg:justify-center lg:px-0' : 'px-4'" class="flex items-center gap-3 py-2 rounded-xl font-medium text-sm transition {{ request()->routeIs('admin.kategori.*') ? $activeClass : $inactiveClass }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
                    <span x-show="!collapsed" class="whitespace-nowrap">Kategori</span>
                </a>
            </nav>

            <!-- Kelompok: Operasional & Laporan -->
            <div class="my-3.5 border-t border-slate-200/70"></div>
            <p x-show="!collapsed" class="px-4 mb-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">Operasional & Laporan</p>
            <nav class="space-y-1">
                <!-- Pengajuan -->
                <a href="{{ route('admin.pengajuan.index') }}" title="Pengajuan" :class="collapsed ? 'lg:justify-center lg:px-0' : 'px-4'" class="flex items-center gap-3 py-2 rounded-xl font-medium text-sm transition {{ request()->routeIs('admin.pengajuan.*') ? $activeClass : $inactiveClass }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    <span x-show="!collapsed" class="whitespace-nowrap">Pengajuan</span>
                </a>

                <!-- Verifikasi -->
                <a href="{{ Route::has('admin.verifikasi.index') ? route('admin.verifikasi.index') : '#' }}" title="Verifikasi" :class="collapsed ? 'lg:justify-center lg:px-0' : 'px-4'" class="flex items-center gap-3 py-2 rounded-xl font-medium text-sm transition {{ request()->routeIs('admin.verifikasi.*') ? $activeClass : $inactiveClass }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" /></svg>
                    <span x-show="!collapsed" class="whitespace-nowrap">Verifikasi</span>
                </a>

                <!-- Laporan -->
                <a href="{{ Route::has('admin.laporan.index') ? route('admin.laporan.index') : '#' }}" title="Laporan" :class="collapsed ? 'lg:justify-center lg:px-0' : 'px-4'" class="flex items-center gap-3 py-2 rounded-xl font-medium text-sm transition {{ request()->routeIs('admin.laporan.*') ? $activeClass : $inactiveClass }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    <span x-show="!collapsed" class="whitespace-nowrap">Laporan</span>
                </a>

                <!-- Pengumuman -->
                <a href="{{ Route::has('admin.pengumuman.index') ? route('admin.pengumuman.index') : '#' }}" title="Pengumuman" :class="collapsed ? 'lg:justify-center lg:px-0' : 'px-4'" class="flex items-center gap-3 py-2 rounded-xl font-medium text-sm transition {{ request()->routeIs('admin.pengumuman.*') ? $activeClass : $inactiveClass }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" /></svg>
                    <span x-show="!collapsed" class="whitespace-nowrap">Pengumuman</span>
                </a>
            </nav>
        </div>

        <!-- Tombol Logout -->
        <div class="pt-4 mt-4 border-t border-slate-200/70">
            <form method="POST" action="{{ Route::has('logout') ? route('logout') : '#' }}">
                @csrf
                <button type="submit" title="Logout" :class="collapsed ? 'lg:justify-center lg:px-0' : 'px-4'" class="w-full flex items-center gap-3 py-2.5 rounded-xl text-slate-500 hover:bg-red-50 hover:text-red-600 font-medium text-sm transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                    <span x-show="!collapsed" class="whitespace-nowrap">Logout</span>
                </button>
            </form>
        </div>
    </aside>
</div>