@extends('layouts.app')

@section('title', 'Rekap & Laporan')
@section('breadcrumb', 'Evaluasi & Ekspor')
@section('page_title', 'Rekap & Laporan')

@section('content')
<div x-data="{ tab: 'rekap' }" class="space-y-6">

    {{-- Header Cetak (Hanya Muncul Saat Print PDF) --}}
    <div class="hidden print:block border-b-2 border-slate-800 pb-4 mb-6">
        <h1 class="text-xl font-bold text-slate-900">LAPORAN REKAPITULASI PRESTASI DAN KARYA MAHASISWA</h1>
        <p class="text-xs text-slate-600 mt-1">
            Sistem Informasi Prestasi & Karya (SIPAKAR) •
            Periode Tahun: {{ $tahun ?: 'Semua Tahun' }} •
            Angkatan: {{ $angkatan ?: 'Semua Angkatan' }} •
            Status: {{ ucfirst($status) }}
        </p>
    </div>

    {{-- Baris Filter & Tombol Ekspor --}}
    <div class="bg-white/85 backdrop-blur-md p-4 sm:p-5 rounded-3xl border border-white shadow-sm flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 print:hidden">
        <form method="GET" action="{{ route('admin.laporan.index') }}" class="flex flex-wrap items-center gap-2.5">
            <select name="tahun" onchange="this.form.submit()"
                class="px-3.5 py-2 text-xs font-medium bg-slate-50 border border-slate-200/80 rounded-xl text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30">
                <option value="">Semua Tahun</option>
                @foreach($listTahun as $thn)
                    <option value="{{ $thn }}" {{ $tahun == $thn ? 'selected' : '' }}>Tahun {{ $thn }}</option>
                @endforeach
            </select>

            <select name="angkatan" onchange="this.form.submit()"
                class="px-3.5 py-2 text-xs font-medium bg-slate-50 border border-slate-200/80 rounded-xl text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30">
                <option value="">Semua Angkatan</option>
                @foreach($listAngkatan as $angk)
                    <option value="{{ $angk }}" {{ $angkatan == $angk ? 'selected' : '' }}>Angkatan {{ $angk }}</option>
                @endforeach
            </select>

            <select name="status" onchange="this.form.submit()"
                class="px-3.5 py-2 text-xs font-medium bg-slate-50 border border-slate-200/80 rounded-xl text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30">
                <option value="disetujui" {{ $status == 'disetujui' ? 'selected' : '' }}>Status: Disetujui (Sah)</option>
                <option value="menunggu" {{ $status == 'menunggu' ? 'selected' : '' }}>Status: Menunggu</option>
                <option value="ditolak" {{ $status == 'ditolak' ? 'selected' : '' }}>Status: Ditolak</option>
                <option value="semua" {{ $status == 'semua' ? 'selected' : '' }}>Semua Status</option>
            </select>

            @if($tahun || $angkatan || $status !== 'disetujui')
                <a href="{{ route('admin.laporan.index') }}" class="px-2.5 py-2 text-xs font-medium text-slate-500 hover:text-slate-800">
                    Reset
                </a>
            @endif
        </form>

        <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.laporan.export', request()->query()) }}"
                class="inline-flex items-center gap-2 px-4 py-2 text-xs font-semibold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200/70 rounded-xl transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                </svg>
                <span>Export CSV / Excel</span>
            </a>

            <button type="button" onclick="window.print()"
                class="inline-flex items-center gap-2 px-4 py-2 text-xs font-semibold text-white bg-[#5B65DC] hover:bg-[#4B55C8] rounded-xl shadow-sm transition cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z"/>
                </svg>
                <span>Cetak / PDF</span>
            </button>
        </div>
    </div>

    {{-- 4 Kartu Ringkasan KPI --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white/85 backdrop-blur-md p-5 rounded-3xl border border-white shadow-xs">
            <p class="text-xs font-medium text-slate-400">Total Prestasi</p>
            <p class="text-2xl font-extrabold text-slate-800 mt-1">{{ $totalPrestasi }}</p>
            <p class="text-[11px] text-[#5B65DC] font-medium mt-1">Capaian kompetisi</p>
        </div>

        <div class="bg-white/85 backdrop-blur-md p-5 rounded-3xl border border-white shadow-xs">
            <p class="text-xs font-medium text-slate-400">Total Karya</p>
            <p class="text-2xl font-extrabold text-slate-800 mt-1">{{ $totalKarya }}</p>
            <p class="text-[11px] text-sky-600 font-medium mt-1">Produk, riset & publikasi</p>
        </div>

        <div class="bg-white/85 backdrop-blur-md p-5 rounded-3xl border border-white shadow-xs">
            <p class="text-xs font-medium text-slate-400">Akumulasi Poin</p>
            <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ number_format($totalPoin) }}</p>
            <p class="text-[11px] text-slate-400 mt-1">Total poin prestasi tercatat</p>
        </div>

        <div class="bg-white/85 backdrop-blur-md p-5 rounded-3xl border border-white shadow-xs">
            <p class="text-xs font-medium text-slate-400">Mahasiswa Berkontribusi</p>
            <p class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $mahasiswaUnik }}</p>
            <p class="text-[11px] text-slate-400 mt-1">Mahasiswa dengan prestasi/karya</p>
        </div>
    </div>

    {{-- Switch Tab Sub-Laporan --}}
    <div class="inline-flex p-1 bg-white/80 backdrop-blur-md rounded-2xl border border-white shadow-xs print:hidden">
        <button @click="tab = 'rekap'"
            :class="tab === 'rekap' ? 'bg-[#5B65DC] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900'"
            class="px-4 py-2 rounded-xl text-xs font-semibold transition cursor-pointer">
            Rekap Tingkat & Kategori
        </button>
        <button @click="tab = 'leaderboard'"
            :class="tab === 'leaderboard' ? 'bg-[#5B65DC] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900'"
            class="px-4 py-2 rounded-xl text-xs font-semibold transition cursor-pointer">
            Peringkat Mahasiswa ({{ $leaderboard->count() }})
        </button>
        <button @click="tab = 'rincian'"
            :class="tab === 'rincian' ? 'bg-[#5B65DC] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900'"
            class="px-4 py-2 rounded-xl text-xs font-semibold transition cursor-pointer">
            Lampiran Rincian ({{ $totalPrestasi + $totalKarya }})
        </button>
    </div>

    {{-- ========================================================= --}}
    {{-- BAGIAN 1: REKAP PER TINGKAT & KATEGORI                    --}}
    {{-- ========================================================= --}}
    <div x-show="tab === 'rekap'" class="grid grid-cols-1 lg:grid-cols-2 gap-6 print:block print:space-y-6">
        {{-- Rekap Prestasi per Tingkat --}}
        <div class="bg-white/85 backdrop-blur-md rounded-3xl border border-white shadow-sm overflow-hidden">
            <div class="p-5 border-b border-slate-100">
                <h3 class="text-sm font-bold text-slate-800">Rekap Prestasi Berdasarkan Tingkat</h3>
            </div>
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] uppercase text-slate-400">
                        <th class="py-3 px-5">Tingkat Kompetisi</th>
                        <th class="py-3 px-4 text-center">Jumlah</th>
                        <th class="py-3 px-5 text-right">Total Poin</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @foreach($rekapTingkat as $row)
                        <tr>
                            <td class="py-3.5 px-5 font-semibold text-slate-700">{{ $row['tingkat'] }}</td>
                            <td class="py-3.5 px-4 text-center font-bold text-[#5B65DC]">{{ $row['jumlah'] }}</td>
                            <td class="py-3.5 px-5 text-right font-semibold text-slate-600">{{ $row['poin'] }} Poin</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Rekap per Kategori --}}
        <div class="bg-white/85 backdrop-blur-md rounded-3xl border border-white shadow-sm overflow-hidden">
            <div class="p-5 border-b border-slate-100">
                <h3 class="text-sm font-bold text-slate-800">Rekap Berdasarkan Kategori</h3>
            </div>
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] uppercase text-slate-400">
                        <th class="py-3 px-5">Nama Kategori</th>
                        <th class="py-3 px-4">Jenis</th>
                        <th class="py-3 px-5 text-right">Jumlah</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @foreach($rekapKategoriPrestasi as $kp)
                        <tr>
                            <td class="py-3 px-5 font-semibold text-slate-700">{{ $kp['nama'] }}</td>
                            <td class="py-3 px-4"><span class="px-2 py-0.5 rounded bg-indigo-50 text-[#5B65DC] font-semibold">Prestasi</span></td>
                            <td class="py-3 px-5 text-right font-bold text-slate-800">{{ $kp['jumlah'] }}</td>
                        </tr>
                    @endforeach
                    @foreach($rekapKategoriKarya as $kk)
                        <tr>
                            <td class="py-3 px-5 font-semibold text-slate-700">{{ $kk['nama'] }}</td>
                            <td class="py-3 px-4"><span class="px-2 py-0.5 rounded bg-sky-50 text-sky-600 font-semibold">Karya</span></td>
                            <td class="py-3 px-5 text-right font-bold text-slate-800">{{ $kk['jumlah'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- ========================================================= --}}
    {{-- BAGIAN 2: PERINGKAT MAHASISWA (LEADERBOARD)               --}}
    {{-- ========================================================= --}}
    <div x-show="tab === 'leaderboard'" x-cloak class="bg-white/85 backdrop-blur-md rounded-3xl border border-white shadow-sm overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-slate-100">
            <h3 class="text-base font-bold text-slate-800">Peringkat Mahasiswa Berprestasi & Berkarya</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] uppercase tracking-wider text-slate-400 font-semibold">
                        <th class="py-3.5 pl-6 pr-4 w-16">Peringkat</th>
                        <th class="py-3.5 px-4">Mahasiswa</th>
                        <th class="py-3.5 px-4 text-center">Angkatan</th>
                        <th class="py-3.5 px-4 text-center">Jumlah Prestasi</th>
                        <th class="py-3.5 px-4 text-center">Jumlah Karya</th>
                        <th class="py-3.5 pl-4 pr-8 text-center">Total Poin</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100/80 text-sm">
                    @forelse($leaderboard as $idx => $mhs)
                        <tr class="hover:bg-indigo-50/30 transition">
                            <td class="py-3.5 pl-6 pr-4 font-bold text-slate-700">#{{ $idx + 1 }}</td>
                            <td class="py-3.5 px-4">
                                <div class="font-semibold text-slate-800">{{ $mhs['name'] }}</div>
                                <div class="text-xs text-slate-400 font-mono">{{ $mhs['nim'] ?? '-' }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-center text-xs text-slate-600">{{ $mhs['angkatan'] ?? '-' }}</td>
                            <td class="py-3.5 px-4 text-center font-semibold text-[#5B65DC]">{{ $mhs['jumlah_prestasi'] }}</td>
                            <td class="py-3.5 px-4 text-center font-semibold text-sky-600">{{ $mhs['jumlah_karya'] }}</td>
                            <td class="py-3.5 pl-4 pr-8 text-center">
                                <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-amber-50 text-amber-600">
                                    {{ $mhs['total_poin'] }} Poin
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400 text-sm">
                                Belum ada data capaian mahasiswa pada filter ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ========================================================= --}}
    {{-- BAGIAN 3: LAMPIRAN RINCIAN PRESTASI & KARYA               --}}
    {{-- ========================================================= --}}
    <div x-show="tab === 'rincian'" x-cloak class="bg-white/85 backdrop-blur-md rounded-3xl border border-white shadow-sm overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-slate-100">
            <h3 class="text-base font-bold text-slate-800">Lampiran Rincian Capaian</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] uppercase tracking-wider text-slate-400 font-semibold">
                        <th class="py-3.5 pl-6 pr-4">Jenis</th>
                        <th class="py-3.5 px-4">Mahasiswa</th>
                        <th class="py-3.5 px-4">Judul / Nama Prestasi</th>
                        <th class="py-3.5 px-4">Kategori</th>
                        <th class="py-3.5 px-4">Keterangan</th>
                        <th class="py-3.5 pl-4 pr-8 text-center">Tahun</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100/80 text-xs">
                    @foreach($prestasis as $p)
                        <tr>
                            <td class="py-3.5 pl-6 pr-4"><span class="px-2 py-0.5 rounded bg-indigo-50 text-[#5B65DC] font-semibold">Prestasi</span></td>
                            <td class="py-3.5 px-4 font-semibold text-slate-800">{{ $p->mahasiswa->name ?? '-' }} <span class="text-slate-400 font-mono">({{ $p->mahasiswa->nim ?? '-' }})</span></td>
                            <td class="py-3.5 px-4 font-medium text-slate-700">{{ $p->nama_prestasi }}</td>
                            <td class="py-3.5 px-4 text-slate-500">{{ $p->kategori->nama ?? '-' }}</td>
                            <td class="py-3.5 px-4 text-slate-600">{{ $p->peringkat }} • {{ $p->tingkat }} (+{{ $p->poin }} Poin)</td>
                            <td class="py-3.5 pl-4 pr-8 text-center font-semibold text-slate-700">{{ $p->tahun ?? '-' }}</td>
                        </tr>
                    @endforeach
                    @foreach($karyas as $k)
                        <tr>
                            <td class="py-3.5 pl-6 pr-4"><span class="px-2 py-0.5 rounded bg-sky-50 text-sky-600 font-semibold">Karya</span></td>
                            <td class="py-3.5 px-4 font-semibold text-slate-800">{{ $k->mahasiswa->name ?? '-' }} <span class="text-slate-400 font-mono">({{ $k->mahasiswa->nim ?? '-' }})</span></td>
                            <td class="py-3.5 px-4 font-medium text-slate-700">{{ $k->judul_karya }}</td>
                            <td class="py-3.5 px-4 text-slate-500">{{ $k->kategori->nama ?? '-' }}</td>
                            <td class="py-3.5 px-4 text-slate-600">{{ $k->sumber_karya ?: '-' }}</td>
                            <td class="py-3.5 pl-4 pr-8 text-center font-semibold text-slate-700">{{ $k->tahun_pembuatan ?? '-' }}</td>
                        </tr>
                    @endforeach
                    @if($prestasis->isEmpty() && $karyas->isEmpty())
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400 text-sm">
                                Tidak ada data pada filter yang dipilih.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection