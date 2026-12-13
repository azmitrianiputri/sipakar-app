@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard')

@section('content')
    <!-- Grid Dashboard 2 Kolom -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 flex-1 min-h-0 mt-10">

        <!-- Kolom Kiri (7 Kolom): Sorotan Pengumuman/Agenda + Antrean Verifikasi Terbaru -->
        <div class="lg:col-span-7 flex flex-col gap-5 min-h-0">

            <!-- Card Bawah: Antrean Verifikasi Terbaru -->
            <div class="bg-white/90 backdrop-blur-sm rounded-2xl p-5 shadow-[0_10px_30px_rgba(30,58,138,0.06)] border border-white flex-1 flex flex-col justify-between min-h-0">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-2">
                            <h2 class="text-sm font-bold text-slate-800">Pengajuan Terbaru</h2>
                            <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-700 text-[10px] font-bold">
                                {{ $totalPending ?? 5 }} Pending
                            </span>
                        </div>
                        <a href="{{ Route::has('admin.verifikasi.index') ? route('admin.verifikasi.index') : '#' }}" class="text-xs font-medium text-[#5B6EE1] hover:underline">Lihat semua</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="text-[10px] font-semibold text-slate-400 uppercase border-b border-slate-100">
                                    <th class="pb-2">Mahasiswa</th>
                                    <th class="pb-2">Judul & Kategori</th>
                                    <th class="pb-2 text-center">Jenis</th>
                                    <th class="pb-2 text-center">Status</th>
                                    <th class="pb-2 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs">
                                @forelse($pengajuanTerbaru ?? [] as $item)
                                    <tr class="hover:bg-indigo-50/40 transition">
                                        <td class="py-2.5">
                                            <p class="font-semibold text-slate-800">{{ $item->mahasiswa->name }}</p>
                                            <p class="text-[10px] text-slate-400">{{ $item->mahasiswa->nim }}</p>
                                        </td>
                                        <td class="py-2.5">
                                            <p class="font-medium text-slate-700 line-clamp-1">{{ $item->judul }}</p>
                                            <p class="text-[10px] text-slate-400">{{ $item->kategori->nama ?? '-' }}</p>
                                        </td>
                                        <td class="py-2.5 text-center">
                                            <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold {{ $item->jenis === 'prestasi' ? 'bg-indigo-50 text-[#5B6EE1]' : 'bg-sky-50 text-sky-600' }}">
                                                {{ ucfirst($item->jenis) }}
                                            </span>
                                        </td>
                                        <td class="py-2.5 text-center">
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-50 text-amber-600">
                                                Pending
                                            </span>
                                        </td>
                                        <td class="py-2.5 text-right">
                                            <a href="{{ Route::has('admin.verifikasi.show') ? route('admin.verifikasi.show', $item->id) : '#' }}" class="text-xs font-semibold text-[#5B6EE1] hover:underline">Periksa</a>
                                        </td>
                                    </tr>
                                @empty
                                    <!-- Contoh Data Dummy (Hapus jika data dinamis sudah dihubungkan) -->
                                    <tr class="hover:bg-indigo-50/40 transition">
                                        <td class="py-2.5">
                                            <p class="font-semibold text-slate-800">Rizky Pratama</p>
                                            <p class="text-[10px] text-slate-400">22041110012</p>
                                        </td>
                                        <td class="py-2.5">
                                            <p class="font-medium text-slate-700">Juara 1 Gemastik Divisi Keamanan Siber</p>
                                            <p class="text-[10px] text-slate-400">Kompetisi Nasional</p>
                                        </td>
                                        <td class="py-2.5 text-center"><span class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-indigo-50 text-[#5B6EE1]">Prestasi</span></td>
                                        <td class="py-2.5 text-center"><span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-50 text-amber-600">Pending</span></td>
                                        <td class="py-2.5 text-right"><a href="#" class="text-xs font-semibold text-[#5B6EE1] hover:underline">Periksa</a></td>
                                    </tr>
                                    <tr class="hover:bg-indigo-50/40 transition">
                                        <td class="py-2.5">
                                            <p class="font-semibold text-slate-800">Nabila Putri</p>
                                            <p class="text-[10px] text-slate-400">23041110045</p>
                                        </td>
                                        <td class="py-2.5">
                                            <p class="font-medium text-slate-700">Aplikasi Deteksi Dini Penyakit Padi Berbasis AI</p>
                                            <p class="text-[10px] text-slate-400">Perangkat Lunak & HKI</p>
                                        </td>
                                        <td class="py-2.5 text-center"><span class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-sky-50 text-sky-600">Karya</span></td>
                                        <td class="py-2.5 text-center"><span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-50 text-amber-600">Pending</span></td>
                                        <td class="py-2.5 text-right"><a href="#" class="text-xs font-semibold text-[#5B6EE1] hover:underline">Periksa</a></td>
                                    </tr>
                                    <tr class="hover:bg-indigo-50/40 transition">
                                        <td class="py-2.5">
                                            <p class="font-semibold text-slate-800">Dimas Saputra</p>
                                            <p class="text-[10px] text-slate-400">21041110089</p>
                                        </td>
                                        <td class="py-2.5">
                                            <p class="font-medium text-slate-700">Finalis PKM-KC Tingkat Nasional</p>
                                            <p class="text-[10px] text-slate-400">Karsa Cipta</p>
                                        </td>
                                        <td class="py-2.5 text-center"><span class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-indigo-50 text-[#5B6EE1]">Prestasi</span></td>
                                        <td class="py-2.5 text-center"><span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-50 text-amber-600">Pending</span></td>
                                        <td class="py-2.5 text-right"><a href="#" class="text-xs font-semibold text-[#5B6EE1] hover:underline">Periksa</a></td>
                                    </tr>
                                    <tr class="hover:bg-indigo-50/40 transition">
                                        <td class="py-2.5">
                                            <p class="font-semibold text-slate-800">Aulia Rahma</p>
                                            <p class="text-[10px] text-slate-400">22041110031</p>
                                        </td>
                                        <td class="py-2.5">
                                            <p class="font-medium text-slate-700">Publikasi Jurnal Sinta 2 - Analisis Sentimen</p>
                                            <p class="text-[10px] text-slate-400">Publikasi Ilmiah</p>
                                        </td>
                                        <td class="py-2.5 text-center"><span class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-sky-50 text-sky-600">Karya</span></td>
                                        <td class="py-2.5 text-center"><span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-50 text-amber-600">Pending</span></td>
                                        <td class="py-2.5 text-right"><a href="#" class="text-xs font-semibold text-[#5B6EE1] hover:underline">Periksa</a></td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan (5 Kolom): Statistik Verifikasi + 4 Metric Cards + Banner Laporan -->
        <div class="lg:col-span-5 flex flex-col gap-5 min-h-0">

            <!-- Card Atas: Rasio Status Pengajuan -->
            <div class="bg-white/90 backdrop-blur-sm rounded-2xl p-5 shadow-[0_10px_30px_rgba(30,58,138,0.06)] border border-white">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-sm font-bold text-slate-800">Statistik Pengajuan</h2>
                    <a href="{{ Route::has('admin.pengajuan.index') ? route('admin.pengajuan.index') : '#' }}" class="text-xs font-medium text-[#5B6EE1] hover:underline">Detail pengajuan</a>
                </div>
                <!-- Progress Bar Proporsi Status -->
                <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden flex mb-4">
                    <div class="bg-[#5B6EE1] h-full" style="width: {{ $persenDisetujui ?? 72 }}%" title="Disetujui"></div>
                    <div class="bg-amber-400 h-full" style="width: {{ $persenPending ?? 18 }}%" title="Pending"></div>
                    <div class="bg-rose-400 h-full" style="width: {{ $persenDitolak ?? 10 }}%" title="Ditolak"></div>
                </div>
                <div class="grid grid-cols-4 divide-x divide-slate-100 text-center">
                    <div>
                        <p class="text-[10px] font-semibold text-slate-400 uppercase">Total</p>
                        <p class="text-base font-bold text-slate-800 mt-0.5">{{ $totalPengajuan ?? 148 }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-semibold text-slate-400 uppercase">Disetujui</p>
                        <p class="text-base font-bold text-[#5B6EE1] mt-0.5">{{ $totalDisetujui ?? 107 }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-semibold text-slate-400 uppercase">Pending</p>
                        <p class="text-base font-bold text-amber-500 mt-0.5">{{ $totalPending ?? 26 }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-semibold text-slate-400 uppercase">Ditolak</p>
                        <p class="text-base font-bold text-rose-500 mt-0.5">{{ $totalDitolak ?? 15 }}</p>
                    </div>
                </div>
            </div>

            <!-- Grid 4 Kartu Statistik Utama -->
            <div class="grid grid-cols-2 gap-4">
                <!-- Total Prestasi -->
                <a href="{{ Route::has('admin.prestasi.index') ? route('admin.prestasi.index') : '#' }}" class="bg-white/90 backdrop-blur-sm rounded-2xl p-4 shadow-[0_10px_30px_rgba(30,58,138,0.06)] border border-white flex items-center gap-3.5 hover:border-indigo-200 transition">
                    <div class="w-10 h-10 rounded-xl bg-indigo-100 text-[#5B6EE1] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" /></svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-semibold text-slate-400 uppercase">Data Prestasi</p>
                        <p class="text-xl font-bold text-slate-900">{{ $totalPrestasi ?? 64 }}</p>
                    </div>
                </a>

                <!-- Total Karya -->
                <a href="{{ Route::has('admin.karya.index') ? route('admin.karya.index') : '#' }}" class="bg-white/90 backdrop-blur-sm rounded-2xl p-4 shadow-[0_10px_30px_rgba(30,58,138,0.06)] border border-white flex items-center gap-3.5 hover:border-sky-200 transition">
                    <div class="w-10 h-10 rounded-xl bg-sky-100 text-sky-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" /></svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-semibold text-slate-400 uppercase">Data Karya</p>
                        <p class="text-xl font-bold text-slate-900">{{ $totalKarya ?? 43 }}</p>
                    </div>
                </a>

                <!-- Total Mahasiswa -->
                <a href="{{ Route::has('admin.mahasiswa.index') ? route('admin.mahasiswa.index') : '#' }}" class="bg-white/90 backdrop-blur-sm rounded-2xl p-4 shadow-[0_10px_30px_rgba(30,58,138,0.06)] border border-white flex items-center gap-3.5 hover:border-violet-200 transition">
                    <div class="w-10 h-10 rounded-xl bg-violet-100 text-violet-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" /></svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-semibold text-slate-400 uppercase">Mahasiswa</p>
                        <p class="text-xl font-bold text-slate-900">{{ $totalMahasiswa ?? 312 }}</p>
                    </div>
                </a>

                <!-- Total Verifikator -->
                <a href="{{ Route::has('admin.verifikator.index') ? route('admin.verifikator.index') : '#' }}" class="bg-white/90 backdrop-blur-sm rounded-2xl p-4 shadow-[0_10px_30px_rgba(30,58,138,0.06)] border border-white flex items-center gap-3.5 hover:border-emerald-200 transition">
                    <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-semibold text-slate-400 uppercase">Verifikator</p>
                        <p class="text-xl font-bold text-slate-900">{{ $totalVerifikator ?? 8 }}</p>
                    </div>
                </a>
            </div>

            <!-- Banner Kanan Bawah: Rekap & Laporan Akreditasi -->
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#5B6EE1] via-[#4C5ED1] to-[#3B4CCA] p-5 text-white shadow-lg shadow-indigo-500/20 flex-1 flex flex-col justify-between min-h-[130px]">
                <div class="absolute -right-6 -top-6 w-28 h-28 rounded-full bg-white/15 blur-sm"></div>
                <div class="absolute right-8 -bottom-8 w-24 h-24 rounded-full bg-indigo-300/20"></div>
                <div class="relative z-10">
                    <p class="text-[10px] font-semibold tracking-wider uppercase text-indigo-100 mb-1">Arsip & Akreditasi</p>
                    <h3 class="text-lg font-bold leading-snug">Unduh Rekap Laporan Prestasi & Karya</h3>
                </div>
                <div class="relative z-10 mt-3 flex items-center gap-2.5">
                    <a href="{{ Route::has('admin.laporan.index') ? route('admin.laporan.index') : '#' }}" class="inline-block px-4 py-2 rounded-full bg-white text-[#5B6EE1] hover:bg-indigo-50 text-xs font-semibold shadow-sm transition">Buka Laporan</a>
                    <a href="{{ Route::has('admin.kategori.index') ? route('admin.kategori.index') : '#' }}" class="inline-block px-4 py-2 rounded-full bg-white/15 hover:bg-white/25 text-white text-xs font-semibold transition">Master Kategori</a>
                </div>
            </div>

        </div>
    </div>
@endsection