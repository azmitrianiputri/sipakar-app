@extends('layouts.app')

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
@endsection