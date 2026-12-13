<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - SIPAKAR</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
        .bg-custom { background-image: url("{{ asset('images/bg-login.jpeg') }}"); background-size: 100% 100%; background-position: center; background-repeat: no-repeat; }
    </style>
    @stack('styles')
</head>
<body class="h-screen overflow-hidden bg-cover bg-center bg-no-repeat text-slate-800 antialiased"
      style="background-image: url('{{ asset('images/bg-login.jpeg') }}');">

    <!-- Layout Wrapper -->
    <div class="flex flex-row h-screen w-full overflow-hidden">

        <!-- Sidebar -->
        @php
            $role = auth()->user()->role ?? 'admin';
        @endphp
        @include('partials.sidebar.' . $role)

        <!-- Main Container -->
        <div class="flex-1 flex flex-col min-w-0 h-screen overflow-hidden">

            <!-- Header -->
            <header class="shrink-0 px-6 pt-6 pb-4 flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-[#5B6EE1]">@yield('breadcrumb', 'Manajemen Sistem SIPAKAR')</p>
                    <h1 class="text-2xl font-extrabold text-slate-900">@yield('page_title', 'Dashboard')</h1>
                </div>

                <!-- Right Actions & Profile -->
                <div class="flex items-center gap-3">
                    <a href="{{ url('/') }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/90 hover:bg-white text-slate-700 text-xs font-semibold shadow-xs border border-white transition">
                        <span>Web Publik</span>
                        <svg class="w-3.5 h-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
                    </a>

                    <div class="flex items-center gap-2.5 pl-2">
                        <div class="w-9 h-9 rounded-full bg-slate-900 text-white font-bold text-xs flex items-center justify-center">
                            {{ strtoupper(substr(auth()->user()->name ?? 'AD', 0, 2)) }}
                        </div>
                        <div class="hidden sm:block leading-tight">
                            <p class="text-xs font-bold text-slate-800">{{ auth()->user()->name ?? 'Admin Prodi Pilkom' }}</p>
                            <p class="text-[10px] font-semibold text-[#5B6EE1]">Administrator</p>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content -->
            <main class="flex-1 overflow-y-auto px-6 pb-6">
                @yield('content')
            </main>

        </div>
    </div>

</body>
</html>