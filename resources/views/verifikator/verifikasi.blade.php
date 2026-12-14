@extends('layouts.app')

@section('title', 'Verifikasi Prestasi & Karya - SIPAKAR')
@section('page-subtitle', 'Panel Verifikator')
@section('page-title', 'Verifikasi Prestasi & Karya')

@section('content')
<div x-data="{
        activeTab: '{{ in_array($tab ?? 'prestasi', ['prestasi', 'karya']) ? ($tab ?? 'prestasi') : 'prestasi' }}',
        openDetail: false,
        detailItem: null,
        detailJenis: 'prestasi',
        statusKeputusan: 'disetujui',
        catatanVerifikasi: '',
        imageExts: ['jpg', 'jpeg', 'png', 'webp', 'gif'],

        bukaDetail(item, jenis) {
            this.detailItem = item;
            this.detailJenis = jenis;
            this.statusKeputusan = (item.status === 'disetujui' || item.status === 'ditolak') ? item.status : 'disetujui';
            this.catatanVerifikasi = '';
            this.openDetail = true;
        },
        fileUrl(path) {
            if (!path) return null;
            return '{{ asset('storage') }}/' + path;
        },
        isImage(path) {
            if (!path) return false;
            const ext = path.split('.').pop().toLowerCase();
            return this.imageExts.includes(ext);
        },
        fileExt(path) {
            if (!path) return '';
            return path.split('.').pop().toUpperCase();
        },
        actionUrl() {
            if (!this.detailItem) return '#';
            return '{{ url('/verifikator/verifikasi') }}/' + this.detailJenis + '/' + this.detailItem.id;
        }
    }" class="space-y-6">

    {{-- Notifikasi --}}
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

    {{-- Tab Switcher --}}
    <div class="bg-white/90 backdrop-blur-md rounded-3xl p-5 shadow-sm border border-white/80 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="inline-flex bg-slate-100/90 p-1.5 rounded-2xl self-start">
            <button type="button"
                    @click="activeTab = 'prestasi'"
                    :class="activeTab === 'prestasi' ? 'bg-[#5B65DC] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                    class="px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2">
                <span>Verifikasi Prestasi</span>
                <span :class="activeTab === 'prestasi' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-600'"
                      class="px-2 py-0.5 rounded-full text-[10px]">
                    {{ $prestasis->total() }}
                </span>
            </button>

            <button type="button"
                    @click="activeTab = 'karya'"
                    :class="activeTab === 'karya' ? 'bg-[#5B65DC] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                    class="px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2">
                <span>Verifikasi Karya</span>
                <span :class="activeTab === 'karya' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-600'"
                      class="px-2 py-0.5 rounded-full text-[10px]">
                    {{ $karyas->total() }}
                </span>
            </button>
        </div>
    </div>

    {{-- TAB 1: TABEL VERIFIKASI PRESTASI --}}
    <div x-show="activeTab === 'prestasi'" class="bg-white/95 backdrop-blur-md rounded-3xl shadow-sm border border-white/80 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100">
            <h2 class="text-sm font-bold text-slate-800">Daftar Pengajuan Prestasi</h2>
            <p class="text-[11px] text-slate-400 mt-0.5">Klik Detail pada baris data untuk melihat bukti & memverifikasi.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400 bg-slate-50/60">
                        <th class="py-3.5 px-6 w-14">No</th>
                        <th class="py-3.5 px-4">Mahasiswa</th>
                        <th class="py-3.5 px-4">Nama Prestasi</th>
                        <th class="py-3.5 px-4">Kategori & Tingkat</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($prestasis as $index => $p)
                        @php
                            $badgeClass = match($p->status) {
                                'disetujui' => 'bg-emerald-50 text-emerald-700',
                                'ditolak'   => 'bg-rose-50 text-rose-700',
                                default     => 'bg-amber-50 text-amber-700',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3.5 px-6 font-semibold text-slate-400">{{ $prestasis->firstItem() + $index }}</td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-800">{{ $p->user->name ?? 'Mahasiswa' }}</div>
                                <div class="text-[11px] text-slate-400">{{ $p->user->nim ?? '-' }} • {{ $p->user->angkatan ?? '-' }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-800">{{ $p->nama_prestasi }}</div>
                                <div class="text-[11px] text-slate-500">{{ $p->peringkat }} • {{ $p->penyelenggara }} ({{ $p->tahun }})</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-semibold text-slate-700">{{ $p->kategori->nama ?? '-' }}</div>
                                <div class="text-[11px] text-slate-400 capitalize">{{ $p->tingkat }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2.5 py-1 rounded-full font-bold text-[11px] capitalize {{ $badgeClass }}">
                                    {{ $p->status ?? 'menunggu' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-6 text-right whitespace-nowrap">
                                <button type="button"
                                        @click='bukaDetail(@json($p), "prestasi")'
                                        class="px-3.5 py-1.5 rounded-xl bg-indigo-50 hover:bg-[#5B65DC] text-[#5B65DC] hover:text-white font-semibold transition">
                                    Detail
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-slate-400">
                                Belum ada data pengajuan prestasi.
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

    {{-- TAB 2: TABEL VERIFIKASI KARYA --}}
    <div x-show="activeTab === 'karya'" style="display: none;" class="bg-white/95 backdrop-blur-md rounded-3xl shadow-sm border border-white/80 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100">
            <h2 class="text-sm font-bold text-slate-800">Daftar Pengajuan Karya</h2>
            <p class="text-[11px] text-slate-400 mt-0.5">Klik Detail pada baris data untuk melihat lampiran karya & memverifikasi.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400 bg-slate-50/60">
                        <th class="py-3.5 px-6 w-14">No</th>
                        <th class="py-3.5 px-4">Mahasiswa</th>
                        <th class="py-3.5 px-4">Judul Karya</th>
                        <th class="py-3.5 px-4">Kategori & Tahun</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($karyas as $index => $k)
                        @php
                            $badgeClass = match($k->status) {
                                'disetujui' => 'bg-emerald-50 text-emerald-700',
                                'ditolak'   => 'bg-rose-50 text-rose-700',
                                default     => 'bg-amber-50 text-amber-700',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3.5 px-6 font-semibold text-slate-400">{{ $karyas->firstItem() + $index }}</td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-800">{{ $k->user->name ?? 'Mahasiswa' }}</div>
                                <div class="text-[11px] text-slate-400">{{ $k->user->nim ?? '-' }} • {{ $k->user->angkatan ?? '-' }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-800">{{ $k->judul_karya }}</div>
                                <div class="text-[11px] text-slate-500">Sumber: {{ $k->sumber_karya ?: '-' }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-semibold text-slate-700">{{ $k->kategori->nama ?? '-' }}</div>
                                <div class="text-[11px] text-slate-400">Tahun {{ $k->tahun_pembuatan }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2.5 py-1 rounded-full font-bold text-[11px] capitalize {{ $badgeClass }}">
                                    {{ $k->status ?? 'menunggu' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-6 text-right whitespace-nowrap">
                                <button type="button"
                                        @click='bukaDetail(@json($k), "karya")'
                                        class="px-3.5 py-1.5 rounded-xl bg-indigo-50 hover:bg-[#5B65DC] text-[#5B65DC] hover:text-white font-semibold transition">
                                    Detail
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-slate-400">
                                Belum ada data pengajuan karya.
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

    {{-- MODAL DETAIL & VERIFIKASI --}}
    <div x-show="openDetail"
         style="display: none;"
         class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4 overflow-y-auto">
        <div @click.away="openDetail = false"
             x-if="detailItem"
             class="bg-white rounded-3xl w-full max-w-3xl p-6 sm:p-7 shadow-2xl border border-slate-100 space-y-6 my-auto">

            {{-- Header Modal --}}
            <div class="flex items-start justify-between gap-4 border-b border-slate-100 pb-4">
                <div>
                    <span class="inline-block px-2.5 py-0.5 rounded-full bg-indigo-50 text-[#5B65DC] text-[10px] font-bold uppercase"
                          x-text="detailJenis === 'prestasi' ? 'Detail Pengajuan Prestasi' : 'Detail Pengajuan Karya'"></span>
                    <h3 class="text-lg font-extrabold text-slate-900 mt-1"
                        x-text="detailJenis === 'prestasi' ? detailItem.nama_prestasi : detailItem.judul_karya"></h3>
                    <p class="text-xs text-slate-500 mt-0.5">
                        <span class="font-semibold text-slate-700" x-text="detailItem.user?.name ?? 'Mahasiswa'"></span>
                        <template x-if="detailItem.user?.nim">
                            <span x-text="' • NIM ' + detailItem.user.nim"></span>
                        </template>
                        <template x-if="detailItem.user?.angkatan">
                            <span x-text="' • Angkatan ' + detailItem.user.angkatan"></span>
                        </template>
                    </p>
                </div>
                <button type="button"
                        @click="openDetail = false"
                        class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center text-base font-bold transition">
                    &times;
                </button>
            </div>

            {{-- Konten Detail: Pratinjau File + Metadata & Deskripsi --}}
            <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
                <div class="md:col-span-5 space-y-2.5">
                    <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">
                        <span x-text="detailJenis === 'prestasi' ? 'File Bukti Prestasi' : 'File / Lampiran Karya'"></span>
                    </span>

                    <template x-if="(detailJenis === 'prestasi' ? detailItem.file_bukti : detailItem.file_karya) && isImage(detailJenis === 'prestasi' ? detailItem.file_bukti : detailItem.file_karya)">
                        <div class="space-y-2">
                            <div class="rounded-2xl overflow-hidden border border-slate-200 bg-slate-50 aspect-[4/3]">
                                <img :src="fileUrl(detailJenis === 'prestasi' ? detailItem.file_bukti : detailItem.file_karya)"
                                     :alt="detailJenis === 'prestasi' ? detailItem.nama_prestasi : detailItem.judul_karya"
                                     class="w-full h-full object-cover">
                            </div>
                            <a :href="fileUrl(detailJenis === 'prestasi' ? detailItem.file_bukti : detailItem.file_karya)"
                               target="_blank"
                               class="inline-block text-[11px] font-semibold text-[#5B65DC] hover:underline">
                                Buka gambar ukuran penuh &nearr;
                            </a>
                        </div>
                    </template>

                    <template x-if="(detailJenis === 'prestasi' ? detailItem.file_bukti : detailItem.file_karya) && !isImage(detailJenis === 'prestasi' ? detailItem.file_bukti : detailItem.file_karya)">
                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5 text-center space-y-3">
                            <p class="text-xs font-bold text-slate-700"
                               x-text="'Berkas ' + fileExt(detailJenis === 'prestasi' ? detailItem.file_bukti : detailItem.file_karya)"></p>
                            <p class="text-[11px] text-slate-500">Pratinjau langsung tidak tersedia untuk format ini.</p>
                            <a :href="fileUrl(detailJenis === 'prestasi' ? detailItem.file_bukti : detailItem.file_karya)"
                               target="_blank"
                               class="inline-flex items-center px-4 py-2 rounded-xl bg-[#5B65DC] hover:bg-indigo-700 text-white text-xs font-bold transition">
                                Buka / Unduh File
                            </a>
                        </div>
                    </template>

                    <template x-if="!(detailJenis === 'prestasi' ? detailItem.file_bukti : detailItem.file_karya)">
                        <div class="rounded-2xl border border-slate-100 bg-slate-50 p-6 text-center text-xs text-slate-400">
                            Tidak ada file yang diunggah.
                        </div>
                    </template>
                </div>

                <div class="md:col-span-7 space-y-4 text-xs">
                    <div class="grid grid-cols-2 gap-3">
                        <div class="bg-slate-50 rounded-2xl p-3">
                            <span class="text-[10px] font-bold uppercase text-slate-400 block">Kategori</span>
                            <span class="font-bold text-slate-800 mt-0.5 block" x-text="detailItem.kategori?.nama ?? '-'"></span>
                        </div>
                        <div class="bg-slate-50 rounded-2xl p-3">
                            <span class="text-[10px] font-bold uppercase text-slate-400 block">Status Saat Ini</span>
                            <span class="font-bold text-slate-800 capitalize mt-0.5 block" x-text="detailItem.status ?? 'menunggu'"></span>
                        </div>

                        <template x-if="detailJenis === 'prestasi'">
                            <div class="bg-slate-50 rounded-2xl p-3">
                                <span class="text-[10px] font-bold uppercase text-slate-400 block">Peringkat & Tingkat</span>
                                <span class="font-bold text-slate-800 mt-0.5 block"
                                      x-text="(detailItem.peringkat ?? '-') + ' • ' + (detailItem.tingkat ?? '-')"></span>
                            </div>
                        </template>

                        <template x-if="detailJenis === 'prestasi'">
                            <div class="bg-slate-50 rounded-2xl p-3">
                                <span class="text-[10px] font-bold uppercase text-slate-400 block">Penyelenggara & Tahun</span>
                                <span class="font-bold text-slate-800 mt-0.5 block"
                                      x-text="(detailItem.penyelenggara ?? '-') + ' (' + (detailItem.tahun ?? '-') + ')'"></span>
                            </div>
                        </template>

                        <template x-if="detailJenis === 'karya'">
                            <div class="bg-slate-50 rounded-2xl p-3">
                                <span class="text-[10px] font-bold uppercase text-slate-400 block">Sumber Karya</span>
                                <span class="font-bold text-slate-800 mt-0.5 block" x-text="detailItem.sumber_karya ?? '-'"></span>
                            </div>
                        </template>

                        <template x-if="detailJenis === 'karya'">
                            <div class="bg-slate-50 rounded-2xl p-3">
                                <span class="text-[10px] font-bold uppercase text-slate-400 block">Tahun Pembuatan</span>
                                <span class="font-bold text-slate-800 mt-0.5 block" x-text="detailItem.tahun_pembuatan ?? '-'"></span>
                            </div>
                        </template>
                    </div>

                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Deskripsi</span>
                        <div class="bg-slate-50 rounded-2xl p-3.5 text-slate-600 leading-relaxed whitespace-pre-line max-h-32 overflow-y-auto"
                             x-text="detailItem.deskripsi || 'Tidak ada deskripsi tambahan.'"></div>
                    </div>
                </div>
            </div>

            {{-- Form Keputusan Verifikasi --}}
            <form :action="actionUrl()" method="POST" class="space-y-4 pt-4 border-t border-slate-100">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-start">
                    <div class="sm:col-span-4">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Keputusan Verifikasi</label>
                        <select name="status"
                                x-model="statusKeputusan"
                                class="w-full px-3.5 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold text-slate-800 focus:outline-none focus:border-[#5B65DC]">
                            <option value="disetujui">Setujui (Publikasikan)</option>
                            <option value="ditolak">Tolak Pengajuan</option>
                        </select>
                    </div>

                    <div class="sm:col-span-8">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Catatan Verifikator (Opsional)</label>
                        <input type="text"
                               name="catatan"
                               x-model="catatanVerifikasi"
                               placeholder="Contoh: Sertifikat valid / Lampiran kurang jelas..."
                               class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs focus:outline-none focus:border-[#5B65DC]">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 pt-1">
                    <button type="button"
                            @click="openDetail = false"
                            class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold transition">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-5 py-2 rounded-xl bg-[#5B65DC] hover:bg-indigo-700 text-white text-xs font-bold shadow-md shadow-indigo-500/20 transition">
                        Simpan Verifikasi
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection