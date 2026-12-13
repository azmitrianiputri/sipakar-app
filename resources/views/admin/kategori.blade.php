@extends('layouts.app')

@section('title', 'Master Kategori')
@section('breadcrumb', 'Master & Arsip')
@section('page_title', 'Master Kategori')

@section('content')
<div x-data="{ 
        openAddModal: false,
        openEditModal: false,
        addJenis: 'prestasi',
        editData: { jenis: 'prestasi', id: '', nama: '', deskripsi: '' }
    }" class="space-y-6 mt-10">

    {{-- Alert Sukses / Error --}}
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

    @if(session('error'))
        <div x-data="{ show: true }" x-show="show"
            class="flex items-center justify-between px-4 py-3 rounded-2xl bg-rose-50/90 border border-rose-200 text-rose-700 text-sm shadow-xs">
            <div class="flex items-center gap-2.5">
                <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                <span>{{ session('error') }}</span>
            </div>
            <button @click="show = false" class="text-rose-500 hover:text-rose-700 font-bold cursor-pointer">&times;</button>
        </div>
    @endif

    {{-- Grid 2 Kolom: Kategori Prestasi & Kategori Karya --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">

        {{-- ===================================================== --}}
        {{-- KOLOM 1: KATEGORI PRESTASI                            --}}
        {{-- ===================================================== --}}
        <div class="bg-white/85 backdrop-blur-md rounded-3xl border border-white shadow-sm overflow-hidden">
            <div class="p-5 sm:p-6 border-b border-slate-100/80 flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <h2 class="text-base font-bold text-slate-800">Kategori Prestasi</h2>
                    <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-indigo-50 text-[#5B65DC]">
                        {{ $kategoriPrestasi->count() }}
                    </span>
                </div>

                <button @click="addJenis = 'prestasi'; openAddModal = true"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-[#5B65DC] hover:bg-[#4B55C8] text-white text-xs font-semibold rounded-xl shadow-xs transition cursor-pointer">
                    <span>+ Tambah</span>
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 text-[11px] uppercase tracking-wider text-slate-400 font-semibold">
                            <th class="py-3 px-6">Nama Kategori</th>
                            <th class="py-3 px-4 text-center">Dipakai</th>
                            <th class="py-3 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100/80 text-sm">
                        @forelse($kategoriPrestasi as $kat)
                            <tr class="hover:bg-indigo-50/30 transition">
                                <td class="py-3.5 px-6">
                                    <div class="font-semibold text-slate-800">{{ $kat->nama }}</div>
                                    <div class="text-xs text-slate-400 line-clamp-1">{{ $kat->deskripsi ?: 'Tidak ada deskripsi' }}</div>
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-slate-100 text-slate-600">
                                        {{ $kat->prestasi_count }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-6 text-right whitespace-nowrap">
                                    <button type="button"
                                        @click="editData = { jenis: 'prestasi', id: '{{ $kat->id }}', nama: '{{ addslashes($kat->nama) }}', deskripsi: `{{ addslashes($kat->deskripsi ?? '') }}` }; openEditModal = true"
                                        class="text-xs font-semibold text-[#5B65DC] hover:text-[#3E47B8] px-2 py-1 rounded-lg hover:bg-indigo-50 transition cursor-pointer">
                                        Edit
                                    </button>
                                    <form action="{{ route('admin.kategori.destroy', ['prestasi', $kat->id]) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Hapus kategori {{ addslashes($kat->nama) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-rose-500 hover:text-rose-700 px-2 py-1 rounded-lg hover:bg-rose-50 transition cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-10 text-center text-slate-400 text-xs">
                                    Belum ada kategori prestasi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ===================================================== --}}
        {{-- KOLOM 2: KATEGORI KARYA                               --}}
        {{-- ===================================================== --}}
        <div class="bg-white/85 backdrop-blur-md rounded-3xl border border-white shadow-sm overflow-hidden">
            <div class="p-5 sm:p-6 border-b border-slate-100/80 flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <h2 class="text-base font-bold text-slate-800">Kategori Karya</h2>
                    <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-indigo-50 text-[#5B65DC]">
                        {{ $kategoriKarya->count() }}
                    </span>
                </div>

                <button @click="addJenis = 'karya'; openAddModal = true"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-[#5B65DC] hover:bg-[#4B55C8] text-white text-xs font-semibold rounded-xl shadow-xs transition cursor-pointer">
                    <span>+ Tambah</span>
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 text-[11px] uppercase tracking-wider text-slate-400 font-semibold">
                            <th class="py-3 px-6">Nama Kategori</th>
                            <th class="py-3 px-4 text-center">Dipakai</th>
                            <th class="py-3 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100/80 text-sm">
                        @forelse($kategoriKarya as $kat)
                            <tr class="hover:bg-indigo-50/30 transition">
                                <td class="py-3.5 px-6">
                                    <div class="font-semibold text-slate-800">{{ $kat->nama }}</div>
                                    <div class="text-xs text-slate-400 line-clamp-1">{{ $kat->deskripsi ?: 'Tidak ada deskripsi' }}</div>
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-slate-100 text-slate-600">
                                        {{ $kat->karya_count }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-6 text-right whitespace-nowrap">
                                    <button type="button"
                                        @click="editData = { jenis: 'karya', id: '{{ $kat->id }}', nama: '{{ addslashes($kat->nama) }}', deskripsi: `{{ addslashes($kat->deskripsi ?? '') }}` }; openEditModal = true"
                                        class="text-xs font-semibold text-[#5B65DC] hover:text-[#3E47B8] px-2 py-1 rounded-lg hover:bg-indigo-50 transition cursor-pointer">
                                        Edit
                                    </button>
                                    <form action="{{ route('admin.kategori.destroy', ['karya', $kat->id]) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Hapus kategori {{ addslashes($kat->nama) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-rose-500 hover:text-rose-700 px-2 py-1 rounded-lg hover:bg-rose-50 transition cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-10 text-center text-slate-400 text-xs">
                                    Belum ada kategori karya.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    {{-- ========================================================= --}}
    {{-- MODAL TAMBAH KATEGORI                                     --}}
    {{-- ========================================================= --}}
    <template x-teleport="body">
        <div x-show="openAddModal" x-cloak x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-xs p-4">
            <div @click.away="openAddModal = false" class="bg-white rounded-3xl shadow-2xl border border-slate-100 w-full max-w-md overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/60">
                    <h3 class="text-base font-bold text-slate-800">
                        Tambah Kategori <span class="capitalize" x-text="addJenis"></span>
                    </h3>
                    <button @click="openAddModal = false" class="w-8 h-8 rounded-full flex items-center justify-center text-slate-400 hover:bg-slate-200/60 hover:text-slate-600 transition cursor-pointer">&times;</button>
                </div>

                <form :action="`/admin/kategori/${addJenis}`" method="POST" class="p-6 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Kategori <span class="text-rose-500">*</span></label>
                        <input type="text" name="nama" required placeholder="Masukkan nama kategori..."
                            class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Deskripsi (Opsional)</label>
                        <textarea name="deskripsi" rows="3" placeholder="Keterangan singkat kategori..."
                            class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30"></textarea>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex justify-end gap-2.5">
                        <button type="button" @click="openAddModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 text-xs font-semibold text-white bg-[#5B65DC] hover:bg-[#4B55C8] rounded-xl shadow-sm transition cursor-pointer">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </template>

    {{-- ========================================================= --}}
    {{-- MODAL EDIT KATEGORI                                       --}}
    {{-- ========================================================= --}}
    <template x-teleport="body">
        <div x-show="openEditModal" x-cloak x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-xs p-4">
            <div @click.away="openEditModal = false" class="bg-white rounded-3xl shadow-2xl border border-slate-100 w-full max-w-md overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/60">
                    <h3 class="text-base font-bold text-slate-800">
                        Edit Kategori <span class="capitalize" x-text="editData.jenis"></span>
                    </h3>
                    <button @click="openEditModal = false" class="w-8 h-8 rounded-full flex items-center justify-center text-slate-400 hover:bg-slate-200/60 hover:text-slate-600 transition cursor-pointer">&times;</button>
                </div>

                <form :action="`/admin/kategori/${editData.jenis}/${editData.id}`" method="POST" class="p-6 space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Kategori <span class="text-rose-500">*</span></label>
                        <input type="text" name="nama" x-model="editData.nama" required
                            class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Deskripsi (Opsional)</label>
                        <textarea name="deskripsi" x-model="editData.deskripsi" rows="3"
                            class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30"></textarea>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex justify-end gap-2.5">
                        <button type="button" @click="openEditModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 text-xs font-semibold text-white bg-[#5B65DC] hover:bg-[#4B55C8] rounded-xl shadow-sm transition cursor-pointer">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </template>

</div>
@endsection