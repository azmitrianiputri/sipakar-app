@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="rounded-3xl border border-rose-100 bg-white p-7 shadow-sm">
        <span class="rounded-full bg-rose-100 px-3 py-1 text-xs font-semibold text-rose-700">Peran: Admin</span>
        <h1 class="mt-3 text-2xl font-bold text-slate-900">Dashboard Admin Prodi</h1>
        <p class="mt-1 text-sm text-slate-600">
            Halo, {{ Auth::user()->name }}. Di sini nantinya akan ada pengelolaan pengguna/mahasiswa, kategori prestasi &amp; karya, serta laporan rekap prodi.
        </p>
    </div>
@endsection