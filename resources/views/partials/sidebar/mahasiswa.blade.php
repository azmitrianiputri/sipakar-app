<!-- Sidebar Mahasiswa -->
<div x-data="{ collapsed: false, mobileOpen: false }" @toggle-mobile-sidebar.window="mobileOpen = !mobileOpen" class="flex shrink-0">

    <!-- Backdrop Mobile -->
    <div x-show="mobileOpen" @click="mobileOpen = false" x-transition.opacity style="display: none;" class="fixed inset-0 z-40 bg-slate-900/40 backdrop-blur-xs lg:hidden"></div>

    <aside :class="[collapsed ? 'lg:w-20 lg:px-3' : 'lg:w-64 lg:p-6', mobileOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0']" class="fixed inset-y-0 left-0 z-50 w-64 p-6 lg:static bg-white/85 lg:bg-white/75 backdrop-blur-md border-r border-white/60 flex flex-col justify-between transition-all duration-300 ease-in-out shrink-0">
        <div>
            <!-- Header Sidebar: Logo CSE + SIPAKAR + Burger -->
            <div :class="collapsed ? 'lg:flex-col lg:gap-3 lg:px-0' : 'justify-between px-2'" class="flex items-center mb-8">
                <a href="{{ Route::has('mahasiswa.dashboard') ? route('mahasiswa.dashboard') : url('/') }}" class="flex items-center gap-2.5 overflow-hidden">
                    <img src="{{ asset('images/cse-logo.png') }}" alt="Computer Science Education" class="h-9 w-9 object-contain shrink-0">
                    <div x-show="!collapsed" class="leading-tight whitespace-nowrap">
                        <span class="block text-base font-extrabold tracking-wider text-slate-900 uppercase">SIPAKAR</span>
                        <span class="block text-[9px] font-semibold tracking-wider text-slate-400 uppercase">Portal Mahasiswa</span>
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

            <!-- Menu Utama Mahasiswa -->
            <nav class="space-y-1.5">
                <!-- Dashboard -->
                <a href="{{ Route::has('mahasiswa.dashboard') ? route('mahasiswa.dashboard') : '#' }}" title="Dashboard" :class="collapsed ? 'lg:justify-center lg:px-0' : 'px-4'" class="flex items-center gap-3 py-2.5 rounded-xl font-medium text-sm transition {{ request()->routeIs('mahasiswa.dashboard') ? $activeClass : $inactiveClass }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" /></svg>
                    <span x-show="!collapsed" class="whitespace-nowrap">Dashboard</span>
                </a>

                <!-- Prestasi Saya -->
                <a href="{{ Route::has('mahasiswa.prestasi.index') ? route('mahasiswa.prestasi.index') : '#' }}" title="Prestasi Saya" :class="collapsed ? 'lg:justify-center lg:px-0' : 'px-4'" class="flex items-center gap-3 py-2.5 rounded-xl font-medium text-sm transition {{ request()->routeIs('mahasiswa.prestasi.*') ? $activeClass : $inactiveClass }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" /></svg>
                    <span x-show="!collapsed" class="whitespace-nowrap">Prestasi Saya</span>
                </a>

                <!-- Karya Saya -->
                <a href="{{ Route::has('mahasiswa.karya.index') ? route('mahasiswa.karya.index') : '#' }}" title="Karya Saya" :class="collapsed ? 'lg:justify-center lg:px-0' : 'px-4'" class="flex items-center gap-3 py-2.5 rounded-xl font-medium text-sm transition {{ request()->routeIs('mahasiswa.karya.*') ? $activeClass : $inactiveClass }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" /></svg>
                    <span x-show="!collapsed" class="whitespace-nowrap">Karya Saya</span>
                </a>

                <!-- Repository Saya -->
                <a href="{{ route('mahasiswa.repository.index') }}" title="Repository" :class="collapsed ? 'lg:justify-center lg:px-0' : 'px-4'" class="flex items-center gap-3 py-2.5 rounded-xl font-medium text-sm transition {{ request()->routeIs('mahasiswa.repository.*') ? $activeClass : $inactiveClass }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                    </svg>
                    <span x-show="!collapsed" class="whitespace-nowrap">Repository</span>
                </a>
            </nav>

            <!-- Divider -->
            <div class="my-4 border-t border-slate-200/70"></div>

            <!-- Menu Akun -->
            <nav class="space-y-1.5">
                <!-- Profil Saya -->
                <a href="{{ route('mahasiswa.profil.index')}}" title="Profil Saya" :class="collapsed ? 'lg:justify-center lg:px-0' : 'px-4'" class="flex items-center gap-3 py-2.5 rounded-xl font-medium text-sm transition {{ request()->routeIs('mahasiswa.profil*') ? $activeClass : $inactiveClass }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                    <span x-show="!collapsed" class="whitespace-nowrap">Profil Saya</span>
                </a>
            </nav>
        </div>

        <!-- Tombol Logout -->
        <form method="POST" action="{{ Route::has('logout') ? route('logout') : '#' }}">
            @csrf
            <button type="submit" title="Logout" :class="collapsed ? 'lg:justify-center lg:px-0' : 'px-4'" class="w-full flex items-center gap-3 py-2.5 rounded-xl text-slate-500 hover:bg-red-50 hover:text-red-600 font-medium text-sm transition">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                <span x-show="!collapsed" class="whitespace-nowrap">Logout</span>
            </button>
        </form>
    </aside>
</div>