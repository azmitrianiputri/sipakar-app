@extends('layouts.app')

@section('title', 'Repository Portofolio')
@section('breadcrumb', 'Portofolio Mahasiswa')
@section('page_title', 'Repository Prestasi & Karya')

@section('content')
<div x-data="{
        openDetailModal: false,
        detail: {}
    }" class="space-y-6 mt-10">

    {{-- Header Kartu Identitas Portofolio Mahasiswa --}}
    <div class="bg-white/85 backdrop-blur-md rounded-3xl border border-white shadow-sm p-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-[#5B65DC] to-indigo-400 text-white font-bold text-xl flex items-center justify-center shadow-sm shrink-0">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-lg font-bold text-slate-800">{{ $user->name }}</h2>
                    @if($user->nim)
                        <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-full bg-indigo-50 text-[#5B65DC]">
                            NIM {{ $user->nim }}
                        </span>
                    @endif
                    @if($user->angkatan)
                        <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-full bg-slate-100 text-slate-600">
                            Angkatan {{ $user->angkatan }}
                        </span>
                    @endif
                </div>
                <p class="text-xs text-slate-500 mt-1">
                    Arsip resmi prestasi dan karya terverifikasi yang tercatat pada sistem SIPAKAR.
                </p>
            </div>
        </div>

        {{-- Statistik Ringkas + Tombol Cetak Portofolio --}}
        <div class="flex flex-wrap items-center gap-3">
            <div class="flex items-center gap-4 bg-slate-50/90 border border-slate-100 px-4 py-2.5 rounded-2xl text-xs">
                <div>
                    <span class="text-slate-400">Prestasi Sah:</span>
                    <span class="font-bold text-slate-800 ml-1">{{ $totalPrestasiSah }}</span>
                </div>
                <span class="text-slate-200">|</span>
                <div>
                    <span class="text-slate-400">Karya Sah:</span>
                    <span class="font-bold text-sky-600 ml-1">{{ $totalKaryaSah }}</span>
                </div>
                <span class="text-slate-200">|</span>
                <div>
                    <span class="text-slate-400">Akumulasi Poin:</span>
                    <span class="font-bold text-amber-600 ml-1">{{ number_format($totalPoinSah) }} Poin</span>
                </div>
            </div>

            <button type="button" onclick="window.print()"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-[#5B65DC] hover:bg-[#4B55C8] text-white text-xs font-semibold shadow-sm transition cursor-pointer print:hidden">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z"/>
                </svg>
                <span>Cetak Portofolio</span>
            </button>
        </div>
    </div>

    {{-- Toolbar Filter Repository --}}
    <div class="bg-white/85 backdrop-blur-md rounded-3xl border border-white shadow-sm p-4 sm:p-5 flex flex-col md:flex-row md:items-center md:justify-between gap-3 print:hidden">
        {{-- Tab Cepat Jenis --}}
        <div class="inline-flex items-center gap-1.5 bg-slate-100/80 p-1 rounded-2xl w-fit">
            <a href="{{ route('mahasiswa.repository.index', array_filter(['search' => request('search'), 'tahun' => request('tahun')])) }}"
                class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition {{ !request('jenis') ? 'bg-white text-[#5B65DC] shadow-xs' : 'text-slate-500 hover:text-slate-800' }}">
                Semua ({{ $totalPrestasiSah + $totalKaryaSah }})
            </a>
            <a href="{{ route('mahasiswa.repository.index', array_filter(['jenis' => 'prestasi', 'search' => request('search'), 'tahun' => request('tahun')])) }}"
                class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition {{ request('jenis') === 'prestasi' ? 'bg-white text-[#5B65DC] shadow-xs' : 'text-slate-500 hover:text-slate-800' }}">
                Prestasi ({{ $totalPrestasiSah }})
            </a>
            <a href="{{ route('mahasiswa.repository.index', array_filter(['jenis' => 'karya', 'search' => request('search'), 'tahun' => request('tahun')])) }}"
                class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition {{ request('jenis') === 'karya' ? 'bg-white text-sky-600 shadow-xs' : 'text-slate-500 hover:text-slate-800' }}">
                Karya ({{ $totalKaryaSah }})
            </a>
        </div>

        {{-- Pencarian & Filter Tahun --}}
        <form method="GET" action="{{ route('mahasiswa.repository.index') }}" class="flex flex-wrap items-center gap-2.5">
            @if(request('jenis'))
                <input type="hidden" name="jenis" value="{{ request('jenis') }}">
            @endif

            <div class="relative flex-1 sm:w-64">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0Z"/>
                </svg>
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari di repository..."
                    class="w-full pl-9 pr-3.5 py-2 text-xs bg-slate-50/80 border border-slate-200/80 rounded-xl text-slate-700 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30 focus:border-[#5B65DC] transition">
            </div>

            <select name="tahun" onchange="this.form.submit()"
                class="px-3 py-2 text-xs bg-slate-50/80 border border-slate-200/80 rounded-xl text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30">
                <option value="">Semua Tahun</option>
                @foreach($daftarTahun as $thn)
                    <option value="{{ $thn }}" {{ request('tahun') == $thn ? 'selected' : '' }}>{{ $thn }}</option>
                @endforeach
            </select>

            @if(request('search') || request('tahun') || request('jenis'))
                <a href="{{ route('mahasiswa.repository.index') }}" class="px-2.5 py-2 text-xs font-medium text-slate-500 hover:text-slate-800">
                    Reset
                </a>
            @endif
        </form>
    </div>

    {{-- Grid Kartu Showcase Repository --}}
    @if($items->isEmpty())
        <div class="bg-white/85 backdrop-blur-md rounded-3xl border border-white shadow-sm p-12 text-center space-y-3">
            <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-[#5B65DC] flex items-center justify-center mx-auto">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/>
                </svg>
            </div>
            <h3 class="text-base font-bold text-slate-800">Belum Ada Item di Repository</h3>
            <p class="text-xs text-slate-500 max-w-md mx-auto">
                Repository menampilkan prestasi dan karya milikmu yang sudah berstatus <span class="font-semibold text-emerald-600">Disetujui</span> oleh verifikator.
            </p>
            <div class="pt-2 flex items-center justify-center gap-2">
                <a href="{{ route('mahasiswa.prestasi.index', ['tambah' => 1]) }}" class="px-4 py-2 rounded-xl bg-[#5B65DC] text-white text-xs font-semibold hover:bg-[#4B55C8] transition">
                    + Ajukan Prestasi
                </a>
                <a href="{{ route('mahasiswa.karya.index', ['tambah' => 1]) }}" class="px-4 py-2 rounded-xl bg-sky-50 text-sky-600 text-xs font-semibold hover:bg-sky-100 transition">
                    + Ajukan Karya
                </a>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($items as $item)
                @php
                    $isImage = $item['file_url'] && preg_match('/\.(jpg|jpeg|png|webp)$/i', $item['file_url']);
                @endphp
                <div class="bg-white/90 backdrop-blur-md rounded-3xl border border-white shadow-sm hover:shadow-md transition overflow-hidden flex flex-col">

                    {{-- Thumbnail / Banner Atas Kartu --}}
                    <div class="relative h-40 bg-slate-100 overflow-hidden flex items-center justify-center">
                        @if($isImage)
                            <img src="{{ $item['file_url'] }}" alt="{{ $item['judul'] }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center {{ $item['tipe'] === 'prestasi' ? 'bg-gradient-to-br from-indigo-50 via-purple-50 to-indigo-100/70 text-[#5B65DC]' : 'bg-gradient-to-br from-sky-50 via-cyan-50 to-sky-100/70 text-sky-600' }}">
                                @if($item['tipe'] === 'prestasi')
                                    <svg class="w-10 h-10 opacity-80" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 0 1-.982-3.172M9.497 14.25a7.454 7.454 0 0 0 .981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 0 0 7.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 0 0 2.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 0 1 2.916.52 6.003 6.003 0 0 1-5.395 4.972m0 0a6.726 6.726 0 0 1-2.749 1.35m0 0a6.772 6.772 0 0 1-3.044 0"/>
                                    </svg>
                                @else
                                    <svg class="w-10 h-10 opacity-80" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75 22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3-4.5 16.5"/>
                                    </svg>
                                @endif
                                <span class="text-[11px] font-semibold mt-1.5 opacity-80">
                                    {{ $item['file_url'] ? 'Dokumen / Berkas Terlampir' : 'Portofolio Digital' }}
                                </span>
                            </div>
                        @endif

                        {{-- Badge Tipe (Prestasi / Karya) --}}
                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider shadow-xs {{ $item['tipe'] === 'prestasi' ? 'bg-[#5B65DC] text-white' : 'bg-sky-600 text-white' }}">
                            {{ $item['tipe'] }}
                        </span>

                        {{-- Badge Tahun --}}
                        <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-[11px] font-bold bg-white/90 text-slate-700 backdrop-blur-xs shadow-xs">
                            {{ $item['tahun'] }}
                        </span>
                    </div>

                    {{-- Konten Kartu --}}
                    <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                        <div>
                            <div class="flex items-center justify-between gap-2 text-[11px] font-semibold">
                                <span class="{{ $item['tipe'] === 'prestasi' ? 'text-[#5B65DC]' : 'text-sky-600' }}">
                                    {{ $item['badge_utama'] }}
                                </span>
                                @if(!is_null($item['poin']))
                                    <span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-600 font-bold">
                                        +{{ $item['poin'] }} Poin
                                    </span>
                                @endif
                            </div>

                            <h3 class="font-bold text-slate-800 text-sm leading-snug mt-1.5 line-clamp-2" title="{{ $item['judul'] }}">
                                {{ $item['judul'] }}
                            </h3>

                            <p class="text-[11px] text-slate-400 mt-1 line-clamp-1">
                                {{ $item['sub_info'] }} • {{ $item['badge_kedua'] }}
                            </p>

                            <p class="text-xs text-slate-600 mt-2.5 line-clamp-2 leading-relaxed">
                                {{ $item['deskripsi'] }}
                            </p>
                        </div>

                        {{-- Footer Tombol Kartu --}}
                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2 print:hidden">
                            <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-600">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Terverifikasi
                            </span>

                            <div class="flex items-center gap-1.5">
                                @if($item['link_url'])
                                    <a href="{{ $item['link_url'] }}" target="_blank"
                                        class="px-3 py-1.5 text-xs font-semibold text-sky-600 bg-sky-50 hover:bg-sky-100 rounded-xl transition">
                                        Tautan
                                    </a>
                                @endif

                                <button type="button"
                                    @click="detail = {{ \Illuminate\Support\Js::from($item) }}; openDetailModal = true"
                                    class="px-3.5 py-1.5 text-xs font-semibold text-[#5B65DC] bg-indigo-50 hover:bg-indigo-100 rounded-xl transition cursor-pointer">
                                    Lihat Detail
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            @endforeach
        </div>
    @endif

    {{-- MODAL DETAIL REPOSITORY (DENGAN PREVIEW FOTO / PDF) --}}
    <template x-teleport="body">
        <div x-show="openDetailModal" x-cloak x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
            <div @click.away="openDetailModal = false" class="bg-white rounded-3xl shadow-2xl border border-slate-100 w-full max-w-3xl overflow-hidden max-h-[90vh] flex flex-col">

                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/60 shrink-0">
                    <div class="flex items-center gap-2.5">
                        <span class="px-2.5 py-0.5 text-[10px] font-bold uppercase rounded-full text-white"
                            :class="detail.tipe === 'prestasi' ? 'bg-[#5B65DC]' : 'bg-sky-600'"
                            x-text="detail.tipe">
                        </span>
                        <h3 class="text-base font-bold text-slate-800">Detail Portofolio</h3>
                    </div>
                    <button @click="openDetailModal = false" class="w-8 h-8 rounded-full flex items-center justify-center text-slate-400 hover:bg-slate-200/60 hover:text-slate-600 transition cursor-pointer">&times;</button>
                </div>

                <div class="p-6 overflow-y-auto grid grid-cols-1 md:grid-cols-12 gap-6">
                    {{-- Kolom Kiri: Preview Foto / PDF --}}
                    <div class="md:col-span-5 flex flex-col">
                        <div class="relative rounded-2xl border border-slate-200/80 bg-slate-50 overflow-hidden aspect-[4/3] md:aspect-auto md:h-full min-h-[220px] flex items-center justify-center">
                            <template x-if="detail.file_url">
                                <div class="w-full h-full flex items-center justify-center">
                                    <template x-if="/\.(jpg|jpeg|png|webp)$/i.test(detail.file_url)">
                                        <a :href="detail.file_url" target="_blank" class="w-full h-full block group relative" title="Klik untuk memperbesar">
                                            <img :src="detail.file_url" :alt="detail.judul" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                            <span class="absolute bottom-2.5 right-2.5 px-2.5 py-1 rounded-lg bg-slate-900/75 text-white text-[10px] font-semibold backdrop-blur-xs">
                                                Perbesar Foto
                                            </span>
                                        </a>
                                    </template>

                                    <template x-if="/\.pdf$/i.test(detail.file_url)">
                                        <div class="w-full h-full relative">
                                            <iframe :src="detail.file_url + '#toolbar=0'" class="w-full h-full min-h-[240px] border-0"></iframe>
                                            <a :href="detail.file_url" target="_blank"
                                                class="absolute bottom-2.5 right-2.5 px-2.5 py-1 rounded-lg bg-[#5B65DC] text-white text-[10px] font-semibold shadow-sm hover:bg-[#4B55C8]">
                                                Buka PDF Penuh
                                            </a>
                                        </div>
                                    </template>

                                    <template x-if="/\.zip$/i.test(detail.file_url)">
                                        <div class="text-center p-5">
                                            <p class="text-xs font-bold text-slate-700">Arsip Proyek (.ZIP)</p>
                                            <a :href="detail.file_url" target="_blank" class="inline-block mt-2 px-3 py-1.5 rounded-xl bg-[#5B65DC] text-white text-[11px] font-semibold">
                                                Unduh File ZIP
                                            </a>
                                        </div>
                                    </template>
                                </div>
                            </template>

                            <template x-if="!detail.file_url">
                                <div class="text-center p-4 text-slate-400">
                                    <p class="text-xs">Portofolio berbasis tautan proyek</p>
                                </div>
                            </template>
                        </div>
                    </div>

                    {{-- Kolom Kanan: Rincian Portofolio --}}
                    <div class="md:col-span-7 space-y-4 text-xs">
                        <div>
                            <p class="text-[11px] font-semibold text-[#5B65DC]" x-text="detail.kategori"></p>
                            <h4 class="font-bold text-slate-800 text-base leading-snug mt-0.5" x-text="detail.judul"></h4>
                        </div>

                        <div class="grid grid-cols-2 gap-3 bg-slate-50 p-3.5 rounded-2xl border border-slate-100">
                            <div>
                                <p class="text-slate-400" x-text="detail.tipe === 'prestasi' ? 'Penyelenggara' : 'Sumber / Konteks'"></p>
                                <p class="font-semibold text-slate-700 mt-0.5" x-text="detail.sub_info"></p>
                            </div>
                            <div>
                                <p class="text-slate-400">Capaian / Kategori</p>
                                <p class="font-semibold text-slate-700 mt-0.5" x-text="detail.badge_utama"></p>
                            </div>
                            <div>
                                <p class="text-slate-400">Tahun</p>
                                <p class="font-semibold text-slate-700 mt-0.5" x-text="detail.tahun"></p>
                            </div>
                            <div>
                                <p class="text-slate-400">Status</p>
                                <p class="font-bold text-emerald-600 mt-0.5" x-text="detail.poin !== null ? 'Terverifikasi (+' + detail.poin + ' Poin)' : 'Terverifikasi'"></p>
                            </div>
                        </div>

                        <div>
                            <p class="text-slate-400 mb-1">Deskripsi</p>
                            <p class="text-slate-600 leading-relaxed whitespace-pre-line bg-slate-50/60 p-3 rounded-xl border border-slate-100" x-text="detail.deskripsi"></p>
                        </div>
                    </div>
                </div>

                <div class="px-6 py-3.5 border-t border-slate-100 bg-slate-50/60 flex items-center justify-end gap-2 shrink-0">
                    <template x-if="detail.link_url">
                        <a :href="detail.link_url" target="_blank" class="px-4 py-2 text-xs font-semibold bg-sky-50 text-sky-600 hover:bg-sky-100 rounded-xl transition">
                            Buka Tautan Proyek
                        </a>
                    </template>
                    <template x-if="detail.file_url">
                        <a :href="detail.file_url" target="_blank" class="px-4 py-2 text-xs font-semibold bg-indigo-50 text-[#5B65DC] hover:bg-indigo-100 rounded-xl transition">
                            Unduh / Buka Berkas
                        </a>
                    </template>
                    <button type="button" @click="openDetailModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 bg-white border border-slate-200 hover:bg-slate-100 rounded-xl cursor-pointer">
                        Tutup
                    </button>
                </div>

            </div>
        </div>
    </template>

</div>
@endsection