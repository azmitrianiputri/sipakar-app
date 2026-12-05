@extends('layouts.app')

@section('title', 'Beranda • Sistem Informasi Prestasi & Repository Karya')

@section('content')
    <section class="rounded-3xl border border-rose-100 bg-white p-8 shadow-sm">
        <div class="max-w-2xl space-y-4">
            <span class="inline-block rounded-full bg-rose-100 px-3.5 py-1 text-xs font-semibold text-rose-700">
                Portal Publik &amp; Katalog Mahasiswa
            </span>
            <h1 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                Sistem Informasi Prestasi &amp; Repository Karya Mahasiswa
            </h1>
            <p class="text-sm leading-relaxed text-slate-600 sm:text-base">
                Wadah pendokumentasian, verifikasi, dan publikasi prestasi lomba serta karya mahasiswa yang telah disetujui pihak program studi.
            </p>
            <div class="flex flex-wrap gap-3 pt-2">
                @guest
                    <a href="{{ route('login') }}" class="rounded-xl bg-rose-500 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-rose-600">
                        Masuk ke Akun
                    </a>
                @endguest
                <span class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs font-medium text-slate-600">
                    Katalog karya &amp; prestasi terpublikasi akan tampil di sini
                </span>
            </div>
        </div>
    </section>
@endsection