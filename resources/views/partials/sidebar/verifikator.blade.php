<!-- Sidebar Verifikator -->
<div x-data="{ collapsed: false, mobileOpen: false }" @toggle-mobile-sidebar.window="mobileOpen = !mobileOpen" class="flex shrink-0">

    <!-- Backdrop Mobile -->
    <div x-show="mobileOpen" @click="mobileOpen = false" x-transition.opacity style="display: none;" class="fixed inset-0 z-40 bg-slate-900/40 backdrop-blur-xs lg:hidden"></div>

    <aside :class="[collapsed ? 'lg:w-20 lg:px-3' : 'lg:w-64 lg:p-6', mobileOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0']" class="fixed inset-y-0 left-0 z-50 w-64 p-6 lg:static bg-white/85 lg:bg-white/75 backdrop-blur-md border-r border-white/60 flex flex-col justify-between transition-all duration-300 ease-in-out shrink-0">
        <div>
            <!-- Header Sidebar: Logo CSE + SIPAKAR + Burger -->
            <div :class="collapsed ? 'lg:flex-col lg:gap-3 lg:px-0' : 'justify-between px-2'" class="flex items-center mb-8">
                <a href="{{ Route::has('verifikator.dashboard') ? route('verifikator.dashboard') : url('/') }}" class="flex items-center gap-2.5 overflow-hidden">
                    <img src="{{ asset('images/cse-logo.png') }}" alt="Computer Science Education" class="h-9 w-9 object-contain shrink-0">
                    <div x-show="!collapsed" class="leading-tight whitespace-nowrap">
                        <span class="block text-base font-extrabold tracking-wider text-slate-900 uppercase">SIPAKAR</span>
                        <span class="block text-[9px] font-semibold tracking-wider text-emerald-600 uppercase">Verifikator Prodi</span>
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

            <!-- Menu Utama Verifikator -->
            <nav class="space-y-1.5">
                <!-- Dashboard -->
                <a href="{{ Route::has('verifikator.dashboard') ? route('verifikator.dashboard') : '#' }}" title="Dashboard" :class="collapsed ? 'lg:justify-center lg:px-0' : 'px-4'" class="flex items-center gap-3 py-2.5 rounded-xl font-medium text-sm transition {{ request()->routeIs('verifikator.dashboard') ? $activeClass : $inactiveClass }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" /></svg>
                    <span x-show="!collapsed" class="whitespace-nowrap">Dashboard</span>
                </a>

                <!-- Verifikasi Prestasi -->
                <a href="{{ Route::has('verifikator.prestasi.index') ? route('verifikator.prestasi.index') : '#' }}" title="Verifikasi Prestasi" :class="collapsed ? 'lg:justify-center lg:px-0' : 'justify-between px-4'" class="flex items-center py-2.5 rounded-xl font-medium text-sm transition {{ request()->routeIs('verifikator.prestasi.*') ? $activeClass : $inactiveClass }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" /></svg>
                        <span x-show="!collapsed" class="whitespace-nowrap">Verifikasi Prestasi</span>
                    </div>
                </a>

                <!-- Verifikasi Karya -->
                <a href="{{ Route::has('verifikator.karya.index') ? route('verifikator.karya.index') : '#' }}" title="Verifikasi Karya" :class="collapsed ? 'lg:justify-center lg:px-0' : 'justify-between px-4'" class="flex items-center py-2.5 rounded-xl font-medium text-sm transition {{ request()->routeIs('verifikator.karya.*') ? $activeClass : $inactiveClass }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" /></svg>
                        <span x-show="!collapsed" class="whitespace-nowrap">Verifikasi Karya</span>
                    </div>
                </a>
            </nav>

            <!-- Divider -->
            <div class="my-4 border-t border-slate-200/70"></div>

            <!-- Menu Log -->
            <nav class="space-y-1.5">
                <!-- Riwayat Verifikasi -->
                <a href="{{ Route::has('verifikator.riwayat.index') ? route('verifikator.riwayat.index') : '#' }}" title="Riwayat Verifikasi" :class="collapsed ? 'lg:justify-center lg:px-0' : 'px-4'" class="flex items-center gap-3 py-2.5 rounded-xl font-medium text-sm transition {{ request()->routeIs('verifikator.riwayat.*') ? $activeClass : $inactiveClass }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    <span x-show="!collapsed" class="whitespace-nowrap">Riwayat Verifikasi</span>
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