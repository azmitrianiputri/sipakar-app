<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Mahasiswa — SIPAKAR</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-[#F4F7FE] text-slate-800 antialiased">
    <div class="max-w-7xl mx-auto px-6 py-10 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4 bg-white rounded-3xl p-6 shadow-sm border border-slate-100">
            <div>
                <a href="{{ route('beranda') }}" class="text-xs font-semibold text-[#5B6EE1] hover:underline">&larr; Kembali ke Beranda</a>
                <h1 class="text-2xl font-extrabold text-slate-900 mt-1">Direktori Mahasiswa</h1>
                <p class="text-xs text-slate-500 mt-0.5">Pendidikan Ilmu Komputer • {{ $mahasiswas->total() }} mahasiswa ditemukan.</p>
            </div>

            <form action="{{ route('public.mahasiswa') }}" method="GET" class="flex flex-wrap gap-2">
                <select name="angkatan" class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700">
                    <option value="">Semua Angkatan</option>
                    @foreach($daftarTahun as $thn)
                        <option value="{{ $thn }}" @selected(($filters['angkatan'] ?? '') == $thn)>{{ $thn }}</option>
                    @endforeach
                </select>

                <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Nama atau NIM..."
                       class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700">

                <button type="submit" class="px-4 py-2 rounded-xl bg-[#5B6EE1] hover:bg-[#4c5ed1] text-white text-xs font-bold transition">
                    Cari
                </button>
            </form>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @forelse($mahasiswas as $mhs)
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100 space-y-3">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">{{ $mhs->name }}</h2>
                        <p class="text-xs text-slate-500">NIM: {{ $mhs->nim ?? '-' }} • Angkatan {{ $mhs->angkatan ?? '-' }}</p>
                    </div>
                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="px-2.5 py-1 rounded-full bg-indigo-50 text-[#5B6EE1] font-bold">
                            {{ $mhs->prestasi_count }} Prestasi
                        </span>
                        <span class="px-2.5 py-1 rounded-full bg-sky-50 text-sky-600 font-bold">
                            {{ $mhs->karya_count }} Karya
                        </span>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-3xl p-10 text-center text-xs text-slate-400">
                    Tidak ada profil mahasiswa yang ditemukan.
                </div>
            @endforelse
        </div>

        <div>
            {{ $mahasiswas->links() }}
        </div>
    </div>
</body>
</html>