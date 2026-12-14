@extends('layouts.app')

@section('title', 'Data Prestasi')
@section('breadcrumb', 'Master & Arsip')
@section('page_title', 'Data Prestasi')

@section('content')
<div x-data="{ openDetailModal: false, detailData: {} }" class="space-y-6">

    {{-- Baris Ringkasan Statistik --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-3 sm:gap-4 bg-white/80 backdrop-blur-md px-4 py-2.5 rounded-2xl border border-white/80 shadow-xs text-xs">
            <div>
                <span class="text-slate-400">Total:</span>
                <span class="font-bold text-slate-800 ml-1">{{ $totalPrestasi }}</span>
            </div>
            <span class="text-slate-200">|</span>
            <div>
                <span class="text-slate-400">Disetujui:</span>
                <span class="font-bold text-emerald-600 ml-1">{{ $prestasiDisetujui }}</span>
            </div>
            <span class="text-slate-200">|</span>
            <div>
                <span class="text-slate-400">Menunggu:</span>
                <span class="font-bold text-amber-500 ml-1">{{ $prestasiMenunggu }}</span>
            </div>
            <span class="text-slate-200">|</span>
            <div>
                <span class="text-slate-400">Ditolak:</span>
                <span class="font-bold text-rose-500 ml-1">{{ $prestasiDitolak }}</span>
            </div>
        </div>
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

    {{-- Kartu Utama Tabel Data Prestasi --}}
    <div class="bg-white/85 backdrop-blur-md rounded-3xl border border-white shadow-sm overflow-hidden">
        
        {{-- Toolbar Pencarian & Filter --}}
        <div class="p-5 sm:p-6 border-b border-slate-100/80 flex flex-col xl:flex-row xl:items-center xl:justify-between gap-4">
            <div class="flex items-center gap-2.5">
                <h2 class="text-base font-bold text-slate-800">Arsip Data Prestasi</h2>
                <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-indigo-50 text-[#5B65DC]">
                    {{ $prestasis->total() }} Data
                </span>
            </div>

            <form method="GET" action="{{ route('admin.prestasi.index') }}" class="flex flex-wrap items-center gap-2.5">
                <div class="relative flex-1 sm:w-56">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0Z"/>
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}" 
                        placeholder="Cari prestasi, mahasiswa..." 
                        class="w-full pl-9 pr-3.5 py-2 text-xs bg-slate-50/80 border border-slate-200/80 rounded-xl text-slate-700 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30 focus:border-[#5B65DC] transition">
                </div>

                <select name="kategori" onchange="this.form.submit()"
                    class="px-3 py-2 text-xs bg-slate-50/80 border border-slate-200/80 rounded-xl text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoris as $kat)
                        <option value="{{ $kat->id }}" {{ request('kategori') == $kat->id ? 'selected' : '' }}>{{ $kat->nama }}</option>
                    @endforeach
                </select>

                <select name="tingkat" onchange="this.form.submit()"
                    class="px-3 py-2 text-xs bg-slate-50/80 border border-slate-200/80 rounded-xl text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30">
                    <option value="">Semua Tingkat</option>
                    @foreach(['Internasional', 'Nasional', 'Regional / Provinsi', 'Universitas / Lokal'] as $tkt)
                        <option value="{{ $tkt }}" {{ request('tingkat') == $tkt ? 'selected' : '' }}>{{ $tkt }}</option>
                    @endforeach
                </select>

                <select name="status" onchange="this.form.submit()"
                    class="px-3 py-2 text-xs bg-slate-50/80 border border-slate-200/80 rounded-xl text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30">
                    <option value="">Semua Status</option>
                    <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>

                @if(request('search') || request('kategori') || request('tingkat') || request('status'))
                    <a href="{{ route('admin.prestasi.index') }}" class="px-2.5 py-2 text-xs font-medium text-slate-500 hover:text-slate-800">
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
                        <th class="py-3.5 px-6">Mahasiswa</th>
                        <th class="py-3.5 px-4">Prestasi & Kategori</th>
                        <th class="py-3.5 px-4">Tingkat & Capaian</th>
                        <th class="py-3.5 px-4">Tahun / Poin</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-10 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100/80 text-sm">
                    @forelse($prestasis as $item)
                        <tr class="hover:bg-indigo-50/30 transition">
                            <td class="py-4 px-6">
                                <div class="font-semibold text-slate-800 leading-snug">{{ $item->mahasiswa->name ?? '-' }}</div>
                                <div class="text-xs text-slate-400 font-mono">{{ $item->mahasiswa->nim ?? '-' }}</div>
                            </td>

                            <td class="py-4 px-4 max-w-xs">
                                <div class="font-semibold text-slate-800 leading-snug line-clamp-1" title="{{ $item->nama_prestasi }}">
                                    {{ $item->nama_prestasi }}
                                </div>
                                <div class="text-xs text-slate-400">
                                    {{ $item->kategori->nama ?? '-' }} • {{ $item->penyelenggara }}
                                </div>
                            </td>

                            <td class="py-4 px-4">
                                <span class="px-2.5 py-0.5 text-xs font-semibold rounded-md bg-indigo-50 text-[#5B65DC]">
                                    {{ $item->peringkat }}
                                </span>
                                <div class="text-[11px] text-slate-500 mt-1 pl-3">{{ $item->tingkat }}</div>
                            </td>

                            <td class="py-4 px-4">
                                <div class="text-xs font-semibold text-slate-700">{{ $item->tahun ?? '-' }}</div>
                                <div class="text-[11px] text-amber-600 font-medium">+{{ $item->poin }} Poin</div>
                            </td>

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

                            <td class="py-4 px-6 text-center">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button"
                                        @click="detailData = {
                                            mahasiswa: '{{ addslashes($item->mahasiswa->name ?? '-') }}',
                                            nim: '{{ addslashes($item->mahasiswa->nim ?? '-') }}',
                                            kategori: '{{ addslashes($item->kategori->nama ?? '-') }}',
                                            nama_prestasi: '{{ addslashes($item->nama_prestasi) }}',
                                            penyelenggara: '{{ addslashes($item->penyelenggara) }}',
                                            tingkat: '{{ addslashes($item->tingkat) }}',
                                            peringkat: '{{ addslashes($item->peringkat) }}',
                                            poin: '{{ $item->poin }}',
                                            tanggal_kegiatan: '{{ $item->tanggal_kegiatan ? $item->tanggal_kegiatan->format('d M Y') : '-' }}',
                                            tahun: '{{ $item->tahun ?? '-' }}',
                                            deskripsi: `{{ addslashes($item->deskripsi ?? 'Tidak ada deskripsi.') }}`,
                                            status: '{{ $item->status }}',
                                            file_url: '{{ $item->file_bukti ? asset('storage/' . $item->file_bukti) : '' }}'
                                        }; openDetailModal = true"
                                        class="text-xs font-semibold text-[#5B65DC] hover:text-[#3E47B8] px-2.5 py-1.5 rounded-lg hover:bg-indigo-50 transition cursor-pointer">
                                        Detail
                                    </button>

                                    <form action="{{ route('admin.prestasi.destroy', $item->id) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Hapus data prestasi {{ addslashes($item->nama_prestasi) }}?')">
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
                                Belum ada data prestasi yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($prestasis->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $prestasis->links() }}
            </div>
        @endif
    </div>

    {{-- MODAL DETAIL PRESTASI --}}
    <template x-teleport="body">
        <div x-show="openDetailModal" x-cloak x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-xs p-4">
            <div @click.away="openDetailModal = false" class="bg-white rounded-3xl shadow-2xl border border-slate-100 w-full max-w-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/60">
                    <div>
                        <h3 class="text-base font-bold text-slate-800">Detail Prestasi Mahasiswa</h3>
                        <p class="text-xs text-slate-400" x-text="detailData.kategori"></p>
                    </div>
                    <button @click="openDetailModal = false" class="w-8 h-8 rounded-full flex items-center justify-center text-slate-400 hover:bg-slate-200/60 hover:text-slate-600 transition cursor-pointer">&times;</button>
                </div>

                <div class="p-6 space-y-4 text-sm">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs text-slate-400">Nama Prestasi</p>
                            <p class="font-bold text-slate-800 text-base" x-text="detailData.nama_prestasi"></p>
                        </div>
                        <span class="px-2.5 py-1 text-xs font-semibold rounded-full capitalize shrink-0"
                            :class="{
                                'bg-emerald-50 text-emerald-600': detailData.status === 'disetujui',
                                'bg-rose-50 text-rose-600': detailData.status === 'ditolak',
                                'bg-amber-50 text-amber-600': detailData.status === 'menunggu'
                            }"
                            x-text="detailData.status">
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-4 bg-slate-50 p-3.5 rounded-2xl">
                        <div>
                            <p class="text-[11px] text-slate-400">Mahasiswa</p>
                            <p class="font-semibold text-slate-800 text-xs" x-text="detailData.mahasiswa"></p>
                            <p class="text-[11px] text-slate-400 font-mono" x-text="detailData.nim"></p>
                        </div>
                        <div>
                            <p class="text-[11px] text-slate-400">Capaian & Tingkat</p>
                            <p class="font-semibold text-[#5B65DC] text-xs" x-text="detailData.peringkat"></p>
                            <p class="text-[11px] text-slate-500" x-text="detailData.tingkat"></p>
                        </div>
                        <div>
                            <p class="text-[11px] text-slate-400">Penyelenggara</p>
                            <p class="font-medium text-slate-700 text-xs" x-text="detailData.penyelenggara"></p>
                        </div>
                        <div>
                            <p class="text-[11px] text-slate-400">Tanggal / Tahun / Poin</p>
                            <p class="font-medium text-slate-700 text-xs">
                                <span x-text="detailData.tanggal_kegiatan"></span> (<span x-text="detailData.tahun"></span>) • <span class="text-amber-600 font-bold" x-text="detailData.poin + ' Poin'"></span>
                            </p>
                        </div>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400 mb-1">Deskripsi</p>
                        <p class="text-xs text-slate-600 leading-relaxed whitespace-pre-line" x-text="detailData.deskripsi"></p>
                    </div>

                    <div class="pt-2 flex items-center justify-between border-t border-slate-100">
                        <template x-if="detailData.file_url">
                            <a :href="detailData.file_url" target="_blank"
                               class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold bg-indigo-50 text-[#5B65DC] hover:bg-indigo-100 rounded-xl transition">
                                <span>Lihat Sertifikat / Bukti</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                            </a>
                        </template>
                        <template x-if="!detailData.file_url">
                            <span class="text-xs text-slate-400 italic">Tidak ada file bukti terlampir</span>
                        </template>

                        <button type="button" @click="openDetailModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl cursor-pointer">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </template>

</div>
@endsection