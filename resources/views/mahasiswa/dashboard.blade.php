@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')

@section('content')
    <div class="rounded-3xl border border-rose-100 bg-white p-7 shadow-sm">
        <span class="rounded-full bg-rose-100 px-3 py-1 text-xs font-semibold text-rose-700">Peran: Mahasiswa</span>
        <h1 class="mt-3 text-2xl font-bold text-slate-900">Dashboard Mahasiswa</h1>
        <p class="mt-1 text-sm text-slate-600">
            Halo, {{ Auth::user()->name }} (NIM: {{ Auth::user()->nim ?? '-' }}). Di sini nantinya akan ada pengajuan prestasi, unggah karya, dan pemantauan status verifikasi.
        </p>
    </div>
@endsection