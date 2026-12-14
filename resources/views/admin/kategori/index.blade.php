@extends('layouts.app')

@section('title', 'Master Kategori - SIPAKAR')
@section('page-subtitle', 'Panel Administrator')
@section('page-title', 'Master Kategori')

@section('content')
<div x-data="{
        activeTab: '{{ in_array($tab ?? 'prestasi', ['prestasi', 'karya']) ? ($tab ?? 'prestasi') : 'prestasi' }}',
        openAddModal: false,
        openEditModal: false,
        addJenis: 'prestasi',
        editData: { id: '', jenis: 'prestasi', nama: '', deskripsi: '' },

        triggerAdd(jenis) {
            this.addJenis = jenis;
            this.openAddModal = true;
        },
        triggerEdit(item, jenis) {
            this.editData = {
                id: item.id,
                jenis: jenis,
                nama: item.nama,
                deskripsi: item.deskripsi ?? ''
            };
            this.openEditModal = true;
        }
    }" class="space-y-6">

    {{-- Alert Notifikasi --}}
    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-5 py-3.5 text-xs font-semibold text-emerald-700 flex items-center justify-between">
            <span>{{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">&times;</button>
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-2xl bg-rose-50 border border-rose-200 px-5 py-3.5 text-xs font-semibold text-rose-700 flex items-center justify-between">
            <span>{{ session('error') }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700">&times;</button>
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-2xl bg-rose-50 border border-rose-200 px-5 py-3.5 text-xs font-semibold text-rose-700">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Header Tabs & Tombol Tambah --}}
    <div class="bg-white/90 backdrop-blur-md rounded-3xl p-5 shadow-sm border border-white/80 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        {{-- Switcher Tab --}}
        <div class="inline-flex bg-slate-100/90 p-1.5 rounded-2xl self-start">
            <button type="button"
                    @click="activeTab = 'prestasi'"
                    :class="activeTab === 'prestasi' ? 'bg-[#5B65DC] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                    class="px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2">
                <span>Kategori Prestasi</span>
                <span :class="activeTab === 'prestasi' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-600'"
                      class="px-2 py-0.5 rounded-full text-[10px]">
                    {{ $kategoriPrestasi->count() }}
                </span>
            </button>

            <button type="button"
                    @click="activeTab = 'karya'"
                    :class="activeTab === 'karya' ? 'bg-[#5B65DC] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                    class="px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2">
                <span>Kategori Karya</span>
                <span :class="activeTab === 'karya' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-600'"
                      class="px-2 py-0.5 rounded-full text-[10px]">
                    {{ $kategoriKarya->count() }}
                </span>
            </button>
        </div>

        {{-- Tombol Tambah Sesuai Tab Aktif --}}
        <div>
            <button type="button"
                    @click="triggerAdd(activeTab)"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-[#5B65DC] hover:bg-indigo-700 text-white text-xs font-bold shadow-md shadow-indigo-500/20 transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span x-text="activeTab === 'prestasi' ? 'Tambah Kategori Prestasi' : 'Tambah Kategori Karya'"></span>
            </button>
        </div>
    </div>

    {{-- TAB 1: TABEL KATEGORI PRESTASI --}}
    <div x-show="activeTab === 'prestasi'" class="bg-white/95 backdrop-blur-md rounded-3xl shadow-sm border border-white/80 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-slate-800">Daftar Kategori Prestasi</h2>
                <p class="text-[11px] text-slate-400 mt-0.5">Digunakan saat mahasiswa menginput data kejuaraan atau lomba.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400 bg-slate-50/60">
                        <th class="py-3.5 px-6 w-14">No</th>
                        <th class="py-3.5 px-4">Nama Kategori</th>
                        <th class="py-3.5 px-4">Deskripsi</th>
                        <th class="py-3.5 px-4 text-center">Jumlah Data</th>
                        <th class="py-3.5 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($kategoriPrestasi as $index => $item)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3.5 px-6 font-semibold text-slate-400">{{ $index + 1 }}</td>
                            <td class="py-3.5 px-4 font-bold text-slate-800">{{ $item->nama }}</td>
                            <td class="py-3.5 px-4 text-slate-500 max-w-md">{{ $item->deskripsi ?: '-' }}</td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2.5 py-1 rounded-full bg-indigo-50 text-[#5B65DC] font-bold text-[11px]">
                                    {{ $item->prestasi_count }} Prestasi
                                </span>
                            </td>
                            <td class="py-3.5 px-6 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <button type="button"
                                            @click='triggerEdit(@json($item), "prestasi")'
                                            class="px-3 py-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-600 font-semibold transition">
                                        Edit
                                    </button>
                                    <form action="{{ route('admin.kategori.destroy', ['jenis' => 'prestasi', 'id' => $item->id]) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus kategori {{ $item->nama }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-semibold transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-slate-400">
                                Belum ada data kategori prestasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- TAB 2: TABEL KATEGORI KARYA --}}
    <div x-show="activeTab === 'karya'" style="display: none;" class="bg-white/95 backdrop-blur-md rounded-3xl shadow-sm border border-white/80 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-slate-800">Daftar Kategori Karya</h2>
                <p class="text-[11px] text-slate-400 mt-0.5">Digunakan saat mahasiswa mengunggah portofolio aplikasi, desain, maupun publikasi.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400 bg-slate-50/60">
                        <th class="py-3.5 px-6 w-14">No</th>
                        <th class="py-3.5 px-4">Nama Kategori</th>
                        <th class="py-3.5 px-4">Deskripsi</th>
                        <th class="py-3.5 px-4 text-center">Jumlah Data</th>
                        <th class="py-3.5 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($kategoriKarya as $index => $item)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3.5 px-6 font-semibold text-slate-400">{{ $index + 1 }}</td>
                            <td class="py-3.5 px-4 font-bold text-slate-800">{{ $item->nama }}</td>
                            <td class="py-3.5 px-4 text-slate-500 max-w-md">{{ $item->deskripsi ?: '-' }}</td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2.5 py-1 rounded-full bg-sky-50 text-sky-600 font-bold text-[11px]">
                                    {{ $item->karya_count }} Karya
                                </span>
                            </td>
                            <td class="py-3.5 px-6 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <button type="button"
                                            @click='triggerEdit(@json($item), "karya")'
                                            class="px-3 py-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-600 font-semibold transition">
                                        Edit
                                    </button>
                                    <form action="{{ route('admin.kategori.destroy', ['jenis' => 'karya', 'id' => $item->id]) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus kategori {{ $item->nama }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-semibold transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-slate-400">
                                Belum ada data kategori karya.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- MODAL TAMBAH KATEGORI --}}
    <div x-show="openAddModal"
         style="display: none;"
         class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-xs p-4">
        <div @click.away="openAddModal = false"
             class="bg-white rounded-3xl w-full max-w-md p-6 shadow-2xl border border-slate-100 space-y-5">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-bold text-slate-800"
                    x-text="addJenis === 'prestasi' ? 'Tambah Kategori Prestasi' : 'Tambah Kategori Karya'"></h3>
                <button type="button" @click="openAddModal = false" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
            </div>

            <form :action="`{{ url('/admin/kategori') }}/${addJenis}`" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="jenis" :value="addJenis">

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Kategori <span class="text-rose-500">*</span></label>
                    <input type="text"
                           name="nama"
                           required
                           :placeholder="addJenis === 'prestasi' ? 'Contoh: Kompetisi Internasional' : 'Contoh: Gim & Media Interaktif'"
                           class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs focus:outline-none focus:border-[#5B65DC]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Deskripsi Singkat</label>
                    <textarea name="deskripsi"
                              rows="3"
                              placeholder="Jelaskan cakupan kategori ini..."
                              class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs focus:outline-none focus:border-[#5B65DC]"></textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="openAddModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold transition">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#5B65DC] hover:bg-indigo-700 text-white text-xs font-bold transition">
                        Simpan Kategori
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL EDIT KATEGORI --}}
    <div x-show="openEditModal"
         style="display: none;"
         class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-xs p-4">
        <div @click.away="openEditModal = false"
             class="bg-white rounded-3xl w-full max-w-md p-6 shadow-2xl border border-slate-100 space-y-5">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-bold text-slate-800"
                    x-text="editData.jenis === 'prestasi' ? 'Edit Kategori Prestasi' : 'Edit Kategori Karya'"></h3>
                <button type="button" @click="openEditModal = false" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
            </div>

            <form :action="`{{ url('/admin/kategori') }}/${editData.jenis}/${editData.id}`" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="jenis" :value="editData.jenis">

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Kategori <span class="text-rose-500">*</span></label>
                    <input type="text"
                           name="nama"
                           x-model="editData.nama"
                           required
                           class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs focus:outline-none focus:border-[#5B65DC]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Deskripsi Singkat</label>
                    <textarea name="deskripsi"
                              rows="3"
                              x-model="editData.deskripsi"
                              class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs focus:outline-none focus:border-[#5B65DC]"></textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="openEditModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold transition">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#5B65DC] hover:bg-indigo-700 text-white text-xs font-bold transition">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection