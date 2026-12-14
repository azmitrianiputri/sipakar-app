@extends('layouts.app')

@section('title', 'Dashboard Verifikator')
@section('breadcrumb', 'Portal Verifikator SIPAKAR')
@section('page_title', 'Dashboard')

@section('content')
<div class="space-y-6">

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        {{-- KOLOM KIRI (7 Kolom): Sapaan & Antrean Pengajuan Menunggu --}}
        <div class="lg:col-span-7 space-y-6">

            {{-- Banner Identitas Verifikator --}}
            <div class="bg-white/85 backdrop-blur-md rounded-3xl border border-white shadow-sm p-5 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-[#5B65DC] text-white font-bold text-base flex items-center justify-center shadow-xs shrink-0">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                    <div>
                        <p class="text-[11px] text-slate-400">Selamat bertugas kembali,</p>
                        <h2 class="text-base font-bold text-slate-800">{{ $user->name }}</h2>
                        <p class="text-xs text-[#5B65DC] font-medium">Tim Verifikator Prestasi & Karya</p>
                    </div>
                </div>

                <a href="{{ route('verifikator.verifikasi.index', ['status' => 'menunggu']) }}"
                   class="px-4 py-2 rounded-full bg-amber-50 text-amber-700 hover:bg-amber-100 text-xs font-bold transition">
                    {{ $totalPending }} Menunggu Validasi
                </a>
            </div>

            {{-- Tabel Antrean Pengajuan Terbaru --}}
            <div class="bg-white/85 backdrop-blur-md rounded-3xl border border-white shadow-sm overflow-hidden min-h-90 flex flex-col">
                <div class="px-6 py-4 border-b border-slate-100/80 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <h3 class="text-sm font-bold text-slate-800">Antrean Pengajuan Terbaru</h3>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-600">
                            {{ $totalPending }} Pending
                        </span>
                    </div>
                    <a href="{{ route('verifikator.verifikasi.index') }}" class="text-xs font-semibold text-[#5B65DC] hover:underline">
                        Lihat semua
                    </a>
                </div>

                @if($antreanTerbaru->isEmpty())
                    <div class="flex-1 flex flex-col items-center justify-center p-10 text-center text-slate-400 text-xs">
                        Tidak ada pengajuan baru yang sedang menunggu verifikasi.
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-slate-100 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                    <th class="py-3 px-6">Mahasiswa</th>
                                    <th class="py-3 px-4">Judul & Kategori</th>
                                    <th class="py-3 px-4">Jenis</th>
                                    <th class="py-3 px-6 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100/80 text-xs">
                                @foreach($antreanTerbaru as $item)
                                    <tr class="hover:bg-slate-50/70 transition">
                                        <td class="py-3.5 px-6">
                                            <p class="font-bold text-slate-800">{{ $item['mahasiswa'] }}</p>
                                            <p class="text-[11px] text-slate-400">NIM {{ $item['nim'] }}</p>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <p class="font-semibold text-slate-800 line-clamp-1">{{ $item['judul'] }}</p>
                                            <p class="text-[11px] text-slate-400">{{ $item['kategori'] }} • {{ $item['info_extra'] }}</p>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold capitalize {{ $item['jenis'] === 'prestasi' ? 'bg-indigo-50 text-[#5B65DC]' : 'bg-sky-50 text-sky-600' }}">
                                                {{ $item['jenis'] }}
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-6 text-right">
                                            <a href="{{ route('verifikator.verifikasi.index', ['status' => 'menunggu', 'jenis' => $item['jenis']]) }}"
                                               class="px-3 py-1.5 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-[#5B65DC] font-semibold transition">
                                                Tinjau
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        {{-- KOLOM KANAN (5 Kolom): Statistik & CTA Verifikasi --}}
        <div class="lg:col-span-5 space-y-5">

            {{-- Ringkasan Statistik --}}
            <div class="bg-white/85 backdrop-blur-md rounded-3xl border border-white shadow-sm p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-800">Statistik Verifikasi</h3>
                    <a href="{{ route('verifikator.riwayat.index') }}" class="text-xs font-semibold text-[#5B65DC] hover:underline">
                        Log riwayat
                    </a>
                </div>

                <div class="h-2 w-full rounded-full bg-slate-100 overflow-hidden flex">
                    @php
                        $semua = max(1, $totalPending + $totalDisetujui + $totalDitolak);
                    @endphp
                    <div class="bg-emerald-500 h-full" style="width: {{ ($totalDisetujui / $semua) * 100 }}%"></div>
                    <div class="bg-amber-400 h-full" style="width: {{ ($totalPending / $semua) * 100 }}%"></div>
                    <div class="bg-rose-500 h-full" style="width: {{ ($totalDitolak / $semua) * 100 }}%"></div>
                </div>

                <div class="grid grid-cols-4 gap-2 text-center pt-1">
                    <div>
                        <p class="text-[10px] font-bold uppercase text-slate-400">Diproses</p>
                        <p class="text-base font-bold text-slate-800 mt-0.5">{{ $totalDiprosesSaya }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase text-slate-400">Disetujui</p>
                        <p class="text-base font-bold text-emerald-600 mt-0.5">{{ $totalDisetujui }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase text-slate-400">Pending</p>
                        <p class="text-base font-bold text-amber-500 mt-0.5">{{ $totalPending }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase text-slate-400">Ditolak</p>
                        <p class="text-base font-bold text-rose-500 mt-0.5">{{ $totalDitolak }}</p>
                    </div>
                </div>
            </div>

            {{-- Kartu Rincian Antrean per Jenis --}}
            <div class="grid grid-cols-2 gap-4">
                <a href="{{ route('verifikator.verifikasi.index', ['status' => 'menunggu', 'jenis' => 'prestasi']) }}"
                   class="bg-white/85 hover:bg-white backdrop-blur-md rounded-3xl border border-white shadow-sm p-5 flex items-center gap-3.5 transition">
                    <div class="w-10 h-10 rounded-2xl bg-indigo-50 text-[#5B65DC] flex items-center justify-center shrink-0 font-bold text-sm">
                        ★
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase text-slate-400">Antrean Prestasi</p>
                        <p class="text-xl font-bold text-slate-800">{{ $pendingPrestasi }}</p>
                    </div>
                </a>

                <a href="{{ route('verifikator.verifikasi.index', ['status' => 'menunggu', 'jenis' => 'karya']) }}"
                   class="bg-white/85 hover:bg-white backdrop-blur-md rounded-3xl border border-white shadow-sm p-5 flex items-center gap-3.5 transition">
                    <div class="w-10 h-10 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center shrink-0 font-bold text-xs">
                        &lt;/&gt;
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase text-slate-400">Antrean Karya</p>
                        <p class="text-xl font-bold text-slate-800">{{ $pendingKarya }}</p>
                    </div>
                </a>
            </div>

            {{-- Banner Aksi Cepat --}}
            <div class="rounded-3xl bg-gradient-to-br from-[#5B65DC] to-indigo-700 text-white p-6 shadow-md space-y-3">
                <p class="text-[10px] font-bold uppercase tracking-wider text-indigo-200">Validasi Portofolio Mahasiswa</p>
                <h3 class="text-lg font-bold leading-snug">Mulai Verifikasi Berkas Prestasi & Karya</h3>
                <p class="text-xs text-indigo-100 leading-relaxed">
                    Periksa keabsahan sertifikat lomba maupun dokumentasi karya sebelum masuk ke repository resmi.
                </p>
                <div class="pt-1 flex flex-wrap gap-2">
                    <a href="{{ route('verifikator.verifikasi.index') }}"
                    class="px-4 py-2 rounded-full bg-white text-[#5B65DC] text-xs font-bold hover:bg-indigo-50 transition">
                        Buka Antrean Verifikasi
                    </a>
                    <a href="{{ route('verifikator.riwayat.index') }}"
                    class="px-4 py-2 rounded-full bg-white/15 hover:bg-white/25 text-white text-xs font-semibold transition">
                        Riwayat Keputusan
                    </a>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection