@extends('layouts.app')

@section('title', 'Prestasi Saya')
@section('breadcrumb', 'Portofolio Mahasiswa')
@section('page_title', 'Prestasi Saya')

@section('content')
<div x-data="{
        openCreateModal: {{ request()->boolean('tambah') ? 'true' : 'false' }},
        openEditModal: false,
        openDetailModal: false,
        openDeleteModal: false,
        editUrl: '',
        deleteUrl: '',
        deleteName: '',
        formEdit: {
            kategori_prestasi_id: '',
            nama_prestasi: '',
            penyelenggara: '',
            tingkat: 'Nasional',
            peringkat: '',
            tahun: '{{ date('Y') }}',
            deskripsi: '',
            file_url: ''
        },
        detail: {}
    }" class="space-y-6 mt-10">

    {{-- Flash Alert --}}
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50/90 border border-emerald-200 text-emerald-700 text-xs font-medium flex items-center justify-between">
            <span>{{ session('success') }}</span>
            <button @click="$el.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 font-bold cursor-pointer">&times;</button>
        </div>
    @endif

    @if(session('error') || $errors->any())
        <div class="p-4 rounded-2xl bg-rose-50/90 border border-rose-200 text-rose-700 text-xs font-medium">
            @if(session('error'))
                <p>{{ session('error') }}</p>
            @else
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    @endif

    {{-- Baris Statistik Ringkas & Tombol Tambah --}}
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
                <span class="text-slate-400">Total Poin Sah:</span>
                <span class="font-bold text-[#5B65DC] ml-1">{{ number_format($totalPoin) }} Poin</span>
            </div>
        </div>

        <button type="button" @click="openCreateModal = true"
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-[#5B65DC] hover:bg-[#4B55C8] text-white text-xs font-semibold shadow-sm transition cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            <span>Ajukan Prestasi Baru</span>
        </button>
    </div>

    {{-- Kartu Utama Tabel Prestasi --}}
    <div class="bg-white/85 backdrop-blur-md rounded-3xl border border-white shadow-sm overflow-hidden">

        {{-- Toolbar Pencarian & Filter --}}
        <div class="p-5 sm:p-6 border-b border-slate-100/80 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-2.5">
                <h2 class="text-base font-bold text-slate-800">Daftar Prestasi Saya</h2>
                <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-indigo-50 text-[#5B65DC]">
                    {{ $prestasis->total() }} Item
                </span>
            </div>

            <form method="GET" action="{{ route('mahasiswa.prestasi.index') }}" class="flex flex-wrap items-center gap-2.5">
                <div class="relative flex-1 sm:w-60">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0Z"/>
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari prestasi atau penyelenggara..."
                        class="w-full pl-9 pr-3.5 py-2 text-xs bg-slate-50/80 border border-slate-200/80 rounded-xl text-slate-700 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30 focus:border-[#5B65DC] transition">
                </div>

                <select name="status" onchange="this.form.submit()"
                    class="px-3 py-2 text-xs bg-slate-50/80 border border-slate-200/80 rounded-xl text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30">
                    <option value="">Semua Status</option>
                    <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>

                @if(request('search') || request('status'))
                    <a href="{{ route('mahasiswa.prestasi.index') }}" class="px-2.5 py-2 text-xs font-medium text-slate-500 hover:text-slate-800">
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
                        <th class="py-3.5 pl-6 pr-4">Nama Prestasi</th>
                        <th class="py-3.5 px-4">Tingkat & Capaian</th>
                        <th class="py-3.5 px-4 text-center">Tahun</th>
                        <th class="py-3.5 px-4 text-center">Poin</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 pl-4 pr-8 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100/80 text-sm">
                    @forelse($prestasis as $p)
                        @php $logTerakhir = $p->verifikasi->last(); @endphp
                        <tr class="hover:bg-indigo-50/30 transition">
                            <td class="py-4 pl-6 pr-4 max-w-xs">
                                <div class="font-semibold text-slate-800 line-clamp-1" title="{{ $p->nama_prestasi }}">{{ $p->nama_prestasi }}</div>
                                <div class="text-xs text-slate-400">{{ $p->kategori->nama ?? '-' }} • {{ $p->penyelenggara }}</div>
                                @if($p->status === 'ditolak' && $logTerakhir?->catatan)
                                    <div class="text-[11px] text-rose-500 mt-1 line-clamp-1">
                                        Catatan: {{ $logTerakhir->catatan }}
                                    </div>
                                @endif
                            </td>
                            <td class="py-4 px-4">
                                <span class="px-2.5 py-0.5 text-xs font-semibold rounded-md bg-indigo-50 text-[#5B65DC]">{{ $p->peringkat }}</span>
                                <div class="text-[11px] text-slate-500 mt-1">{{ $p->tingkat }}</div>
                            </td>
                            <td class="py-4 px-4 text-center text-xs font-semibold text-slate-600">
                                {{ $p->tahun ?? '-' }}
                            </td>
                            <td class="py-4 px-4 text-center">
                                <span class="px-2.5 py-0.5 text-xs font-bold rounded-full {{ $p->status === 'disetujui' ? 'bg-amber-50 text-amber-600' : 'bg-slate-100 text-slate-400' }}">
                                    {{ $p->status === 'disetujui' ? '+' . $p->poin : '0' }}
                                </span>
                            </td>
                            <td class="py-4 px-4">
                                @if($p->status === 'disetujui')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold rounded-full bg-emerald-50 text-emerald-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Disetujui
                                    </span>
                                @elseif($p->status === 'ditolak')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold rounded-full bg-rose-50 text-rose-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Ditolak
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold rounded-full bg-amber-50 text-amber-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Menunggu
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 pl-4 pr-8 text-center">
                                <div class="inline-flex items-center justify-center gap-1.5">
                                    {{-- Tombol Detail (Preview Foto/Sertifikat) --}}
                                    <button type="button"
                                        @click="detail = {
                                            judul: '{{ addslashes($p->nama_prestasi) }}',
                                            kategori: '{{ addslashes($p->kategori->nama ?? '-') }}',
                                            penyelenggara: '{{ addslashes($p->penyelenggara) }}',
                                            tingkat: '{{ addslashes($p->tingkat) }}',
                                            peringkat: '{{ addslashes($p->peringkat) }}',
                                            tahun: '{{ $p->tahun ?? '-' }}',
                                            poin: '{{ $p->poin }}',
                                            status: '{{ $p->status }}',
                                            deskripsi: `{{ addslashes($p->deskripsi ?? 'Tidak ada deskripsi tambahan.') }}`,
                                            verifikator: '{{ addslashes($logTerakhir?->verifikator?->name ?? '-') }}',
                                            catatan: `{{ addslashes($logTerakhir?->catatan ?? '') }}`,
                                            file_url: '{{ $p->file_bukti ? asset('storage/' . $p->file_bukti) : '' }}'
                                        }; openDetailModal = true"
                                        class="px-3 py-1.5 text-xs font-semibold text-[#5B65DC] bg-indigo-50 hover:bg-indigo-100 rounded-xl transition cursor-pointer">
                                        Detail
                                    </button>

                                    {{-- Tombol Edit --}}
                                    <button type="button"
                                        @click="
                                            editUrl = '{{ route('mahasiswa.prestasi.update', $p->id) }}';
                                            formEdit = {
                                                kategori_prestasi_id: '{{ $p->kategori_prestasi_id }}',
                                                nama_prestasi: '{{ addslashes($p->nama_prestasi) }}',
                                                penyelenggara: '{{ addslashes($p->penyelenggara) }}',
                                                tingkat: '{{ addslashes($p->tingkat) }}',
                                                peringkat: '{{ addslashes($p->peringkat) }}',
                                                tahun: '{{ $p->tahun }}',
                                                deskripsi: `{{ addslashes($p->deskripsi ?? '') }}`,
                                                file_url: '{{ $p->file_bukti ? asset('storage/' . $p->file_bukti) : '' }}'
                                            };
                                            openEditModal = true;
                                        "
                                        class="px-3 py-1.5 text-xs font-semibold text-amber-600 bg-amber-50 hover:bg-amber-100 rounded-xl transition cursor-pointer">
                                        Edit
                                    </button>

                                    {{-- Tombol Hapus --}}
                                    <button type="button"
                                        @click="
                                            deleteUrl = '{{ route('mahasiswa.prestasi.destroy', $p->id) }}';
                                            deleteName = '{{ addslashes($p->nama_prestasi) }}';
                                            openDeleteModal = true;
                                        "
                                        class="px-3 py-1.5 text-xs font-semibold text-rose-600 bg-rose-50 hover:bg-rose-100 rounded-xl transition cursor-pointer">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400 text-sm">
                                Belum ada data prestasi yang diajukan. Klik <span class="font-semibold text-[#5B65DC]">Ajukan Prestasi Baru</span> untuk mulai menambahkan.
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

    {{-- MODAL 1: AJUKAN PRESTASI BARU --}}
    <template x-teleport="body">
        <div x-show="openCreateModal" x-cloak x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-xs p-4">
            <div @click.away="openCreateModal = false" class="bg-white rounded-3xl shadow-2xl border border-slate-100 w-full max-w-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/60">
                    <div>
                        <h3 class="text-base font-bold text-slate-800">Ajukan Prestasi Baru</h3>
                        <p class="text-xs text-slate-400">Lengkapi data prestasi beserta sertifikat bukti.</p>
                    </div>
                    <button @click="openCreateModal = false" class="w-8 h-8 rounded-full flex items-center justify-center text-slate-400 hover:bg-slate-200/60 hover:text-slate-600 transition cursor-pointer">&times;</button>
                </div>

                <form method="POST" action="{{ route('mahasiswa.prestasi.store') }}" enctype="multipart/form-data" class="p-6 space-y-4 text-xs">
                    @csrf

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Nama Prestasi / Lomba <span class="text-rose-500">*</span></label>
                        <input type="text" name="nama_prestasi" required placeholder="Contoh: Juara 1 Gemastik Divisi Desain Pengalaman Pengguna"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30 focus:border-[#5B65DC]">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Kategori Prestasi <span class="text-rose-500">*</span></label>
                            <select name="kategori_prestasi_id" required
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30 focus:border-[#5B65DC]">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($kategoris as $kat)
                                    <option value="{{ $kat->id }}">{{ $kat->nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Tahun <span class="text-rose-500">*</span></label>
                            <input type="number" name="tahun" value="{{ date('Y') }}" min="2000" max="{{ date('Y') + 1 }}" required
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30 focus:border-[#5B65DC]">
                        </div>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Penyelenggara <span class="text-rose-500">*</span></label>
                        <input type="text" name="penyelenggara" required placeholder="Contoh: Kemendikbudristek / Belmawa"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30 focus:border-[#5B65DC]">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Tingkat <span class="text-rose-500">*</span></label>
                            <select name="tingkat" required
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30 focus:border-[#5B65DC]">
                                <option value="Internasional">Internasional</option>
                                <option value="Nasional" selected>Nasional</option>
                                <option value="Regional / Provinsi">Regional / Provinsi</option>
                                <option value="Universitas / Lokal">Universitas / Lokal</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Peringkat / Capaian <span class="text-rose-500">*</span></label>
                            <input type="text" name="peringkat" required placeholder="Contoh: Juara 1 / Medali Emas / Finalis"
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30 focus:border-[#5B65DC]">
                        </div>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Berkas Sertifikat / Bukti (PDF, JPG, PNG maks. 5MB) <span class="text-rose-500">*</span></label>
                        <input type="file" name="file_bukti" accept=".pdf,.jpg,.jpeg,.png" required
                            class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-[#5B65DC] hover:file:bg-indigo-100">
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Deskripsi Singkat (Opsional)</label>
                        <textarea name="deskripsi" rows="2" placeholder="Ceritakan singkat mengenai kompetisi atau peran tim..."
                            class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30 focus:border-[#5B65DC]"></textarea>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
                        <button type="button" @click="openCreateModal = false" class="px-4 py-2 font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl cursor-pointer">Batal</button>
                        <button type="submit" class="px-4 py-2 font-semibold text-white bg-[#5B65DC] hover:bg-[#4B55C8] rounded-xl shadow-xs cursor-pointer">Kirim Pengajuan</button>
                    </div>
                </form>
            </div>
        </div>
    </template>

    {{-- MODAL 2: EDIT PRESTASI --}}
    <template x-teleport="body">
        <div x-show="openEditModal" x-cloak x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-xs p-4">
            <div @click.away="openEditModal = false" class="bg-white rounded-3xl shadow-2xl border border-slate-100 w-full max-w-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/60">
                    <div>
                        <h3 class="text-base font-bold text-slate-800">Edit Data Prestasi</h3>
                        <p class="text-xs text-slate-400">Perubahan data akan diajukan ulang ke verifikator.</p>
                    </div>
                    <button @click="openEditModal = false" class="w-8 h-8 rounded-full flex items-center justify-center text-slate-400 hover:bg-slate-200/60 hover:text-slate-600 transition cursor-pointer">&times;</button>
                </div>

                <form method="POST" :action="editUrl" enctype="multipart/form-data" class="p-6 space-y-4 text-xs">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Nama Prestasi / Lomba <span class="text-rose-500">*</span></label>
                        <input type="text" name="nama_prestasi" x-model="formEdit.nama_prestasi" required
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30 focus:border-[#5B65DC]">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Kategori Prestasi <span class="text-rose-500">*</span></label>
                            <select name="kategori_prestasi_id" x-model="formEdit.kategori_prestasi_id" required
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30 focus:border-[#5B65DC]">
                                @foreach($kategoris as $kat)
                                    <option value="{{ $kat->id }}">{{ $kat->nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Tahun <span class="text-rose-500">*</span></label>
                            <input type="number" name="tahun" x-model="formEdit.tahun" min="2000" max="{{ date('Y') + 1 }}" required
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30 focus:border-[#5B65DC]">
                        </div>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Penyelenggara <span class="text-rose-500">*</span></label>
                        <input type="text" name="penyelenggara" x-model="formEdit.penyelenggara" required
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30 focus:border-[#5B65DC]">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Tingkat <span class="text-rose-500">*</span></label>
                            <select name="tingkat" x-model="formEdit.tingkat" required
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30 focus:border-[#5B65DC]">
                                <option value="Internasional">Internasional</option>
                                <option value="Nasional">Nasional</option>
                                <option value="Regional / Provinsi">Regional / Provinsi</option>
                                <option value="Universitas / Lokal">Universitas / Lokal</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Peringkat / Capaian <span class="text-rose-500">*</span></label>
                            <input type="text" name="peringkat" x-model="formEdit.peringkat" required
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30 focus:border-[#5B65DC]">
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="font-semibold text-slate-700">Ganti Berkas Sertifikat (Opsional)</label>
                            <template x-if="formEdit.file_url">
                                <a :href="formEdit.file_url" target="_blank" class="text-[#5B65DC] hover:underline font-semibold">Lihat berkas saat ini</a>
                            </template>
                        </div>
                        <input type="file" name="file_bukti" accept=".pdf,.jpg,.jpeg,.png"
                            class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-[#5B65DC] hover:file:bg-indigo-100">
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Deskripsi Singkat</label>
                        <textarea name="deskripsi" x-model="formEdit.deskripsi" rows="2"
                            class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30 focus:border-[#5B65DC]"></textarea>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
                        <button type="button" @click="openEditModal = false" class="px-4 py-2 font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl cursor-pointer">Batal</button>
                        <button type="submit" class="px-4 py-2 font-semibold text-white bg-[#5B65DC] hover:bg-[#4B55C8] rounded-xl shadow-xs cursor-pointer">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </template>

    {{-- MODAL 3: DETAIL PRESTASI (DENGAN PREVIEW FOTO / SERTIFIKAT) --}}
    <template x-teleport="body">
        <div x-show="openDetailModal" x-cloak x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
            <div @click.away="openDetailModal = false" class="bg-white rounded-3xl shadow-2xl border border-slate-100 w-full max-w-3xl overflow-hidden max-h-[90vh] flex flex-col">

                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/60 shrink-0">
                    <div class="flex items-center gap-2.5">
                        <h3 class="text-base font-bold text-slate-800">Detail Prestasi</h3>
                        <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-full capitalize"
                            :class="{
                                'bg-emerald-50 text-emerald-600': detail.status === 'disetujui',
                                'bg-rose-50 text-rose-600': detail.status === 'ditolak',
                                'bg-amber-50 text-amber-600': detail.status === 'menunggu'
                            }"
                            x-text="detail.status">
                        </span>
                    </div>
                    <button @click="openDetailModal = false" class="w-8 h-8 rounded-full flex items-center justify-center text-slate-400 hover:bg-slate-200/60 hover:text-slate-600 transition cursor-pointer">&times;</button>
                </div>

                <div class="p-6 overflow-y-auto grid grid-cols-1 md:grid-cols-12 gap-6">
                    {{-- Kolom Kiri: Preview Foto / Sertifikat --}}
                    <div class="md:col-span-5 flex flex-col">
                        <div class="relative rounded-2xl border border-slate-200/80 bg-slate-50 overflow-hidden aspect-[4/3] md:aspect-auto md:h-full min-h-[220px] flex items-center justify-center">
                            <template x-if="detail.file_url">
                                <div class="w-full h-full flex items-center justify-center">
                                    <template x-if="/\.(jpg|jpeg|png|webp)$/i.test(detail.file_url)">
                                        <a :href="detail.file_url" target="_blank" class="w-full h-full block group relative" title="Klik untuk memperbesar">
                                            <img :src="detail.file_url" :alt="detail.judul" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                            <span class="absolute bottom-2.5 right-2.5 px-2.5 py-1 rounded-lg bg-slate-900/75 text-white text-[10px] font-semibold backdrop-blur-xs">
                                                Perbesar Foto
                                            </span>
                                        </a>
                                    </template>

                                    <template x-if="/\.pdf$/i.test(detail.file_url)">
                                        <div class="w-full h-full relative">
                                            <iframe :src="detail.file_url + '#toolbar=0'" class="w-full h-full min-h-[240px] border-0"></iframe>
                                            <a :href="detail.file_url" target="_blank"
                                                class="absolute bottom-2.5 right-2.5 px-2.5 py-1 rounded-lg bg-[#5B65DC] text-white text-[10px] font-semibold shadow-sm hover:bg-[#4B55C8]">
                                                Buka PDF Penuh
                                            </a>
                                        </div>
                                    </template>
                                </div>
                            </template>

                            <template x-if="!detail.file_url">
                                <div class="text-center p-4 text-slate-400">
                                    <svg class="w-10 h-10 mx-auto mb-1.5 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/>
                                    </svg>
                                    <p class="text-xs">Tidak ada berkas bukti</p>
                                </div>
                            </template>
                        </div>
                    </div>

                    {{-- Kolom Kanan: Rincian Data --}}
                    <div class="md:col-span-7 space-y-4 text-xs">
                        <div>
                            <p class="text-[11px] font-semibold text-[#5B65DC]" x-text="detail.kategori"></p>
                            <h4 class="font-bold text-slate-800 text-base leading-snug mt-0.5" x-text="detail.judul"></h4>
                        </div>

                        <div class="grid grid-cols-2 gap-3 bg-slate-50 p-3.5 rounded-2xl border border-slate-100">
                            <div>
                                <p class="text-slate-400">Penyelenggara</p>
                                <p class="font-semibold text-slate-700 mt-0.5" x-text="detail.penyelenggara"></p>
                            </div>
                            <div>
                                <p class="text-slate-400">Tingkat & Capaian</p>
                                <p class="font-semibold text-slate-700 mt-0.5" x-text="detail.tingkat + ' • ' + detail.peringkat"></p>
                            </div>
                            <div>
                                <p class="text-slate-400">Tahun</p>
                                <p class="font-semibold text-slate-700 mt-0.5" x-text="detail.tahun"></p>
                            </div>
                            <div>
                                <p class="text-slate-400">Poin Diperoleh</p>
                                <p class="font-bold text-amber-600 mt-0.5" x-text="detail.status === 'disetujui' ? '+' + detail.poin + ' Poin' : 'Menunggu penilaian'"></p>
                            </div>
                        </div>

                        <div>
                            <p class="text-slate-400 mb-1">Deskripsi</p>
                            <p class="text-slate-600 leading-relaxed whitespace-pre-line bg-slate-50/60 p-3 rounded-xl border border-slate-100" x-text="detail.deskripsi"></p>
                        </div>

                        <template x-if="detail.catatan">
                            <div class="p-3.5 rounded-2xl border"
                                :class="detail.status === 'ditolak' ? 'bg-rose-50/70 border-rose-100 text-rose-700' : 'bg-emerald-50/60 border-emerald-100 text-emerald-700'">
                                <p class="font-bold mb-0.5">Catatan Verifikator (<span x-text="detail.verifikator"></span>):</p>
                                <p class="whitespace-pre-line" x-text="detail.catatan"></p>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="px-6 py-3.5 border-t border-slate-100 bg-slate-50/60 flex items-center justify-end gap-2 shrink-0">
                    <template x-if="detail.file_url">
                        <a :href="detail.file_url" target="_blank" class="px-4 py-2 text-xs font-semibold bg-indigo-50 text-[#5B65DC] hover:bg-indigo-100 rounded-xl transition">
                            Unduh / Buka Berkas
                        </a>
                    </template>
                    <button type="button" @click="openDetailModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 bg-white border border-slate-200 hover:bg-slate-100 rounded-xl cursor-pointer">
                        Tutup
                    </button>
                </div>

            </div>
        </div>
    </template>

    {{-- MODAL 4: KONFIRMASI HAPUS --}}
    <template x-teleport="body">
        <div x-show="openDeleteModal" x-cloak x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-xs p-4">
            <div @click.away="openDeleteModal = false" class="bg-white rounded-3xl shadow-2xl border border-slate-100 w-full max-w-sm p-6 text-center space-y-4">
                <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-500 flex items-center justify-center mx-auto">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-bold text-slate-800">Hapus Data Prestasi?</h3>
                    <p class="text-xs text-slate-500 mt-1">Prestasi <span class="font-semibold text-slate-700" x-text="deleteName"></span> akan dihapus secara permanen.</p>
                </div>
                <form method="POST" :action="deleteUrl" class="flex items-center justify-center gap-2 pt-2">
                    @csrf
                    @method('DELETE')
                    <button type="button" @click="openDeleteModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-rose-500 hover:bg-rose-600 rounded-xl cursor-pointer">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </template>

</div>
@endsection