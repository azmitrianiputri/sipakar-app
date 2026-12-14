<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $jenis === 'prestasi' ? $item->nama_prestasi : $item->judul_karya }} — SIPAKAR</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#F4F7FE] text-slate-800 antialiased">
    @php
        $isPrestasi = $jenis === 'prestasi';
        $judul      = $isPrestasi ? $item->nama_prestasi : $item->judul_karya;
        $filePath   = $isPrestasi ? $item->file_bukti : $item->file_karya;
        $ext        = $filePath ? strtolower(pathinfo($filePath, PATHINFO_EXTENSION)) : null;
        $isImage    = $ext && in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif']);
        $backUrl    = $isPrestasi ? route('public.prestasi') : route('public.karya');
    @endphp

    <div class="max-w-5xl mx-auto px-6 py-10 space-y-6">
        {{-- Navigasi Kembali --}}
        <div class="flex items-center justify-between">
            <a href="{{ $backUrl }}" class="text-xs font-semibold text-[#5B6EE1] hover:underline">
                &larr; Kembali ke Direktori {{ $isPrestasi ? 'Prestasi' : 'Karya' }}
            </a>
            <a href="{{ route('beranda') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800">
                Beranda
            </a>
        </div>

        {{-- Card Detail Utama --}}
        <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-100 grid grid-cols-1 lg:grid-cols-12 gap-8">
            {{-- Kolom Kiri: Pratinjau File / Bukti --}}
            <div class="lg:col-span-5 space-y-3">
                @if($filePath && $isImage)
                    <div class="rounded-2xl overflow-hidden border border-slate-100 bg-slate-50 aspect-[4/3]">
                        <img src="{{ asset('storage/' . $filePath) }}" alt="{{ $judul }}" class="w-full h-full object-cover">
                    </div>
                    <div class="text-right">
                        <a href="{{ asset('storage/' . $filePath) }}" target="_blank"
                           class="text-[11px] font-semibold text-[#5B6EE1] hover:underline">
                            Buka ukuran penuh &nearr;
                        </a>
                    </div>
                @elseif($filePath)
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6 text-center space-y-3">
                        <p class="text-xs font-bold text-slate-700 uppercase">Dokumen Lampiran ({{ strtoupper($ext) }})</p>
                        <p class="text-[11px] text-slate-500">File tersedia untuk diperiksa atau diunduh.</p>
                        <a href="{{ asset('storage/' . $filePath) }}" target="_blank"
                           class="inline-flex items-center px-4 py-2 rounded-xl bg-[#5B6EE1] hover:bg-[#4c5ed1] text-white text-xs font-bold transition">
                            Buka / Unduh File
                        </a>
                    </div>
                @else
                    <div class="rounded-2xl border border-slate-100 bg-slate-50 p-8 text-center text-xs text-slate-400">
                        Tidak ada lampiran file tersimpan.
                    </div>
                @endif
            </div>

            {{-- Kolom Kanan: Metadata & Deskripsi --}}
            <div class="lg:col-span-7 space-y-5">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-3 py-1 rounded-full bg-indigo-50 text-[#5B6EE1] text-[11px] font-bold uppercase">
                        {{ $item->kategori->nama ?? ($isPrestasi ? 'Prestasi' : 'Karya') }}
                    </span>
                    <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-bold capitalize">
                        Terverifikasi ({{ $item->status }})
                    </span>
                </div>

                <div>
                    <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900">{{ $judul }}</h1>
                    <p class="text-xs text-slate-500 mt-1.5">
                        Oleh <span class="font-semibold text-slate-700">{{ $item->user->name ?? 'Mahasiswa' }}</span>
                        @if(!empty($item->user->nim)) • NIM {{ $item->user->nim }} @endif
                        @if(!empty($item->user->angkatan)) • Angkatan {{ $item->user->angkatan }} @endif
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 border-t border-slate-100 text-xs">
                    @if($isPrestasi)
                        <div class="bg-slate-50/80 rounded-2xl p-3.5">
                            <span class="text-[10px] font-bold uppercase text-slate-400 block">Peringkat & Tingkat</span>
                            <span class="font-bold text-slate-800 mt-0.5 block">{{ $item->peringkat }} • {{ ucfirst($item->tingkat) }}</span>
                        </div>
                        <div class="bg-slate-50/80 rounded-2xl p-3.5">
                            <span class="text-[10px] font-bold uppercase text-slate-400 block">Penyelenggara & Tahun</span>
                            <span class="font-bold text-slate-800 mt-0.5 block">{{ $item->penyelenggara }} ({{ $item->tahun }})</span>
                        </div>
                    @else
                        <div class="bg-slate-50/80 rounded-2xl p-3.5">
                            <span class="text-[10px] font-bold uppercase text-slate-400 block">Sumber Karya</span>
                            <span class="font-bold text-slate-800 mt-0.5 block">{{ $item->sumber_karya ?: '-' }}</span>
                        </div>
                        <div class="bg-slate-50/80 rounded-2xl p-3.5">
                            <span class="text-[10px] font-bold uppercase text-slate-400 block">Tahun Pembuatan</span>
                            <span class="font-bold text-slate-800 mt-0.5 block">{{ $item->tahun_pembuatan }}</span>
                        </div>
                    @endif
                </div>

                @if(!empty($item->deskripsi))
                    <div class="pt-2 border-t border-slate-100">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Deskripsi</h2>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed whitespace-pre-line">{{ $item->deskripsi }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>