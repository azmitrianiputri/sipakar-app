@extends('layouts.app')

@section('title', 'Monitoring Pengajuan')
@section('breadcrumb', 'Master & Arsip')
@section('page_title', 'Monitoring Pengajuan')

@section('content')
<div x-data="{ 
        tab: 'prestasi',
        openModal: false,
        item: {}
    }" class="space-y-6 mt-10">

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

    {{-- Header Ringkasan & Switch Tab --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="inline-flex p-1 bg-white/80 backdrop-blur-md rounded-2xl border border-white shadow-xs">
            <button @click="tab = 'prestasi'"
                :class="tab === 'prestasi' ? 'bg-[#5B65DC] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                class="px-4 py-2 rounded-xl text-xs font-semibold transition cursor-pointer flex items-center gap-2">
                <span>Pengajuan Prestasi</span>
                <span class="px-2 py-0.5 rounded-full text-[11px]"
                    :class="tab === 'prestasi' ? 'bg-white/20 text-white' : 'bg-amber-100 text-amber-700'">
                    {{ $pengajuanPrestasi->count() }}
                </span>
            </button>

            <button @click="tab = 'karya'"
                :class="tab === 'karya' ? 'bg-[#5B65DC] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                class="px-4 py-2 rounded-xl text-xs font-semibold transition cursor-pointer flex items-center gap-2">
                <span>Pengajuan Karya</span>
                <span class="px-2 py-0.5 rounded-full text-[11px]"
                    :class="tab === 'karya' ? 'bg-white/20 text-white' : 'bg-amber-100 text-amber-700'">
                    {{ $pengajuanKarya->count() }}
                </span>
            </button>
        </div>

        <div class="text-xs text-slate-500 bg-white/70 px-4 py-2 rounded-xl border border-white">
            Menampilkan antrean pengajuan berstatus <span class="font-semibold text-amber-600">Menunggu Verifikasi</span>
        </div>
    </div>

    {{-- ========================================================= --}}
    {{-- TAB 1: ANTREAN PENGAJUAN PRESTASI                         --}}
    {{-- ========================================================= --}}
    <div x-show="tab === 'prestasi'" class="bg-white/85 backdrop-blur-md rounded-3xl border border-white shadow-sm overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-slate-100/80 flex items-center justify-between">
            <h2 class="text-base font-bold text-slate-800">Antrean Pengajuan Prestasi</h2>
            <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-amber-50 text-amber-600">
                {{ $pengajuanPrestasi->count() }} Menunggu
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] uppercase tracking-wider text-slate-400 font-semibold">
                        <th class="py-3.5 px-6">Mahasiswa</th>
                        <th class="py-3.5 px-4">Nama Prestasi</th>
                        <th class="py-3.5 px-4">Tingkat & Capaian</th>
                        <th class="py-3.5 px-4">Tgl Diajukan</th>
                        <th class="py-3.5 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100/80 text-sm">
                    @forelse($pengajuanPrestasi as $p)
                        <tr class="hover:bg-indigo-50/30 transition">
                            <td class="py-4 px-6">
                                <div class="font-semibold text-slate-800">{{ $p->mahasiswa->name ?? '-' }}</div>
                                <div class="text-xs text-slate-400 font-mono">{{ $p->mahasiswa->nim ?? '-' }}</div>
                            </td>
                            <td class="py-4 px-4 max-w-xs">
                                <div class="font-semibold text-slate-800 line-clamp-1">{{ $p->nama_prestasi }}</div>
                                <div class="text-xs text-slate-400">{{ $p->kategori->nama ?? '-' }} • {{ $p->penyelenggara }}</div>
                            </td>
                            <td class="py-4 px-4">
                                <span class="px-2.5 py-0.5 text-xs font-semibold rounded-md bg-indigo-50 text-[#5B65DC]">{{ $p->peringkat }}</span>
                                <div class="text-[11px] text-slate-500 mt-1">{{ $p->tingkat }}</div>
                            </td>
                            <td class="py-4 px-4 text-xs text-slate-500">
                                {{ $p->created_at?->format('d M Y, H:i') }}
                            </td>
                            <td class="py-4 px-6 text-right">
                                <button type="button"
                                    @click="item = {
                                        jenis: 'prestasi',
                                        id: '{{ $p->id }}',
                                        judul: '{{ addslashes($p->nama_prestasi) }}',
                                        mahasiswa: '{{ addslashes($p->mahasiswa->name ?? '-') }} ({{ $p->mahasiswa->nim ?? '-' }})',
                                        kategori: '{{ addslashes($p->kategori->nama ?? '-') }}',
                                        info1_label: 'Penyelenggara',
                                        info1_val: '{{ addslashes($p->penyelenggara) }}',
                                        info2_label: 'Tingkat / Peringkat',
                                        info2_val: '{{ addslashes($p->tingkat . ' - ' . $p->peringkat) }}',
                                        deskripsi: `{{ addslashes($p->deskripsi ?? 'Tidak ada deskripsi.') }}`,
                                        file_url: '{{ $p->file_bukti ? asset('storage/' . $p->file_bukti) : '' }}',
                                        link_url: ''
                                    }; openModal = true"
                                    class="px-3.5 py-1.5 text-xs font-semibold text-[#5B65DC] bg-indigo-50 hover:bg-indigo-100 rounded-xl transition cursor-pointer">
                                    Tinjau
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400 text-sm">
                                Tidak ada pengajuan prestasi yang menunggu verifikasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ========================================================= --}}
    {{-- TAB 2: ANTREAN PENGAJUAN KARYA                            --}}
    {{-- ========================================================= --}}
    <div x-show="tab === 'karya'" x-cloak class="bg-white/85 backdrop-blur-md rounded-3xl border border-white shadow-sm overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-slate-100/80 flex items-center justify-between">
            <h2 class="text-base font-bold text-slate-800">Antrean Pengajuan Karya</h2>
            <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-amber-50 text-amber-600">
                {{ $pengajuanKarya->count() }} Menunggu
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] uppercase tracking-wider text-slate-400 font-semibold">
                        <th class="py-3.5 px-6">Mahasiswa</th>
                        <th class="py-3.5 px-4">Judul Karya</th>
                        <th class="py-3.5 px-4">Kategori & Sumber</th>
                        <th class="py-3.5 px-4">Tgl Diajukan</th>
                        <th class="py-3.5 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100/80 text-sm">
                    @forelse($pengajuanKarya as $k)
                        <tr class="hover:bg-indigo-50/30 transition">
                            <td class="py-4 px-6">
                                <div class="font-semibold text-slate-800">{{ $k->mahasiswa->name ?? '-' }}</div>
                                <div class="text-xs text-slate-400 font-mono">{{ $k->mahasiswa->nim ?? '-' }}</div>
                            </td>
                            <td class="py-4 px-4 max-w-xs">
                                <div class="font-semibold text-slate-800 line-clamp-1">{{ $k->judul_karya }}</div>
                                <div class="text-xs text-slate-400">Tahun {{ $k->tahun_pembuatan ?? '-' }}</div>
                            </td>
                            <td class="py-4 px-4">
                                <span class="px-2.5 py-0.5 text-xs font-semibold rounded-md bg-indigo-50 text-[#5B65DC]">{{ $k->kategori->nama ?? '-' }}</span>
                                <div class="text-[11px] text-slate-500 mt-1">{{ $k->sumber_karya ?: '-' }}</div>
                            </td>
                            <td class="py-4 px-4 text-xs text-slate-500">
                                {{ $k->created_at?->format('d M Y, H:i') }}
                            </td>
                            <td class="py-4 px-6 text-right">
                                <button type="button"
                                    @click="item = {
                                        jenis: 'karya',
                                        id: '{{ $k->id }}',
                                        judul: '{{ addslashes($k->judul_karya) }}',
                                        mahasiswa: '{{ addslashes($k->mahasiswa->name ?? '-') }} ({{ $k->mahasiswa->nim ?? '-' }})',
                                        kategori: '{{ addslashes($k->kategori->nama ?? '-') }}',
                                        info1_label: 'Sumber Karya',
                                        info1_val: '{{ addslashes($k->sumber_karya ?? '-') }}',
                                        info2_label: 'Tahun Pembuatan',
                                        info2_val: '{{ $k->tahun_pembuatan ?? '-' }}',
                                        deskripsi: `{{ addslashes($k->deskripsi ?? 'Tidak ada deskripsi.') }}`,
                                        file_url: '{{ $k->file_karya ? asset('storage/' . $k->file_karya) : '' }}',
                                        link_url: '{{ $k->tautan_proyek ?? '' }}'
                                    }; openModal = true"
                                    class="px-3.5 py-1.5 text-xs font-semibold text-[#5B65DC] bg-indigo-50 hover:bg-indigo-100 rounded-xl transition cursor-pointer">
                                    Tinjau
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400 text-sm">
                                Tidak ada pengajuan karya yang menunggu verifikasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ========================================================= --}}
    {{-- MODAL TINJAU & VERIFIKASI CEPAT (OPSIONAL ADMIN)          --}}
    {{-- ========================================================= --}}
    <template x-teleport="body">
        <div x-show="openModal" x-cloak x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-xs p-4">
            <div @click.away="openModal = false" class="bg-white rounded-3xl shadow-2xl border border-slate-100 w-full max-w-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/60">
                    <div>
                        <h3 class="text-base font-bold text-slate-800">Tinjau Pengajuan <span class="capitalize" x-text="item.jenis"></span></h3>
                        <p class="text-xs text-slate-400" x-text="item.mahasiswa"></p>
                    </div>
                    <button @click="openModal = false" class="w-8 h-8 rounded-full flex items-center justify-center text-slate-400 hover:bg-slate-200/60 hover:text-slate-600 transition cursor-pointer">&times;</button>
                </div>

                <div class="p-6 space-y-4 text-sm">
                    <div>
                        <p class="text-xs text-slate-400">Judul / Nama</p>
                        <p class="font-bold text-slate-800 text-base" x-text="item.judul"></p>
                    </div>

                    <div class="grid grid-cols-2 gap-3 bg-slate-50 p-3.5 rounded-2xl text-xs">
                        <div>
                            <p class="text-slate-400">Kategori</p>
                            <p class="font-semibold text-[#5B65DC]" x-text="item.kategori"></p>
                        </div>
                        <div>
                            <p class="text-slate-400" x-text="item.info1_label"></p>
                            <p class="font-semibold text-slate-700" x-text="item.info1_val"></p>
                        </div>
                        <div class="col-span-2">
                            <p class="text-slate-400" x-text="item.info2_label"></p>
                            <p class="font-semibold text-slate-700" x-text="item.info2_val"></p>
                        </div>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400 mb-1">Deskripsi</p>
                        <p class="text-xs text-slate-600 leading-relaxed whitespace-pre-line" x-text="item.deskripsi"></p>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <template x-if="item.file_url">
                            <a :href="item.file_url" target="_blank" class="px-3.5 py-2 text-xs font-semibold bg-indigo-50 text-[#5B65DC] hover:bg-indigo-100 rounded-xl transition">
                                Lihat Berkas / Sertifikat
                            </a>
                        </template>
                        <template x-if="item.link_url">
                            <a :href="item.link_url" target="_blank" class="px-3.5 py-2 text-xs font-semibold bg-sky-50 text-sky-600 hover:bg-sky-100 rounded-xl transition">
                                Buka Tautan Proyek
                            </a>
                        </template>
                    </div>

                    {{-- Form Aksi Verifikasi --}}
                    <form :action="`/admin/pengajuan/${item.jenis}/${item.id}/verifikasi`" method="POST" class="pt-3 border-t border-slate-100 space-y-3">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Catatan Verifikasi (Opsional / Wajib jika ditolak)</label>
                            <textarea name="catatan" rows="2" placeholder="Tulis catatan untuk mahasiswa..."
                                class="w-full px-3.5 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30"></textarea>
                        </div>

                        <div class="flex items-center justify-end gap-2">
                            <button type="submit" name="status" value="ditolak"
                                class="px-4 py-2 text-xs font-semibold text-rose-600 bg-rose-50 hover:bg-rose-100 rounded-xl transition cursor-pointer">
                                Tolak
                            </button>
                            <button type="submit" name="status" value="disetujui"
                                class="px-5 py-2 text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-xs transition cursor-pointer">
                                Setujui Pengajuan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </template>

</div>
@endsection