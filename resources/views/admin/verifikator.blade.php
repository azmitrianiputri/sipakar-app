@extends('layouts.app')

@section('title', 'Data Verifikator')
@section('breadcrumb', 'Manajemen Pengguna')
@section('page_title', 'Data Verifikator')

@section('content')
<div x-data="{ 
        openAddModal: {{ $errors->any() && !old('_method') ? 'true' : 'false' }}, 
        openEditModal: false, 
        editData: { id: '', name: '', username: '', email: '', no_telepon: '', aktif: true } 
    }" class="space-y-6 mt-10">

    {{-- Baris Ringkasan & Tombol Tambah --}}
    <div class="flex flex-wrap items-center justify-between sm:justify-end gap-3">
        <div class="flex items-center gap-4 bg-white/80 backdrop-blur-md px-4 py-2 rounded-2xl border border-white/80 shadow-xs text-xs">
            <div>
                <span class="text-slate-400">Total:</span>
                <span class="font-bold text-slate-800 ml-1">{{ $totalVerifikator }}</span>
            </div>
            <span class="text-slate-200">|</span>
            <div>
                <span class="text-slate-400">Aktif:</span>
                <span class="font-bold text-emerald-600 ml-1">{{ $verifikatorAktif }}</span>
            </div>
        </div>

        <button @click="openAddModal = true" 
            class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#5B65DC] hover:bg-[#4B55C8] text-white text-sm font-semibold rounded-xl shadow-md shadow-[#5B65DC]/25 transition cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            <span>Tambah Verifikator</span>
        </button>
    </div>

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

    {{-- Kartu Utama Tabel Data Verifikator --}}
    <div class="bg-white/85 backdrop-blur-md rounded-3xl border border-white shadow-sm overflow-hidden">
        
        {{-- Toolbar Pencarian & Filter --}}
        <div class="p-5 sm:p-6 border-b border-slate-100/80 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="flex items-center gap-2.5">
                <h2 class="text-base font-bold text-slate-800">Daftar Verifikator</h2>
                <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-indigo-50 text-[#5B65DC]">
                    {{ $verifikators->total() }} Akun
                </span>
            </div>

            <form method="GET" action="{{ route('admin.verifikator.index') }}" class="flex flex-wrap items-center gap-2.5">
                <div class="relative flex-1 sm:w-64">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0Z"/>
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}" 
                        placeholder="Cari nama, username, email..." 
                        class="w-full pl-9 pr-3.5 py-2 text-xs bg-slate-50/80 border border-slate-200/80 rounded-xl text-slate-700 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30 focus:border-[#5B65DC] transition">
                </div>

                <select name="status" onchange="this.form.submit()"
                    class="px-3.5 py-2 text-xs bg-slate-50/80 border border-slate-200/80 rounded-xl text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30">
                    <option value="">Semua Status</option>
                    <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>

                @if(request('search') || request('status'))
                    <a href="{{ route('admin.verifikator.index') }}" class="px-3 py-2 text-xs font-medium text-slate-500 hover:text-slate-800">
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
                        <th class="py-3.5 px-6">Verifikator</th>
                        <th class="py-3.5 px-4">Email & Kontak</th>
                        <th class="py-3.5 px-4">Aktivitas Verifikasi</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100/80 text-sm">
                    @forelse($verifikators as $verif)
                        <tr class="hover:bg-indigo-50/30 transition">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-700 font-bold text-xs flex items-center justify-center shrink-0">
                                        {{ strtoupper(substr($verif->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <div class="font-semibold text-slate-800 leading-snug">{{ $verif->name }}</div>
                                        <div class="text-xs text-slate-400">&#64;{{ $verif->username }}</div>
                                    </div>
                                </div>
                            </td>

                            <td class="py-4 px-4">
                                <div class="text-xs font-medium text-slate-700">{{ $verif->email }}</div>
                                <div class="text-[11px] text-slate-400">{{ $verif->no_telepon ?? 'Belum ada no. telepon' }}</div>
                            </td>

                            <td class="py-4 px-4">
                                <span class="px-2.5 py-1 text-xs font-medium rounded-lg bg-indigo-50 text-[#5B65DC]">
                                    {{ $verif->verifikasi_count }} Pengajuan Diverifikasi
                                </span>
                            </td>

                            <td class="py-4 px-4">
                                @if($verif->aktif)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold rounded-full bg-emerald-50 text-emerald-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold rounded-full bg-rose-50 text-rose-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td class="py-4 px-6 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <button type="button"
                                        @click="editData = {
                                            id: '{{ $verif->id }}',
                                            name: '{{ addslashes($verif->name) }}',
                                            username: '{{ addslashes($verif->username) }}',
                                            email: '{{ addslashes($verif->email) }}',
                                            no_telepon: '{{ addslashes($verif->no_telepon ?? '') }}',
                                            aktif: {{ $verif->aktif ? 'true' : 'false' }}
                                        }; openEditModal = true"
                                        class="text-xs font-semibold text-[#5B65DC] hover:text-[#3E47B8] px-2.5 py-1.5 rounded-lg hover:bg-indigo-50 transition cursor-pointer">
                                        Edit
                                    </button>

                                    <form action="{{ route('admin.verifikator.destroy', $verif->id) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Hapus akun verifikator {{ addslashes($verif->name) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-rose-500 hover:text-rose-700 px-2.5 py-1.5 rounded-lg hover:bg-rose-50 transition cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400 text-sm">
                                Belum ada data verifikator yang sesuai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($verifikators->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $verifikators->links() }}
            </div>
        @endif
    </div>

    {{-- ========================================================= --}}
    {{-- MODAL FORM TAMBAH VERIFIKATOR                             --}}
    {{-- ========================================================= --}}
    <template x-teleport="body">
        <div x-show="openAddModal" x-cloak x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-xs p-4">
            <div @click.away="openAddModal = false" class="bg-white rounded-3xl shadow-2xl border border-slate-100 w-full max-w-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/60">
                    <div>
                        <h3 class="text-base font-bold text-slate-800">Tambah Data Verifikator</h3>
                        <p class="text-xs text-slate-400">Akun baru otomatis memiliki role Verifikator</p>
                    </div>
                    <button @click="openAddModal = false" class="w-8 h-8 rounded-full flex items-center justify-center text-slate-400 hover:bg-slate-200/60 hover:text-slate-600 transition cursor-pointer">&times;</button>
                </div>

                @if($errors->any())
                    <div class="mx-6 mt-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-600">
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.verifikator.store') }}" method="POST" class="p-6 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Lengkap & Gelar <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Dr. Budi Santoso, M.Kom."
                            class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30 focus:border-[#5B65DC]">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Username <span class="text-rose-500">*</span></label>
                            <input type="text" name="username" value="{{ old('username') }}" maxlength="50" required placeholder="username_verif"
                                class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30 focus:border-[#5B65DC]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">No. Telepon</label>
                            <input type="text" name="no_telepon" value="{{ old('no_telepon') }}" maxlength="20" placeholder="0812xxxxxxxx"
                                class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30 focus:border-[#5B65DC]">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Email UPI <span class="text-rose-500">*</span></label>
                            <input type="email" name="email" value="{{ old('email') }}" required placeholder="dosen@upi.edu"
                                class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30 focus:border-[#5B65DC]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Password Awal <span class="text-rose-500">*</span></label>
                            <input type="password" name="password" required placeholder="Min. 6 karakter"
                                class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30 focus:border-[#5B65DC]">
                        </div>
                    </div>

                    <div class="flex items-center gap-2 pt-1">
                        <input type="checkbox" name="aktif" id="aktif_verif_add" value="1" checked class="w-4 h-4 rounded text-[#5B65DC] focus:ring-[#5B65DC]">
                        <label for="aktif_verif_add" class="text-xs font-medium text-slate-700">Langsung aktifkan akun verifikator ini</label>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex justify-end gap-2.5">
                        <button type="button" @click="openAddModal = false" class="px-4 py-2.5 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2.5 text-xs font-semibold text-white bg-[#5B65DC] hover:bg-[#4B55C8] rounded-xl shadow-sm transition cursor-pointer">
                            Simpan Verifikator
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </template>

    {{-- ========================================================= --}}
    {{-- MODAL FORM EDIT VERIFIKATOR                               --}}
    {{-- ========================================================= --}}
    <template x-teleport="body">
        <div x-show="openEditModal" x-cloak x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-xs p-4">
            <div @click.away="openEditModal = false" class="bg-white rounded-3xl shadow-2xl border border-slate-100 w-full max-w-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/60">
                    <div>
                        <h3 class="text-base font-bold text-slate-800">Edit Data Verifikator</h3>
                        <p class="text-xs text-slate-400">Perbarui profil atau reset password verifikator</p>
                    </div>
                    <button @click="openEditModal = false" class="w-8 h-8 rounded-full flex items-center justify-center text-slate-400 hover:bg-slate-200/60 hover:text-slate-600 transition cursor-pointer">&times;</button>
                </div>

                <form :action="`/admin/verifikator/${editData.id}`" method="POST" class="p-6 space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Lengkap & Gelar <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" x-model="editData.name" required
                            class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Username <span class="text-rose-500">*</span></label>
                            <input type="text" name="username" x-model="editData.username" maxlength="50" required
                                class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">No. Telepon</label>
                            <input type="text" name="no_telepon" x-model="editData.no_telepon" maxlength="20"
                                class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Email UPI <span class="text-rose-500">*</span></label>
                            <input type="email" name="email" x-model="editData.email" required
                                class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Password Baru (Opsional)</label>
                            <input type="password" name="password" placeholder="Kosongkan jika tidak diubah"
                                class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30">
                        </div>
                    </div>

                    <div class="flex items-center gap-2 pt-1">
                        <input type="checkbox" name="aktif" id="aktif_verif_edit" value="1" x-model="editData.aktif" class="w-4 h-4 rounded text-[#5B65DC] focus:ring-[#5B65DC]">
                        <label for="aktif_verif_edit" class="text-xs font-medium text-slate-700">Status Akun Aktif</label>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex justify-end gap-2.5">
                        <button type="button" @click="openEditModal = false" class="px-4 py-2.5 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2.5 text-xs font-semibold text-white bg-[#5B65DC] hover:bg-[#4B55C8] rounded-xl shadow-sm transition cursor-pointer">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </template>

</div>
@endsection