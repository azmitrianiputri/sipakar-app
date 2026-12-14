@extends('layouts.app')

@section('title', 'Riwayat Verifikasi')
@section('breadcrumb', 'Log Keputusan')
@section('page_title', 'Riwayat Verifikasi')

@section('content')
<div class="space-y-6">

    {{-- Filter Bar --}}
    <div class="bg-white/85 backdrop-blur-md rounded-3xl border border-white shadow-sm p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="flex items-center gap-1.5 bg-slate-100/80 p-1 rounded-2xl w-fit">
            <a href="{{ route('verifikator.riwayat.index', array_filter(['search' => request('search')])) }}"
               class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition {{ !request('status') ? 'bg-white text-[#5B65DC] shadow-xs' : 'text-slate-500' }}">
                Semua Log
            </a>
            <a href="{{ route('verifikator.riwayat.index', array_filter(['status' => 'disetujui', 'search' => request('search')])) }}"
               class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition {{ request('status') === 'disetujui' ? 'bg-white text-emerald-600 shadow-xs' : 'text-slate-500' }}">
                Disetujui
            </a>
            <a href="{{ route('verifikator.riwayat.index', array_filter(['status' => 'ditolak', 'search' => request('search')])) }}"
               class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition {{ request('status') === 'ditolak' ? 'bg-white text-rose-600 shadow-xs' : 'text-slate-500' }}">
                Ditolak
            </a>
        </div>

        <form method="GET" action="{{ route('verifikator.riwayat.index') }}" class="flex items-center gap-2">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul, mahasiswa, catatan..."
                class="w-64 px-3.5 py-2 text-xs bg-slate-50/80 border border-slate-200/80 rounded-xl text-slate-700 focus:bg-white focus:outline-none">
        </form>
    </div>

    {{-- Tabel Riwayat --}}
    <div class="bg-white/85 backdrop-blur-md rounded-3xl border border-white shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400 bg-slate-50/50">
                        <th class="py-3.5 px-6">Waktu Verifikasi</th>
                        <th class="py-3.5 px-4">Mahasiswa</th>
                        <th class="py-3.5 px-4">Item Portofolio</th>
                        <th class="py-3.5 px-4">Keputusan</th>
                        <th class="py-3.5 px-4">Catatan</th>
                        <th class="py-3.5 px-6">Verifikator</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($riwayats as $log)
                        @php
                            $isPrestasi = $log->diverifikasi_type === \App\Models\Prestasi::class;
                            $target = $log->diverifikasi;
                            $judul  = $isPrestasi ? ($target->nama_prestasi ?? '-') : ($target->judul_karya ?? '-');
                            $mhs    = $target->user->name ?? '-';
                            $nim    = $target->user->nim ?? '-';
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3.5 px-6 text-slate-500 whitespace-nowrap">
                                {{ ($log->tanggal_verifikasi ?? $log->created_at)?->format('d M Y, H:i') }}
                            </td>
                            <td class="py-3.5 px-4">
                                <p class="font-bold text-slate-800">{{ $mhs }}</p>
                                <p class="text-[11px] text-slate-400">NIM {{ $nim }}</p>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase {{ $isPrestasi ? 'bg-indigo-50 text-[#5B65DC]' : 'bg-sky-50 text-sky-600' }}">
                                    {{ $isPrestasi ? 'Prestasi' : 'Karya' }}
                                </span>
                                <p class="font-semibold text-slate-800 mt-1 line-clamp-1">{{ $judul }}</p>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $log->status === 'disetujui' ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }}">
                                    {{ ucfirst($log->status) }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600 max-w-xs">
                                {{ $log->catatan ?: '-' }}
                            </td>
                            <td class="py-3.5 px-6 font-medium text-slate-700">
                                {{ $log->verifikator->name ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">
                                Belum ada riwayat verifikasi tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($riwayats->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $riwayats->links() }}
            </div>
        @endif
    </div>

</div>
@endsection