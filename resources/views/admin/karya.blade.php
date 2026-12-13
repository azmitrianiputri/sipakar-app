@extends('layouts.app')

@section('title', 'Data Karya')
@section('breadcrumb', 'Master & Arsip')
@section('page_title', 'Data Karya')

@section('content')
<div x-data="{ 
        openAddModal: {{ $errors->any() && !old('_method') ? 'true' : 'false' }}, 
        openEditModal: false,
        openDetailModal: false,
        detailData: {},
        editData: { 
            id: '', user_id: '', kategori_karya_id: '', judul_karya: '', 
            sumber_karya: '', tahun_pembuatan: '', tautan_proyek: '', 
            deskripsi: '', status: 'menunggu', file_url: '', thumb_url: '' 
        } 
    }" class="space-y-6 mt-10">

    {{-- Baris Ringkasan Statistik & Tombol Tambah --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-3 sm:gap-4 bg-white/80 backdrop-blur-md px-4 py-2.5 rounded-2xl border border-white/80 shadow-xs text-xs">
            <div>
                <span class="text-slate-400">Total:</span>
                <span class="font-bold text-slate-800 ml-1">{{ $totalKarya }}</span>
            </div>
            <span class="text-slate-200">|</span>
            <div>
                <span class="text-slate-400">Disetujui:</span>
                <span class="font-bold text-emerald-600 ml-1">{{ $karyaDisetujui }}</span>
            </div>
            <span class="text-slate-200">|</span>
            <div>
                <span class="text-slate-400">Menunggu:</span>
                <span class="font-bold text-amber-500 ml-1">{{ $karyaMenunggu }}</span>
            </div>
            <span class="text-slate-200">|</span>
            <div>
                <span class="text-slate-400">Ditolak:</span>
                <span class="font-bold text-rose-500 ml-1">{{ $karyaDitolak }}</span>
            </div>
        </div>

        <button @click="openAddModal = true" 
            class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#5B65DC] hover:bg-[#4B55C8] text-white text-sm font-semibold rounded-xl shadow-md shadow-[#5B65DC]/25 transition cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            <span>Tambah Karya</span>
        </button>
    </div>

    {{-- Alert Sukses --}}
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
            class="flex items-center justify-between px-4 py-3 rounded-2xl bg-emerald-50/90 border border-emerald-200 text-emerald-700 text-sm shadow-xs">
            <div class="flex items-center gap-2.5">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                <span>{{ session('success') }}</span>
            </div>
            <button @click="show = false" class="text-emerald-500 hover:text-emerald-700 font-bold cursor-pointer">&times;</button>
        </div>
    @endif

    {{-- Kartu Utama Tabel Data Karya --}}
    <div class="bg-white/85 backdrop-blur-md rounded-3xl border border-white shadow-sm overflow-hidden">
        
        {{-- Toolbar Pencarian & Filter --}}
        <div class="p-5 sm:p-6 border-b border-slate-100/80 flex flex-col xl:flex-row xl:items-center xl:justify-between gap-4">
            <div class="flex items-center gap-2.5">
                <h2 class="text-base font-bold text-slate-800">Arsip Karya Mahasiswa</h2>
                <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-indigo-50 text-[#5B65DC]">
                    {{ $karyas->total() }} Data
                </span>
            </div>

            <form method="GET" action="{{ route('admin.karya.index') }}" class="flex flex-wrap items-center gap-2.5">
                <div class="relative flex-1 sm:w-56">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0Z"/>
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}" 
                        placeholder="Cari judul, sumber, mahasiswa..." 
                        class="w-full pl-9 pr-3.5 py-2 text-xs bg-slate-50/80 border border-slate-200/80 rounded-xl text-slate-700 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30 focus:border-[#5B65DC] transition">
                </div>

                <select name="kategori" onchange="this.form.submit()"
                    class="px-3 py-2 text-xs bg-slate-50/80 border border-slate-200/80 rounded-xl text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoris as $kat)
                        <option value="{{ $kat->id }}" {{ request('kategori') == $kat->id ? 'selected' : '' }}>{{ $kat->nama }}</option>
                    @endforeach
                </select>

                <select name="tahun" onchange="this.form.submit()"
                    class="px-3 py-2 text-xs bg-slate-50/80 border border-slate-200/80 rounded-xl text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30">
                    <option value="">Semua Tahun</option>
                    @foreach($tahuns as $thn)
                        <option value="{{ $thn }}" {{ request('tahun') == $thn ? 'selected' : '' }}>{{ $thn }}</option>
                    @endforeach
                </select>

                <select name="status" onchange="this.form.submit()"
                    class="px-3 py-2 text-xs bg-slate-50/80 border border-slate-200/80 rounded-xl text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30">
                    <option value="">Semua Status</option>
                    <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>

                @if(request()->hasAny(['search', 'kategori', 'tahun', 'status']) && (request('search') || request('kategori') || request('tahun') || request('status')))
                    <a href="{{ route('admin.karya.index') }}" class="px-2.5 py-2 text-xs font-medium text-slate-500 hover:text-slate-800">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        {{-- Tabel Data --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] uppercase tracking-wider text-slate-400 font-semibold">
                        <th class="py-3.5 px-6">Karya</th>
                        <th class="py-3.5 px-4">Pembuat (Mahasiswa)</th>
                        <th class="py-3.5 px-4">Kategori & Sumber</th>
                        <th class="py-3.5 px-4">Tautan / Berkas</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100/80 text-sm">
                    @forelse($karyas as $item)
                        <tr class="hover:bg-indigo-50/30 transition">
                            {{-- Thumbnail & Judul Karya --}}
                            <td class="py-4 px-6 max-w-xs">
                                <div class="flex items-center gap-3">
                                    @if($item->thumbnail)
                                        <img src="{{ asset('storage/' . $item->thumbnail) }}" alt="Thumbnail" class="w-11 h-11 rounded-xl object-cover border border-slate-200/70 shrink-0">
                                    @else
                                        <div class="w-11 h-11 rounded-xl bg-indigo-50 text-[#5B65DC] flex items-center justify-center shrink-0">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Z"/>
                                            </svg>
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <div class="font-semibold text-slate-800 leading-snug line-clamp-1" title="{{ $item->judul_karya }}">
                                            {{ $item->judul_karya }}
                                        </div>
                                        <div class="text-xs text-slate-400">
                                            Tahun {{ $item->tahun_pembuatan ?? '-' }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            {{-- Mahasiswa --}}
                            <td class="py-4 px-4">
                                <div class="font-semibold text-slate-800 leading-snug">{{ $item->mahasiswa->name ?? '-' }}</div>
                                <div class="text-xs text-slate-400 font-mono">{{ $item->mahasiswa->nim ?? '-' }}</div>
                            </td>

                            {{-- Kategori & Sumber Karya --}}
                            <td class="py-4 px-4">
                                <span class="px-2.5 py-0.5 text-xs font-semibold rounded-md bg-indigo-50 text-[#5B65DC]">
                                    {{ $item->kategori->nama ?? '-' }}
                                </span>
                                <div class="text-[11px] text-slate-500 mt-1">{{ $item->sumber_karya ?: '-' }}</div>
                            </td>

                            {{-- Tautan / File --}}
                            <td class="py-4 px-4">
                                <div class="flex items-center gap-2 text-xs">
                                    @if($item->tautan_proyek)
                                        <a href="{{ $item->tautan_proyek }}" target="_blank" class="inline-flex items-center gap-1 px-2 py-1 rounded-lg bg-sky-50 text-sky-600 hover:bg-sky-100 font-medium transition">
                                            <span>Proyek</span>
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                                        </a>
                                    @endif

                                    @if($item->file_karya)
                                        <a href="{{ asset('storage/' . $item->file_karya) }}" target="_blank" class="inline-flex items-center gap-1 px-2 py-1 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 font-medium transition">
                                            <span>File</span>
                                        </a>
                                    @endif

                                    @if(!$item->tautan_proyek && !$item->file_karya)
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </div>
                            </td>

                            {{-- Status --}}
                            <td class="py-4 px-4">
                                @if($item->status === 'disetujui')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold rounded-full bg-emerald-50 text-emerald-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Disetujui
                                    </span>
                                @elseif($item->status === 'ditolak')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold rounded-full bg-rose-50 text-rose-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Ditolak
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold rounded-full bg-amber-50 text-amber-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Menunggu
                                    </span>
                                @endif
                            </td>

                            {{-- Aksi --}}
                            <td class="py-4 px-6 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    {{-- Detail --}}
                                    <button type="button"
                                        @click="detailData = {
                                            mahasiswa: '{{ addslashes($item->mahasiswa->name ?? '-') }}',
                                            nim: '{{ addslashes($item->mahasiswa->nim ?? '-') }}',
                                            kategori: '{{ addslashes($item->kategori->nama ?? '-') }}',
                                            judul_karya: '{{ addslashes($item->judul_karya) }}',
                                            sumber_karya: '{{ addslashes($item->sumber_karya ?? '-') }}',
                                            tahun_pembuatan: '{{ $item->tahun_pembuatan ?? '-' }}',
                                            tautan_proyek: '{{ $item->tautan_proyek ?? '' }}',
                                            deskripsi: `{{ addslashes($item->deskripsi ?? 'Tidak ada deskripsi.') }}`,
                                            status: '{{ $item->status }}',
                                            file_url: '{{ $item->file_karya ? asset('storage/' . $item->file_karya) : '' }}',
                                            thumb_url: '{{ $item->thumbnail ? asset('storage/' . $item->thumbnail) : '' }}'
                                        }; openDetailModal = true"
                                        class="text-xs font-semibold text-slate-600 hover:text-slate-900 px-2 py-1.5 rounded-lg hover:bg-slate-100 transition cursor-pointer">
                                        Detail
                                    </button>

                                    {{-- Edit --}}
                                    <button type="button"
                                        @click="editData = {
                                            id: '{{ $item->id }}',
                                            user_id: '{{ $item->user_id }}',
                                            kategori_karya_id: '{{ $item->kategori_karya_id }}',
                                            judul_karya: '{{ addslashes($item->judul_karya) }}',
                                            sumber_karya: '{{ addslashes($item->sumber_karya ?? '') }}',
                                            tahun_pembuatan: '{{ $item->tahun_pembuatan }}',
                                            tautan_proyek: '{{ $item->tautan_proyek ?? '' }}',
                                            deskripsi: `{{ addslashes($item->deskripsi ?? '') }}`,
                                            status: '{{ $item->status }}',
                                            file_url: '{{ $item->file_karya ? asset('storage/' . $item->file_karya) : '' }}',
                                            thumb_url: '{{ $item->thumbnail ? asset('storage/' . $item->thumbnail) : '' }}'
                                        }; openEditModal = true"
                                        class="text-xs font-semibold text-[#5B65DC] hover:text-[#3E47B8] px-2 py-1.5 rounded-lg hover:bg-indigo-50 transition cursor-pointer">
                                        Edit
                                    </button>

                                    {{-- Hapus --}}
                                    <form action="{{ route('admin.karya.destroy', $item->id) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Hapus data karya {{ addslashes($item->judul_karya) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-rose-500 hover:text-rose-700 px-2 py-1.5 rounded-lg hover:bg-rose-50 transition cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400 text-sm">
                                Belum ada data karya mahasiswa yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($karyas->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $karyas->links() }}
            </div>
        @endif
    </div>

    {{-- ========================================================= --}}
    {{-- MODAL DETAIL KARYA                                        --}}
    {{-- ========================================================= --}}
    <template x-teleport="body">
        <div x-show="openDetailModal" x-cloak x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-xs p-4">
            <div @click.away="openDetailModal = false" class="bg-white rounded-3xl shadow-2xl border border-slate-100 w-full max-w-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/60">
                    <div>
                        <h3 class="text-base font-bold text-slate-800">Detail Karya Mahasiswa</h3>
                        <p class="text-xs text-slate-400" x-text="detailData.kategori"></p>
                    </div>
                    <button @click="openDetailModal = false" class="w-8 h-8 rounded-full flex items-center justify-center text-slate-400 hover:bg-slate-200/60 hover:text-slate-600 transition cursor-pointer">&times;</button>
                </div>

                <div class="p-6 space-y-4 text-sm">
                    <template x-if="detailData.thumb_url">
                        <div class="rounded-2xl overflow-hidden border border-slate-100 bg-slate-50 max-h-48 flex items-center justify-center">
                            <img :src="detailData.thumb_url" alt="Preview Karya" class="w-full h-48 object-cover">
                        </div>
                    </template>

                    <div>
                        <p class="text-xs text-slate-400">Judul Karya</p>
                        <p class="font-bold text-slate-800 text-base" x-text="detailData.judul_karya"></p>
                    </div>

                    <div class="grid grid-cols-2 gap-4 bg-slate-50 p-3.5 rounded-2xl">
                        <div>
                            <p class="text-[11px] text-slate-400">Pembuat</p>
                            <p class="font-semibold text-slate-800 text-xs" x-text="detailData.mahasiswa"></p>
                            <p class="text-[11px] text-slate-400 font-mono" x-text="detailData.nim"></p>
                        </div>
                        <div>
                            <p class="text-[11px] text-slate-400">Kategori & Tahun</p>
                            <p class="font-semibold text-[#5B65DC] text-xs" x-text="detailData.kategori"></p>
                            <p class="text-[11px] text-slate-500" x-text="'Tahun ' + detailData.tahun_pembuatan"></p>
                        </div>
                        <div class="col-span-2">
                            <p class="text-[11px] text-slate-400">Sumber Karya</p>
                            <p class="font-medium text-slate-700 text-xs" x-text="detailData.sumber_karya"></p>
                        </div>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400 mb-1">Deskripsi Karya</p>
                        <p class="text-xs text-slate-600 leading-relaxed whitespace-pre-line" x-text="detailData.deskripsi"></p>
                    </div>

                    <div class="pt-2 flex flex-wrap items-center justify-between gap-2 border-t border-slate-100">
                        <div class="flex items-center gap-2">
                            <template x-if="detailData.tautan_proyek">
                                <a :href="detailData.tautan_proyek" target="_blank"
                                   class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold bg-sky-50 text-sky-600 hover:bg-sky-100 rounded-xl transition">
                                    <span>Buka Tautan Proyek</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                                </a>
                            </template>
                            <template x-if="detailData.file_url">
                                <a :href="detailData.file_url" target="_blank"
                                   class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold bg-indigo-50 text-[#5B65DC] hover:bg-indigo-100 rounded-xl transition">
                                    <span>Unduh File</span>
                                </a>
                            </template>
                        </div>

                        <button type="button" @click="openDetailModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl cursor-pointer">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </template>

    {{-- ========================================================= --}}
    {{-- MODAL FORM TAMBAH KARYA                                   --}}
    {{-- ========================================================= --}}
    <template x-teleport="body">
        <div x-show="openAddModal" x-cloak x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-xs p-4">
            <div @click.away="openAddModal = false" class="bg-white rounded-3xl shadow-2xl border border-slate-100 w-full max-w-2xl max-h-[90vh] flex flex-col overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/60 shrink-0">
                    <div>
                        <h3 class="text-base font-bold text-slate-800">Tambah Data Karya</h3>
                        <p class="text-xs text-slate-400">Input karya aplikasi, publikasi, desain, atau inovasi mahasiswa</p>
                    </div>
                    <button @click="openAddModal = false" class="w-8 h-8 rounded-full flex items-center justify-center text-slate-400 hover:bg-slate-200/60 hover:text-slate-600 transition cursor-pointer">&times;</button>
                </div>

                <form action="{{ route('admin.karya.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4 overflow-y-auto">
                    @csrf
                    @if($errors->any())
                        <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-600">
                            <ul class="list-disc list-inside space-y-0.5">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Mahasiswa <span class="text-rose-500">*</span></label>
                            <select name="user_id" required class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30">
                                <option value="">-- Pilih Mahasiswa --</option>
                                @foreach($mahasiswas as $mhs)
                                    <option value="{{ $mhs->id }}" {{ old('user_id') == $mhs->id ? 'selected' : '' }}>
                                        {{ $mhs->nim }} - {{ $mhs->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Kategori Karya <span class="text-rose-500">*</span></label>
                            <select name="kategori_karya_id" required class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($kategoris as $kat)
                                    <option value="{{ $kat->id }}" {{ old('kategori_karya_id') == $kat->id ? 'selected' : '' }}>
                                        {{ $kat->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Judul Karya <span class="text-rose-500">*</span></label>
                        <input type="text" name="judul_karya" value="{{ old('judul_karya') }}" required placeholder="Contoh: Aplikasi Mobile Deteksi Dini Penyakit Tanaman Padi"
                            class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Sumber Karya</label>
                            <input type="text" name="sumber_karya" value="{{ old('sumber_karya') }}" placeholder="Contoh: Tugas Akhir, PKM, Lomba GEMASTIK, Proyek Mandiri"
                                class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Tahun Pembuatan</label>
                            <input type="number" name="tahun_pembuatan" value="{{ old('tahun_pembuatan', date('Y')) }}" min="2000" max="2099"
                                class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Tautan Proyek / Demo / Repo (Opsional)</label>
                            <input type="url" name="tautan_proyek" value="{{ old('tautan_proyek') }}" placeholder="https://github.com/... atau https://..."
                                class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Status Verifikasi <span class="text-rose-500">*</span></label>
                            <select name="status" required class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30">
                                <option value="disetujui" selected>Disetujui</option>
                                <option value="menunggu">Menunggu</option>
                                <option value="ditolak">Ditolak</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Thumbnail / Pratinjau Gambar (JPG/PNG/WEBP, Maks. 3MB)</label>
                            <input type="file" name="thumbnail" accept=".jpg,.jpeg,.png,.webp"
                                class="w-full px-3.5 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-[#5B65DC] hover:file:bg-indigo-100">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">File Karya / Dokumentasi (PDF/ZIP/DOC/PPT, Maks. 10MB)</label>
                            <input type="file" name="file_karya" accept=".pdf,.zip,.rar,.doc,.docx,.ppt,.pptx,.jpg,.jpeg,.png"
                                class="w-full px-3.5 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-[#5B65DC] hover:file:bg-indigo-100">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Deskripsi Karya</label>
                        <textarea name="deskripsi" rows="3" placeholder="Jelaskan fitur, teknologi, atau ringkasan karya..."
                            class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30">{{ old('deskripsi') }}</textarea>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex justify-end gap-2.5">
                        <button type="button" @click="openAddModal = false" class="px-4 py-2.5 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2.5 text-xs font-semibold text-white bg-[#5B65DC] hover:bg-[#4B55C8] rounded-xl shadow-sm transition cursor-pointer">
                            Simpan Karya
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </template>

    {{-- ========================================================= --}}
    {{-- MODAL FORM EDIT KARYA                                     --}}
    {{-- ========================================================= --}}
    <template x-teleport="body">
        <div x-show="openEditModal" x-cloak x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-xs p-4">
            <div @click.away="openEditModal = false" class="bg-white rounded-3xl shadow-2xl border border-slate-100 w-full max-w-2xl max-h-[90vh] flex flex-col overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/60 shrink-0">
                    <div>
                        <h3 class="text-base font-bold text-slate-800">Edit Data Karya</h3>
                        <p class="text-xs text-slate-400">Perbarui rincian karya atau status verifikasi</p>
                    </div>
                    <button @click="openEditModal = false" class="w-8 h-8 rounded-full flex items-center justify-center text-slate-400 hover:bg-slate-200/60 hover:text-slate-600 transition cursor-pointer">&times;</button>
                </div>

                <form :action="`/admin/karya/${editData.id}`" method="POST" enctype="multipart/form-data" class="p-6 space-y-4 overflow-y-auto">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Mahasiswa <span class="text-rose-500">*</span></label>
                            <select name="user_id" x-model="editData.user_id" required class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30">
                                @foreach($mahasiswas as $mhs)
                                    <option value="{{ $mhs->id }}">{{ $mhs->nim }} - {{ $mhs->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Kategori Karya <span class="text-rose-500">*</span></label>
                            <select name="kategori_karya_id" x-model="editData.kategori_karya_id" required class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30">
                                @foreach($kategoris as $kat)
                                    <option value="{{ $kat->id }}">{{ $kat->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Judul Karya <span class="text-rose-500">*</span></label>
                        <input type="text" name="judul_karya" x-model="editData.judul_karya" required
                            class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Sumber Karya</label>
                            <input type="text" name="sumber_karya" x-model="editData.sumber_karya"
                                class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Tahun Pembuatan</label>
                            <input type="number" name="tahun_pembuatan" x-model="editData.tahun_pembuatan" min="2000" max="2099"
                                class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Tautan Proyek / Demo / Repo</label>
                            <input type="url" name="tautan_proyek" x-model="editData.tautan_proyek"
                                class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Status Verifikasi <span class="text-rose-500">*</span></label>
                            <select name="status" x-model="editData.status" required class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30">
                                <option value="disetujui">Disetujui</option>
                                <option value="menunggu">Menunggu</option>
                                <option value="ditolak">Ditolak</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="block text-xs font-semibold text-slate-600">Ganti Thumbnail (Opsional)</label>
                                <template x-if="editData.thumb_url">
                                    <a :href="editData.thumb_url" target="_blank" class="text-[11px] font-semibold text-[#5B65DC] hover:underline">Lihat Gambar</a>
                                </template>
                            </div>
                            <input type="file" name="thumbnail" accept=".jpg,.jpeg,.png,.webp"
                                class="w-full px-3.5 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-[#5B65DC] hover:file:bg-indigo-100">
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="block text-xs font-semibold text-slate-600">Ganti File Karya (Opsional)</label>
                                <template x-if="editData.file_url">
                                    <a :href="editData.file_url" target="_blank" class="text-[11px] font-semibold text-[#5B65DC] hover:underline">Lihat File</a>
                                </template>
                            </div>
                            <input type="file" name="file_karya" accept=".pdf,.zip,.rar,.doc,.docx,.ppt,.pptx,.jpg,.jpeg,.png"
                                class="w-full px-3.5 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-[#5B65DC] hover:file:bg-indigo-100">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Deskripsi Karya</label>
                        <textarea name="deskripsi" x-model="editData.deskripsi" rows="3"
                            class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30"></textarea>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex justify-end gap-2.5">
                        <button type="button" @click="openEditModal = false" class="px-4 py-2.5 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2.5 text-xs font-semibold text-white bg-[#5B65DC] hover:bg-[#4B55C8] rounded-xl shadow-sm transition cursor-pointer">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </template>

</div>
@endsection