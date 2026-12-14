@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')
@section('page_title', 'Dashboard')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 flex-1 min-h-0">

        <!-- Kolom Kiri (7 Kolom): Sapaan + Riwayat Pengajuan Terbaru -->
        <div class="lg:col-span-7 flex flex-col gap-5 min-h-0">

            <!-- Kartu Profil Singkat Mahasiswa -->
            <div class="bg-white/90 backdrop-blur-sm rounded-2xl p-5 shadow-[0_10px_30px_rgba(30,58,138,0.06)] border border-white flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-[#5B6EE1] to-[#3B4CCA] text-white font-bold text-base flex items-center justify-center shadow-sm">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                    <div>
                        <p class="text-[11px] font-medium text-slate-400">Selamat datang kembali,</p>
                        <h2 class="text-base font-bold text-slate-800">{{ $user->name }}</h2>
                        <div class="flex items-center gap-2 mt-0.5 text-xs text-slate-500">
                            <span class="font-mono font-semibold text-[#5B6EE1]">{{ $user->nim ?? 'NIM belum diatur' }}</span>
                            @if($user->angkatan)
                                <span>•</span>
                                <span>Angkatan {{ $user->angkatan }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-600 border border-amber-100">
                        {{ number_format($totalPoin) }} Poin Terkumpul
                    </span>
                </div>
            </div>

            <!-- Tabel Riwayat Pengajuan Terbaru -->
            <div class="bg-white/90 backdrop-blur-sm rounded-2xl p-5 shadow-[0_10px_30px_rgba(30,58,138,0.06)] border border-white flex-1 flex flex-col justify-between min-h-0">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-2">
                            <h2 class="text-sm font-bold text-slate-800">Riwayat Pengajuan Terbaru</h2>
                            @if($totalPending > 0)
                                <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-700 text-[10px] font-bold">
                                    {{ $totalPending }} Menunggu
                                </span>
                            @endif
                        </div>
                        <a href="{{ Route::has('mahasiswa.prestasi.index') ? route('mahasiswa.prestasi.index') : '#' }}" class="text-xs font-medium text-[#5B6EE1] hover:underline">Lihat semua</a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="text-[10px] font-semibold text-slate-400 uppercase border-b border-slate-100">
                                    <th class="pb-2">Judul & Kategori</th>
                                    <th class="pb-2 text-center">Jenis</th>
                                    <th class="pb-2 text-center">Status</th>
                                    <th class="pb-2 text-right">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs">
                                @forelse($riwayatTerbaru as $item)
                                    <tr class="hover:bg-indigo-50/40 transition">
                                        <td class="py-2.5 pr-3 max-w-[260px]">
                                            <p class="font-semibold text-slate-800 line-clamp-1" title="{{ $item->judul }}">{{ $item->judul }}</p>
                                            <p class="text-[10px] text-slate-400">{{ $item->kategori }}</p>
                                            @if($item->status === 'ditolak' && $item->catatan)
                                                <p class="text-[10px] text-rose-500 mt-0.5 line-clamp-1" title="{{ $item->catatan }}">
                                                    Catatan: {{ $item->catatan }}
                                                </p>
                                            @endif
                                        </td>
                                        <td class="py-2.5 text-center">
                                            <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold {{ $item->jenis === 'prestasi' ? 'bg-indigo-50 text-[#5B6EE1]' : 'bg-sky-50 text-sky-600' }}">
                                                {{ ucfirst($item->jenis) }}
                                            </span>
                                        </td>
                                        <td class="py-2.5 text-center">
                                            @if($item->status === 'disetujui')
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-600">
                                                    Disetujui
                                                </span>
                                            @elseif($item->status === 'ditolak')
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-rose-50 text-rose-600">
                                                    Ditolak
                                                </span>
                                            @else
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-50 text-amber-600">
                                                    Menunggu
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-2.5 text-right text-[11px] text-slate-400 whitespace-nowrap">
                                            {{ $item->created_at?->format('d M Y') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-12 text-center text-slate-400 text-xs">
                                            Kamu belum memiliki pengajuan prestasi maupun karya. Mulai ajukan sekarang!
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan (5 Kolom): Rasio Status + 4 Metric Cards + Banner Tambah Pengajuan -->
        <div class="lg:col-span-5 flex flex-col gap-5 min-h-0">

            <!-- Card Atas: Ringkasan Status Verifikasi -->
            <div class="bg-white/90 backdrop-blur-sm rounded-2xl p-5 shadow-[0_10px_30px_rgba(30,58,138,0.06)] border border-white">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-sm font-bold text-slate-800">Status Pengajuan Saya</h2>
                    <span class="text-[11px] font-medium text-slate-400">Total {{ $totalSemua }} item</span>
                </div>

                <!-- Progress Bar Proporsi -->
                <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden flex mb-4">
                    <div class="bg-emerald-500 h-full transition-all duration-500" style="width: {{ $persenDisetujui }}%" title="Disetujui ({{ $persenDisetujui }}%)"></div>
                    <div class="bg-amber-400 h-full transition-all duration-500" style="width: {{ $persenPending }}%" title="Menunggu ({{ $persenPending }}%)"></div>
                    <div class="bg-rose-400 h-full transition-all duration-500" style="width: {{ $persenDitolak }}%" title="Ditolak ({{ $persenDitolak }}%)"></div>
                </div>

                <div class="grid grid-cols-4 divide-x divide-slate-100 text-center">
                    <div>
                        <p class="text-[10px] font-semibold text-slate-400 uppercase">Total</p>
                        <p class="text-base font-bold text-slate-800 mt-0.5">{{ $totalSemua }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-semibold text-slate-400 uppercase">Disetujui</p>
                        <p class="text-base font-bold text-emerald-600 mt-0.5">{{ $totalDisetujui }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-semibold text-slate-400 uppercase">Menunggu</p>
                        <p class="text-base font-bold text-amber-500 mt-0.5">{{ $totalPending }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-semibold text-slate-400 uppercase">Ditolak</p>
                        <p class="text-base font-bold text-rose-500 mt-0.5">{{ $totalDitolak }}</p>
                    </div>
                </div>
            </div>

            <!-- Grid 4 Kartu Statistik Pribadi -->
            <div class="grid grid-cols-2 gap-4">
                <!-- Prestasi Saya -->
                <a href="{{ Route::has('mahasiswa.prestasi.index') ? route('mahasiswa.prestasi.index') : '#' }}" class="bg-white/90 backdrop-blur-sm rounded-2xl p-4 shadow-[0_10px_30px_rgba(30,58,138,0.06)] border border-white flex items-center gap-3.5 hover:border-indigo-200 transition">
                    <div class="w-10 h-10 rounded-xl bg-indigo-100 text-[#5B6EE1] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" /></svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-semibold text-slate-400 uppercase">Prestasi Saya</p>
                        <p class="text-xl font-bold text-slate-900">{{ $totalPrestasi }}</p>
                    </div>
                </a>

                <!-- Karya Saya -->
                <a href="{{ Route::has('mahasiswa.karya.index') ? route('mahasiswa.karya.index') : '#' }}" class="bg-white/90 backdrop-blur-sm rounded-2xl p-4 shadow-[0_10px_30px_rgba(30,58,138,0.06)] border border-white flex items-center gap-3.5 hover:border-sky-200 transition">
                    <div class="w-10 h-10 rounded-xl bg-sky-100 text-sky-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" /></svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-semibold text-slate-400 uppercase">Karya Saya</p>
                        <p class="text-xl font-bold text-slate-900">{{ $totalKarya }}</p>
                    </div>
                </a>

                <!-- Total Poin -->
                <div class="bg-white/90 backdrop-blur-sm rounded-2xl p-4 shadow-[0_10px_30px_rgba(30,58,138,0.06)] border border-white flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" /></svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-semibold text-slate-400 uppercase">Poin Sah</p>
                        <p class="text-xl font-bold text-slate-900">{{ number_format($totalPoin) }}</p>
                    </div>
                </div>

                <!-- Terverifikasi -->
                <div class="bg-white/90 backdrop-blur-sm rounded-2xl p-4 shadow-[0_10px_30px_rgba(30,58,138,0.06)] border border-white flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-semibold text-slate-400 uppercase">Disetujui</p>
                        <p class="text-xl font-bold text-slate-900">{{ $totalDisetujui }}</p>
                    </div>
                </div>
            </div>

            <!-- Banner Kanan Bawah: Aksi Cepat Ajukan Prestasi / Karya -->
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#5B6EE1] via-[#4C5ED1] to-[#3B4CCA] p-5 text-white shadow-lg shadow-indigo-500/20 flex-1 flex flex-col justify-between min-h-[130px]">
                <div class="absolute -right-6 -top-6 w-28 h-28 rounded-full bg-white/15 blur-sm"></div>
                <div class="absolute right-8 -bottom-8 w-24 h-24 rounded-full bg-indigo-300/20"></div>
                <div class="relative z-10">
                    <p class="text-[10px] font-semibold tracking-wider uppercase text-indigo-100 mb-1">Portofolio Mahasiswa</p>
                    <h3 class="text-lg font-bold leading-snug">Punya Prestasi atau Karya Baru?</h3>
                </div>
                <div class="relative z-10 mt-3 flex flex-wrap items-center gap-2.5">
                    <a href="{{ Route::has('mahasiswa.prestasi.create') ? route('mahasiswa.prestasi.create') : (Route::has('mahasiswa.prestasi.index') ? route('mahasiswa.prestasi.index') : '#') }}" class="inline-block px-4 py-2 rounded-full bg-white text-[#5B6EE1] hover:bg-indigo-50 text-xs font-semibold shadow-sm transition">+ Ajukan Prestasi</a>
                    <a href="{{ Route::has('mahasiswa.karya.create') ? route('mahasiswa.karya.create') : (Route::has('mahasiswa.karya.index') ? route('mahasiswa.karya.index') : '#') }}" class="inline-block px-4 py-2 rounded-full bg-white/15 hover:bg-white/25 text-white text-xs font-semibold transition">+ Ajukan Karya</a>
                </div>
            </div>

        </div>
    </div>
@endsection