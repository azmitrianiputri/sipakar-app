<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sign In - SIPAKAR APP</title>

    {{-- Google Font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .bg-custom {
            background-image: url("{{ asset('images/bg-login.jpeg') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
    </style>
</head>
<body class="bg-custom min-h-screen md:h-screen md:overflow-hidden flex flex-col justify-between p-6 md:p-10 text-slate-800 antialiased">
    
    {{-- Top Navigation: < Home page  --}}
    <div class="w-full max-w-7xl mx-auto">
        <a href="{{ route('beranda') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-700 hover:text-slate-900 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Home page
        </a>
    </div>

    {{-- Main Content (Logo + Card) --}}
    <div class="flex flex-col items-center justify-between my-auto w-full">
        
        {{-- logo brand di atas card --}}
        <div class="flex items-center gap-2.5 mb-6">
            <svg class="w-7 h-7 text-slate-800" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" /></svg>
            <span class="text-lg font-bold tracking-wider text-slate-800 uppercase">SIPAKAR</span>
        </div>

        {{-- Login Card --}}
        <div class="w-full max-w-[430px] bg-white rounded-2xl shadow-[0_20px_50px_rgba(30,58,138,0.12)] p-8 sm:p-10">

            {{-- header card --}}
            <div class="text-center mb-8">
                <h1 class="text-2xl font-bold text-slate-900 mb-2">Welcome Back!</h1>
                <p class="text-xs sm:text-sm text-slate-400">We missed you! Please enter your details.</p>
            </div>

            {{-- form login --}}
            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <!-- Input Email -->
                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Enter your Email" required autofocus class="w-full px-4 py-3 text-sm rounded-xl border border-slate-200 text-slate-800 placeholder-slate-300 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Input Password dengan Show/Hide Toggle -->
                <div x-data="{ show: false }">
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Password</label>
                    <div class="relative">
                        <input :type="show ? 'text' : 'password'" id="password" name="password" placeholder="Enter Password" required class="w-full px-4 py-3 pr-11 text-sm rounded-xl border border-slate-200 text-slate-800 placeholder-slate-300 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition @error('password') border-red-500 @enderror">
                        <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none" aria-label="Toggle password visibility">
                            <!-- Icon Mata Tertutup (Default) -->
                            <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" /></svg>
                            <!-- Icon Mata Terbuka -->
                            <svg x-show="show" style="display: none;" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember me & Forgot password -->
                <div class="flex items-center justify-between pt-0.5">
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-500 transition">Forgot password?</a>
                    @endif
                </div>

                <!-- Tombol Sign In & Google -->
                <div class="pt-2 space-y-3">
                    <button type="submit" class="w-full py-3 px-4 bg-[#5B6EE1] hover:bg-[#4c5ed1] text-white text-sm font-medium rounded-xl shadow-sm transition duration-150 ease-in-out focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Sign in</button>
                </div>
            </form>
        </div>
    </div>

    <div class="h-4"></div>
</body>
</html>

{{-- @extends('layouts.app')

@section('title', 'Masuk • Sistem Informasi Prestasi & Repository Karya')

@section('content')
    <div class="mx-auto max-w-md rounded-3xl border border-rose-100 bg-white p-7 shadow-sm">
        <div class="mb-6 text-center">
            <span class="inline-block rounded-full bg-rose-100 px-3 py-1 text-xs font-semibold text-rose-700">
                Autentikasi Pengguna
            </span>
            <h1 class="mt-2 text-2xl font-bold text-slate-900">Masuk ke Sistem</h1>
            <p class="mt-1 text-xs text-slate-500">Gunakan akun Admin, Verifikator, atau Mahasiswa</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.proses') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="mb-1.5 block text-xs font-semibold text-slate-700">Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    placeholder="nama@upi.edu"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-rose-400 focus:outline-none"
                >
            </div>

            <div>
                <label for="password" class="mb-1.5 block text-xs font-semibold text-slate-700">Password</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    placeholder="••••••••"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-rose-400 focus:outline-none"
                >
            </div>

            <label class="flex items-center gap-2 text-xs text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300 text-rose-500 focus:ring-rose-400">
                Ingat saya
            </label>

            <button
                type="submit"
                class="w-full rounded-xl bg-rose-500 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-rose-600"
            >
                Masuk Sekarang
            </button>
        </form>
    </div>
@endsection --}}