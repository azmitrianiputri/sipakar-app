@extends('layouts.app')

@section('title', 'Profil Administrator')
@section('breadcrumb', 'Pengaturan Akun')
@section('page_title', 'Profil Saya')

@section('content')
<div x-data="{
        photoPreview: '{{ $user->foto_profil ? asset('storage/' . $user->foto_profil) : '' }}',
        hapusFoto: false,
        handleFileChange(event) {
            const file = event.target.files[0];
            if (file) {
                this.hapusFoto = false;
                this.photoPreview = URL.createObjectURL(file);
            }
        }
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

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        {{-- KOLOM KIRI (4 Kolom): Kartu Ringkasan Akun Admin --}}
        <div class="lg:col-span-4 bg-white/85 backdrop-blur-md rounded-3xl border border-white shadow-sm overflow-hidden">
            {{-- Banner Gradient Atas --}}
            <div class="h-24 bg-gradient-to-r from-[#5B65DC] via-indigo-600 to-slate-800"></div>

            <div class="px-6 pb-6 -mt-12 text-center">
                {{-- Foto / Avatar --}}
                <div class="w-24 h-24 rounded-3xl border-4 border-white shadow-md mx-auto overflow-hidden bg-indigo-100 flex items-center justify-center">
                    <template x-if="photoPreview">
                        <img :src="photoPreview" alt="{{ $user->name }}" class="w-full h-full object-cover">
                    </template>
                    <template x-if="!photoPreview">
                        <span class="text-2xl font-bold text-[#5B65DC]">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                    </template>
                </div>

                <h2 class="text-base font-bold text-slate-800 mt-3">{{ $user->name }}</h2>
                <p class="text-xs text-slate-400">{{ $user->email }}</p>

                <div class="mt-2.5 flex flex-wrap items-center justify-center gap-1.5">
                    <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-full bg-indigo-50 text-[#5B65DC]">
                        Administrator Sistem
                    </span>
                    <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-full {{ $user->aktif ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }}">
                        {{ $user->aktif ? 'Akun Aktif' : 'Nonaktif' }}
                    </span>
                </div>

                {{-- Statistik Ringkas Pengelolaan Sistem --}}
                <div class="grid grid-cols-3 gap-2 mt-5 pt-5 border-t border-slate-100 text-center">
                    <div class="bg-slate-50/80 rounded-2xl p-2.5">
                        <p class="text-base font-bold text-slate-800">{{ $totalMahasiswa }}</p>
                        <p class="text-[11px] text-slate-400">Mahasiswa</p>
                    </div>
                    <div class="bg-slate-50/80 rounded-2xl p-2.5">
                        <p class="text-base font-bold text-sky-600">{{ $totalVerifikator }}</p>
                        <p class="text-[11px] text-slate-400">Verifikator</p>
                    </div>
                    <div class="bg-slate-50/80 rounded-2xl p-2.5">
                        <p class="text-base font-bold text-[#5B65DC]">{{ $totalPortofolio }}</p>
                        <p class="text-[11px] text-slate-400">Portofolio</p>
                    </div>
                </div>

                <a href="{{ route('admin.dashboard') }}"
                    class="mt-4 w-full inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-2xl bg-indigo-50 hover:bg-indigo-100 text-[#5B65DC] text-xs font-semibold transition">
                    <span>Kembali ke Dashboard Admin</span>
                </a>
            </div>
        </div>

        {{-- KOLOM KANAN (8 Kolom): Form Edit Profil & Ganti Password --}}
        <div class="lg:col-span-8 space-y-6">

            {{-- KARTU 1: INFORMASI PRIBADI & FOTO PROFIL --}}
            <div class="bg-white/85 backdrop-blur-md rounded-3xl border border-white shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100/80">
                    <h3 class="text-base font-bold text-slate-800">Informasi Akun Administrator</h3>
                    <p class="text-xs text-slate-400">Perbarui foto profil, nama tampilan, username, email, dan kontak aktif.</p>
                </div>

                <form method="POST" action="{{ route('admin.profil.update') }}" enctype="multipart/form-data" class="p-6 space-y-4 text-xs">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="hapus_foto" :value="hapusFoto ? 1 : 0">

                    {{-- Upload / Hapus Foto Profil --}}
                    <div class="flex flex-wrap items-center gap-4 p-4 rounded-2xl bg-slate-50/80 border border-slate-100">
                        <div class="w-14 h-14 rounded-2xl overflow-hidden bg-indigo-100 flex items-center justify-center shrink-0">
                            <template x-if="photoPreview">
                                <img :src="photoPreview" alt="Preview" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!photoPreview">
                                <span class="text-lg font-bold text-[#5B65DC]">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                            </template>
                        </div>

                        <div class="flex-1 min-w-[200px]">
                            <label class="block font-semibold text-slate-700 mb-1">Foto Profil (JPG, PNG, WEBP maks. 2MB)</label>
                            <input type="file" name="foto_profil" accept=".jpg,.jpeg,.png,.webp" @change="handleFileChange($event)"
                                class="w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-[#5B65DC] hover:file:bg-indigo-100 cursor-pointer">
                        </div>

                        <template x-if="photoPreview">
                            <button type="button" @click="photoPreview = ''; hapusFoto = true"
                                class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-semibold transition cursor-pointer">
                                Hapus Foto
                            </button>
                        </template>
                    </div>

                    {{-- Nama Lengkap & Username --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Nama Lengkap <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30 focus:border-[#5B65DC]">
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Username</label>
                            <input type="text" name="username" value="{{ old('username', $user->username) }}" placeholder="Contoh: admin.sipakar"
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30 focus:border-[#5B65DC]">
                        </div>
                    </div>

                    {{-- Email & Nomor Telepon --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Alamat Email <span class="text-rose-500">*</span></label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30 focus:border-[#5B65DC]">
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Nomor Telepon / WhatsApp</label>
                            <input type="text" name="no_telepon" value="{{ old('no_telepon', $user->no_telepon) }}" placeholder="Contoh: 081234567890"
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30 focus:border-[#5B65DC]">
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex justify-end">
                        <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-[#5B65DC] hover:bg-[#4B55C8] text-white font-semibold shadow-xs transition cursor-pointer">
                            Simpan Perubahan Profil
                        </button>
                    </div>
                </form>
            </div>

            {{-- KARTU 2: UBAH KATA SANDI --}}
            <div class="bg-white/85 backdrop-blur-md rounded-3xl border border-white shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100/80">
                    <h3 class="text-base font-bold text-slate-800">Keamanan & Kata Sandi</h3>
                    <p class="text-xs text-slate-400">Gunakan minimal 8 karakter kombinasi huruf dan angka untuk menjaga keamanan akun administrator.</p>
                </div>

                <form method="POST" action="{{ route('admin.profil.password') }}" class="p-6 space-y-4 text-xs">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Kata Sandi Saat Ini <span class="text-rose-500">*</span></label>
                        <input type="password" name="current_password" required placeholder="Masukkan kata sandi lama"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30 focus:border-[#5B65DC]">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Kata Sandi Baru <span class="text-rose-500">*</span></label>
                            <input type="password" name="password" required placeholder="Minimal 8 karakter"
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30 focus:border-[#5B65DC]">
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Konfirmasi Kata Sandi Baru <span class="text-rose-500">*</span></label>
                            <input type="password" name="password_confirmation" required placeholder="Ulangi kata sandi baru"
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#5B65DC]/30 focus:border-[#5B65DC]">
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex justify-end">
                        <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-semibold shadow-xs transition cursor-pointer">
                            Perbarui Kata Sandi
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>

</div>
@endsection