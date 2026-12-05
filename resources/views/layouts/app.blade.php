<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Repository Karya & Prestasi Mahasiswa')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-rose-50/40 text-slate-800 antialiased">
    <nav class="sticky top-0 z-20 border-b border-rose-100 bg-white/90 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3.5">
            <a href="{{ route('beranda') }}" class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-rose-500 text-sm font-bold text-white shadow-sm">
                    RK
                </span>
                <div>
                    <p class="text-sm font-bold leading-tight text-slate-900">Prestasi &amp; Karya</p>
                    <p class="text-[11px] text-slate-500">Prodi Pilkom • UPI FPMIPA</p>
                </div>
            </a>

            <div class="flex items-center gap-3 text-sm">
                <a href="{{ route('beranda') }}" class="rounded-lg px-3 py-1.5 font-medium text-slate-600 hover:bg-rose-50 hover:text-rose-600">
                    Beranda Publik
                </a>

                @auth
                    <span class="hidden rounded-full bg-rose-100 px-3 py-1 text-xs font-semibold text-rose-700 sm:inline-block">
                        {{ Auth::user()->name }} ({{ Auth::user()->role }})
                    </span>

                    @if (Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="rounded-lg bg-slate-900 px-3 py-1.5 font-medium text-white hover:bg-slate-800">
                            Dashboard Admin
                        </a>
                    @elseif (Auth::user()->role === 'verifikator')
                        <a href="{{ route('verifikator.dashboard') }}" class="rounded-lg bg-slate-900 px-3 py-1.5 font-medium text-white hover:bg-slate-800">
                            Dashboard Verifikator
                        </a>
                    @else
                        <a href="{{ route('mahasiswa.dashboard') }}" class="rounded-lg bg-slate-900 px-3 py-1.5 font-medium text-white hover:bg-slate-800">
                            Dashboard Mahasiswa
                        </a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-lg border border-rose-200 px-3 py-1.5 font-medium text-rose-600 hover:bg-rose-50">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="rounded-xl bg-rose-500 px-4 py-2 font-semibold text-white shadow-sm hover:bg-rose-600">
                        Masuk
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-6xl px-4 py-8">
        @yield('content')
    </main>
</body>
</html>