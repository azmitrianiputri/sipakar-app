<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $mode === 'prestasi' ? 'Katalog Prestasi' : 'Katalog Karya' }} — SIPAKAR</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#F4F7FE] text-slate-800 antialiased">
    <div class="max-w-7xl mx-auto px-6 py-10 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4 bg-white rounded-3xl p-6 shadow-sm border border-slate-100">
            <div>
                <a href="{{ route('beranda') }}" class="text-xs font-semibold text-[#5B6EE1] hover:underline">&larr; Kembali ke Beranda</a>
                <h1 class="text-2xl font-extrabold text-slate-900 mt-1">
                    {{ $mode === 'prestasi' ? 'Direktori Prestasi Terverifikasi' : 'Direktori Karya Mahasiswa' }}
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">Menampilkan {{ $items->total() }} data yang telah disetujui.</p>
            </div>

            <form action="{{ $mode === 'prestasi' ? route('public.prestasi') : route('public.karya') }}" method="GET" class="flex flex-wrap gap-2">
                <select name="kategori_id" class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoris as $kat)
                        <option value="{{ $kat->id }}" @selected(($filters['kategori_id'] ?? '') == $kat->id)>{{ $kat->nama }}</option>
                    @endforeach
                </select>

                <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari judul atau mahasiswa..."
                       class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700">

                <button type="submit" class="px-4 py-2 rounded-xl bg-[#5B6EE1] hover:bg-[#4c5ed1] text-white text-xs font-bold transition">
                    Filter
                </button>
            </form>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @forelse($items as $item)
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100 flex flex-col justify-between space-y-4">
                    <div>
                        <span class="inline-block px-2.5 py-1 rounded-full bg-indigo-50 text-[#5B6EE1] text-[10px] font-bold uppercase">
                            {{ $item->kategori->nama ?? ($mode === 'prestasi' ? 'Prestasi' : 'Karya') }}
                        </span>
                        <h2 class="text-sm font-bold text-slate-900 mt-2.5 line-clamp-2">
                            {{ $mode === 'prestasi' ? $item->nama_prestasi : $item->judul_karya }}
                        </h2>
                        <p class="text-xs text-slate-500 mt-1">
                            {{ $item->user->name ?? 'Mahasiswa' }} • Angkatan {{ $item->user->angkatan ?? '-' }}
                        </p>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2 text-xs">
                        <div>
                            <span class="font-extrabold text-slate-800 block">
                                @if($mode === 'prestasi')
                                    {{ $item->peringkat }} ({{ ucfirst($item->tingkat) }})
                                @else
                                    Tahun {{ $item->tahun_pembuatan }}
                                @endif
                            </span>
                            <span class="text-[11px] text-slate-400">
                                {{ $mode === 'prestasi' ? $item->tahun : ($item->sumber_karya ?? '-') }}
                            </span>
                        </div>

                        <a href="{{ $mode === 'prestasi' ? route('public.prestasi.detail', $item->id) : route('public.karya.detail', $item->id) }}"
                           class="px-3 py-1.5 rounded-lg bg-indigo-50 hover:bg-[#5B6EE1] text-[#5B6EE1] hover:text-white text-[11px] font-semibold transition shrink-0">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-3xl p-10 text-center text-xs text-slate-400">
                    Tidak ada data yang cocok dengan filter pencarian.
                </div>
            @endforelse
        </div>

        <div>
            {{ $items->links() }}
        </div>
    </div>
</body>
</html>