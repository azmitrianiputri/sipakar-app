<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPAKAR — Computer Science Education</title>

    <!-- Google Fonts: Inter & Caveat -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-script { font-family: 'Caveat', cursive; }
        /* Hero Gradient menyamakan warna biru-indigo login & dashboard */
        .hero-bg { background: linear-gradient(135deg, #2B44B8 0%, #4C5ED1 45%, #5B6EE1 75%, #8BA0F9 100%); }
    </style>
</head>
<body class="bg-[#F4F7FE] text-slate-800 antialiased">

    @php
        $dashboardUrl = url('/login');
        if (auth()->check()) {
            $dashboardUrl = match(auth()->user()->role ?? 'mahasiswa') {
                'admin'       => Route::has('admin.dashboard') ? route('admin.dashboard') : url('/admin/dashboard'),
                'verifikator' => Route::has('verifikator.dashboard') ? route('verifikator.dashboard') : url('/verifikator/dashboard'),
                default       => Route::has('mahasiswa.dashboard') ? route('mahasiswa.dashboard') : url('/mahasiswa/dashboard'),
            };
        }
    @endphp

    <!-- FLOATING PILL NAVBAR (Lonjong & Mengambang) -->
    <header x-data="{ scrolled: false }" @scroll.window="scrolled = (window.scrollY > 20)" class="fixed top-4 left-0 right-0 z-50 px-4 sm:px-6 transition-all duration-300">
        <div :class="scrolled ? 'bg-[#2B44B8]/90 backdrop-blur-lg shadow-[0_12px_35px_rgba(30,58,138,0.28)] border-white/25 py-2.5' : 'bg-white/15 backdrop-blur-md shadow-[0_8px_30px_rgba(0,0,0,0.08)] border-white/30 py-3'" class="max-w-6xl mx-auto px-5 sm:px-7 rounded-full border flex items-center justify-between text-white transition-all duration-300">
            
            <!-- Brand Logo -->
            <a href="{{ route('beranda') }}" class="flex items-center gap-2.5">
                <img src="{{ asset('images/cse-logo.png') }}" alt="Computer Science Education" class="h-9 w-auto object-contain">
                <div>
                    <span class="block text-sm sm:text-base font-extrabold tracking-wider leading-none uppercase">SIPAKAR</span>
                    <span class="hidden sm:block text-[9px] tracking-widest text-indigo-100 uppercase mt-0.5">Computer Science Education</span>
                </div>
            </a>

            <!-- Menu Navigasi Tengah -->
            <nav class="hidden md:flex items-center gap-7 text-xs font-medium text-indigo-100">
                <a href="{{ route('beranda') }}" class="text-white font-semibold bg-white/15 px-3.5 py-1.5 rounded-full">Home</a>
                <a href="#categories" class="hover:text-white transition">Kategori</a>
                <a href="#featured-works" class="hover:text-white transition">Prestasi & Karya</a>
                <a href="#about" class="hover:text-white transition">Tentang</a>
            </nav>

            <!-- Tombol Sign In / Dashboard di Kanan Atas -->
            <div class="flex items-center gap-2.5">
                @auth
                    <a href="{{ $dashboardUrl }}" class="inline-flex items-center gap-2 px-4 sm:px-5 py-2 rounded-full bg-white text-[#4C5ED1] hover:bg-indigo-50 text-xs font-semibold shadow-sm transition">
                        <span>Dashboard</span>
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
                    </a>
                @else
                    <a href="{{ Route::has('login') ? route('login') : url('/login') }}" class="inline-flex items-center gap-2 px-4 sm:px-5 py-2 rounded-full bg-white text-[#4C5ED1] hover:bg-indigo-50 text-xs font-bold shadow-sm transition">
                        <span>Sign In</span>
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                    </a>
                @endauth
            </div>

        </div>
    </header>

    <!-- Wrapper Hero -->
    <div class="hero-bg relative overflow-hidden pt-24 lg:pt-28 lg:pb-36">
        
        <div class="pointer-events-none absolute right-0 bottom-0 w-full lg:w-1/2 h-72 opacity-20">
            <svg viewBox="0 0 600 300" fill="none" class="w-full h-full object-cover"><polygon points="150,300 320,90 460,300" fill="#FFFFFF"/><polygon points="320,90 460,300 540,180" fill="#DCE4FF"/><polygon points="50,300 190,160 290,300" fill="#EEF2FF"/></svg>
        </div>

        <!-- Hero Section -->
        <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-12 pt-8 lg:pt-12 grid grid-cols-1 lg:grid-cols-12 items-center gap-8">
            <div class="lg:col-span-7 text-white">
                <h1 class="text-4xl sm:text-5xl lg:text-[54px] font-extrabold tracking-tight leading-[1.08] uppercase">
                    Your Achievement<br>
                    <span class="text-indigo-100">Your Inspiration!</span>
                </h1>
                <p class="font-script text-2xl sm:text-3xl text-indigo-100 mt-2">Analyze. Strategize. Win.</p>
                <p class="text-xs sm:text-sm text-indigo-100/90 max-w-md mt-4 leading-relaxed">
                    Kenali prestasi, temukan karya, dan jadilah bagian dari generasi mahasiswa yang inspiratif.
                </p>

                <div class="mt-7 flex flex-wrap items-center gap-3">
                    <a href="{{ $dashboardUrl }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-white text-[#4C5ED1] hover:bg-indigo-50 text-xs font-bold shadow-lg shadow-indigo-950/20 transition">
                        <span>{{ auth()->check() ? 'Ke Dashboard' : 'Get Started' }}</span>
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" /></svg>
                    </a>
                </div>
            </div>

            <!-- Ilustrasi Kanan Hero -->
            <div class="hidden lg:flex lg:col-span-5 justify-end">
                <div class="relative bg-white/15 backdrop-blur-md border border-white/25 rounded-3xl p-3 text-white w-80 sm:w-96 shadow-2xl">
                    <div class="relative overflow-hidden rounded-2xl aspect-[4/3]">
                        <img 
                            src="{{ asset('images/isola-hero.jpeg') }}" 
                            alt="Villa Isola" 
                            class="w-full h-full object-cover hover:scale-105 transition duration-500"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/70 via-transparent to-transparent"></div>
                        
                        <div class="absolute bottom-3 left-3.5 right-3.5 flex items-center justify-between">
                            <div>
                                <span class="text-[10px] font-bold uppercase tracking-wider bg-white/20 backdrop-blur-sm px-2.5 py-0.5 rounded-full">Landmark</span>
                                <p class="text-xs font-bold mt-1">Villa Isola</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Search / Quick Filter Box -->
    <div x-data="{ tab: 'prestasi' }" class="relative z-20 max-w-5xl mx-auto px-6 -mt-14 lg:-mt-16">
        
        <!-- Tabs di atas card: Prestasi, Karya, Mahasiswa -->
        <div class="inline-flex bg-white/95 backdrop-blur-md rounded-t-2xl px-2 pt-2 shadow-sm border-t border-x border-slate-100">
            <button type="button" @click="tab = 'prestasi'" :class="tab === 'prestasi' ? 'text-[#5B6EE1] bg-indigo-50/80 font-semibold' : 'text-slate-500 hover:text-slate-800'" class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" /></svg>
                <span>Prestasi</span>
            </button>

            <button type="button" @click="tab = 'karya'" :class="tab === 'karya' ? 'text-[#5B6EE1] bg-indigo-50/80 font-semibold' : 'text-slate-500 hover:text-slate-800'" class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" /></svg>
                <span>Karya</span>
            </button>

            <button type="button" @click="tab = 'mahasiswa'" :class="tab === 'mahasiswa' ? 'text-[#5B6EE1] bg-indigo-50/80 font-semibold' : 'text-slate-500 hover:text-slate-800'" class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" /><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" /></svg>
                <span>Mahasiswa</span>
            </button>
        </div>

        <!-- Bar Pencarian Putih -->
        <div class="bg-white rounded-b-2xl rounded-tr-2xl p-5 shadow-[0_20px_50px_rgba(30,58,138,0.08)] border border-slate-100">
            
            <!-- FORM 1: PENCARIAN PRESTASI -->
            <form x-show="tab === 'prestasi'" action="{{ route('public.prestasi') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 items-center">
                <div class="lg:col-span-3 border-b sm:border-b-0 sm:border-r border-slate-100 pb-2 sm:pb-0 sm:pr-3">
                    <label class="block text-[10px] font-semibold text-slate-400 uppercase">Kategori Lomba</label>
                    <select name="kategori_id" class="w-full text-xs font-bold text-slate-800 bg-transparent focus:outline-none mt-1 cursor-pointer">
                        <option value="">Semua Kategori</option>
                        @foreach($katPrestasi as $kat)
                            <option value="{{ $kat->id }}">{{ $kat->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-3 border-b sm:border-b-0 lg:border-r border-slate-100 pb-2 sm:pb-0 sm:pr-3">
                    <label class="block text-[10px] font-semibold text-slate-400 uppercase">Tingkat</label>
                    <select name="tingkat" class="w-full text-xs font-bold text-slate-800 bg-transparent focus:outline-none mt-1 cursor-pointer">
                        <option value="">Semua Tingkat</option>
                        <option value="internasional">Internasional</option>
                        <option value="nasional">Nasional</option>
                        <option value="provinsi">Provinsi</option>
                        <option value="wilayah">Wilayah</option>
                        <option value="universitas">Universitas</option>
                    </select>
                </div>

                <div class="lg:col-span-2 border-b sm:border-b-0 sm:border-r border-slate-100 pb-2 sm:pb-0 sm:pr-3">
                    <label class="block text-[10px] font-semibold text-slate-400 uppercase">Tahun</label>
                    <select name="tahun" class="w-full text-xs font-bold text-slate-800 bg-transparent focus:outline-none mt-1 cursor-pointer">
                        <option value="">Semua Tahun</option>
                        @foreach($daftarTahun as $thn)
                            <option value="{{ $thn }}">{{ $thn }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-2 pb-2 sm:pb-0">
                    <label class="block text-[10px] font-semibold text-slate-400 uppercase">Kata Kunci</label>
                    <input type="text" name="q" placeholder="GEMASTIK, Juara 1..." class="w-full text-xs font-bold text-slate-800 placeholder-slate-300 focus:outline-none mt-1">
                </div>

                <div class="lg:col-span-2">
                    <button type="submit" class="w-full py-3 px-5 rounded-xl bg-[#5B6EE1] hover:bg-[#4c5ed1] text-white text-xs font-bold shadow-md shadow-indigo-500/25 transition">Cari Prestasi</button>
                </div>
            </form>

            <!-- FORM 2: PENCARIAN KARYA -->
            <form x-show="tab === 'karya'" style="display: none;" action="{{ route('public.karya') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 items-center">
                <div class="lg:col-span-3 border-b sm:border-b-0 sm:border-r border-slate-100 pb-2 sm:pb-0 sm:pr-3">
                    <label class="block text-[10px] font-semibold text-slate-400 uppercase">Kategori Karya</label>
                    <select name="kategori_id" class="w-full text-xs font-bold text-slate-800 bg-transparent focus:outline-none mt-1 cursor-pointer">
                        <option value="">Semua Kategori</option>
                        @foreach($katKarya as $kat)
                            <option value="{{ $kat->id }}">{{ $kat->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-3 border-b sm:border-b-0 lg:border-r border-slate-100 pb-2 sm:pb-0 sm:pr-3">
                    <label class="block text-[10px] font-semibold text-slate-400 uppercase">Sumber Karya</label>
                    <input type="text" name="sumber_karya" placeholder="Tugas Akhir, PKM, Mandiri..." class="w-full text-xs font-bold text-slate-800 placeholder-slate-300 focus:outline-none mt-1">
                </div>

                <div class="lg:col-span-2 border-b sm:border-b-0 sm:border-r border-slate-100 pb-2 sm:pb-0 sm:pr-3">
                    <label class="block text-[10px] font-semibold text-slate-400 uppercase">Tahun Pembuatan</label>
                    <select name="tahun_pembuatan" class="w-full text-xs font-bold text-slate-800 bg-transparent focus:outline-none mt-1 cursor-pointer">
                        <option value="">Semua Tahun</option>
                        @foreach($daftarTahun as $thn)
                            <option value="{{ $thn }}">{{ $thn }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-2 pb-2 sm:pb-0">
                    <label class="block text-[10px] font-semibold text-slate-400 uppercase">Judul Karya</label>
                    <input type="text" name="q" placeholder="Nama aplikasi / karya..." class="w-full text-xs font-bold text-slate-800 placeholder-slate-300 focus:outline-none mt-1">
                </div>

                <div class="lg:col-span-2">
                    <button type="submit" class="w-full py-3 px-5 rounded-xl bg-[#5B6EE1] hover:bg-[#4c5ed1] text-white text-xs font-bold shadow-md shadow-indigo-500/25 transition">Cari Karya</button>
                </div>
            </form>

            <!-- FORM 3: PENCARIAN MAHASISWA -->
            <form x-show="tab === 'mahasiswa'" style="display: none;" action="{{ route('public.mahasiswa') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 items-center">
                <div class="lg:col-span-3 border-b sm:border-b-0 sm:border-r border-slate-100 pb-2 sm:pb-0 sm:pr-3">
                    <label class="block text-[10px] font-semibold text-slate-400 uppercase">Program Studi</label>
                    <input type="text" value="Pendidikan Ilmu Komputer" readonly class="w-full text-xs font-bold text-slate-800 bg-transparent focus:outline-none mt-1">
                </div>

                <div class="lg:col-span-3 border-b sm:border-b-0 lg:border-r border-slate-100 pb-2 sm:pb-0 sm:pr-3">
                    <label class="block text-[10px] font-semibold text-slate-400 uppercase">Angkatan</label>
                    <select name="angkatan" class="w-full text-xs font-bold text-slate-800 bg-transparent focus:outline-none mt-1 cursor-pointer">
                        <option value="">Semua Angkatan</option>
                        @foreach($daftarTahun as $thn)
                            <option value="{{ $thn }}">{{ $thn }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-4 border-b sm:border-b-0 sm:border-r border-slate-100 pb-2 sm:pb-0 sm:pr-3">
                    <label class="block text-[10px] font-semibold text-slate-400 uppercase">Nama Mahasiswa atau NIM</label>
                    <input type="text" name="q" placeholder="Ketik nama atau NIM..." class="w-full text-xs font-bold text-slate-800 placeholder-slate-300 focus:outline-none mt-1">
                </div>

                <div class="lg:col-span-2">
                    <button type="submit" class="w-full py-3 px-5 rounded-xl bg-[#5B6EE1] hover:bg-[#4c5ed1] text-white text-xs font-bold shadow-md shadow-indigo-500/25 transition">Cari Profil</button>
                </div>
            </form>

        </div>
    </div>

    <!-- SECTION 1: KATEGORI PRESTASI & KARYA (Terpisah & Dinamis dari Database) -->
    <section id="categories" class="scroll-mt-7 max-w-7xl mx-auto px-6 lg:px-12 pt-16 pb-10">
        <div class="mt-10 mb-8">
            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Kategori Prestasi & Karya</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Jelajahi kategori kejuaraan dan portofolio karya mahasiswa Pendidikan Ilmu Komputer.</p>
        </div>

        @php
            $gambarPrestasi = [
                'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=400&q=80',
                'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=400&q=80',
            ];
            $gambarKarya = [
                'https://images.unsplash.com/photo-1555949963-aa79dcee981c?auto=format&fit=crop&w=400&q=80',
                'https://images.unsplash.com/photo-1586717791821-3f44a563fa4c?auto=format&fit=crop&w=400&q=80',
                'https://images.unsplash.com/photo-1532094349884-543bc11b234d?auto=format&fit=crop&w=400&q=80',
            ];
        @endphp

        <div class="space-y-10">
            {{-- Sub-bagian Kategori Prestasi (tabel kategori_prestasi) --}}
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-[#5B6EE1] mb-4">Kategori Prestasi</h3>
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-6 text-center">
                    @forelse($katPrestasi as $index => $kat)
                        <a href="{{ url('/prestasi?kategori_id=' . $kat->id) }}" class="group flex flex-col items-center">
                            <div class="w-28 h-28 sm:w-32 sm:h-32 rounded-full overflow-hidden shadow-md border-4 border-white group-hover:border-[#5B6EE1] transition duration-300">
                                <img src="{{ $gambarPrestasi[$index % count($gambarPrestasi)] }}" alt="{{ $kat->nama }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            </div>
                            <span class="text-xs sm:text-sm font-bold text-slate-800 group-hover:text-[#5B6EE1] mt-3 transition">{{ $kat->nama }}</span>
                        </a>
                    @empty
                        <div class="col-span-full py-4 text-xs text-slate-400">
                            Belum ada kategori prestasi di database.
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Sub-bagian Kategori Karya (tabel kategori_karya) --}}
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-[#5B6EE1] mb-4">Kategori Karya</h3>
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-6 text-center">
                    @forelse($katKarya as $index => $kat)
                        <a href="{{ url('/karya?kategori_id=' . $kat->id) }}" class="group flex flex-col items-center">
                            <div class="w-28 h-28 sm:w-32 sm:h-32 rounded-full overflow-hidden shadow-md border-4 border-white group-hover:border-[#5B6EE1] transition duration-300">
                                <img src="{{ $gambarKarya[$index % count($gambarKarya)] }}" alt="{{ $kat->nama }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            </div>
                            <span class="text-xs sm:text-sm font-bold text-slate-800 group-hover:text-[#5B6EE1] mt-3 transition">{{ $kat->nama }}</span>
                        </a>
                    @empty
                        <div class="col-span-full py-4 text-xs text-slate-400">
                            Belum ada kategori karya di database.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 2: PRESTASI & KARYA UNGGULAN (4 Kartu + Navigasi Panah Kiri/Kanan) -->
    <section id="featured-works" x-data="{ page: 0, total: {{ $unggulan->count() }}, perPage: 4 }" class="scroll-mt-11 max-w-7xl mx-auto px-6 lg:px-12 py-10">
        <div class="flex items-end justify-between mb-7">
            <div class="mt-5">
                <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Prestasi & Karya Populer</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">Pencapaian terbaik mahasiswa di tingkat nasional maupun internasional.</p>
            </div>

            <!-- Tombol Navigasi Bulat Kiri & Kanan -->
            <div class="flex items-center gap-2">
                <button type="button"
                        @click="page = page > 0 ? page - 1 : 0"
                        :disabled="page === 0"
                        :class="page === 0 ? 'opacity-40 cursor-not-allowed' : 'hover:border-[#5B6EE1] hover:text-[#5B6EE1]'"
                        class="w-9 h-9 rounded-full bg-white border border-slate-200 text-slate-500 flex items-center justify-center shadow-sm transition"
                        aria-label="Previous">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
                </button>
                <button type="button"
                        @click="if ((page + 1) * perPage < total) page++"
                        :disabled="(page + 1) * perPage >= total"
                        :class="(page + 1) * perPage >= total ? 'opacity-40 cursor-not-allowed' : 'hover:bg-[#4c5ed1]'"
                        class="w-9 h-9 rounded-full bg-[#5B6EE1] text-white flex items-center justify-center shadow-md shadow-indigo-500/25 transition"
                        aria-label="Next">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                </button>
            </div>
        </div>

        <!-- Grid Kartu Karya -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @forelse($unggulan as $idx => $item)
                <div x-show="{{ $idx }} >= page * perPage && {{ $idx }} < (page + 1) * perPage"
                     class="bg-white rounded-2xl overflow-hidden shadow-[0_10px_30px_rgba(30,58,138,0.06)] border border-slate-100 flex flex-col justify-between group">
                    <div class="relative h-44 overflow-hidden bg-slate-100">
                        <img src="{{ $item['gambar'] }}" alt="{{ $item['judul'] }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <span class="absolute bottom-3 left-3 px-2.5 py-1 rounded-full bg-slate-900/60 backdrop-blur-sm text-white text-[10px] font-semibold line-clamp-1 max-w-[85%]">
                            {{ $item['event'] }}
                        </span>
                    </div>
                    <div class="p-4 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900 line-clamp-1">{{ $item['judul'] }}</h3>
                            <p class="text-[11px] text-slate-400 mt-0.5">{{ $item['penulis'] }} • Angkatan {{ $item['angkatan'] }}</p>
                        </div>
                        <div class="flex items-center justify-between pt-4 mt-4 border-t border-slate-100">
                            <span class="text-xs font-extrabold text-slate-900">{{ $item['badge'] }}</span>
                            <a href="{{ $item['url'] }}" class="px-3 py-1.5 rounded-lg bg-indigo-50 hover:bg-[#5B6EE1] text-[#5B6EE1] hover:text-white text-[11px] font-semibold transition">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-2xl border border-slate-100 p-10 text-center">
                    <p class="text-sm font-semibold text-slate-600">Belum ada prestasi atau karya yang dipublikasikan.</p>
                    <p class="text-xs text-slate-400 mt-1">Data akan tampil otomatis setelah pengajuan mahasiswa disetujui oleh verifikator.</p>
                </div>
            @endforelse
        </div>
    </section>

    <!-- SECTION 3: BANNER KEUNGGULAN PLATFORM (3 Poin Kiri + Foto Besar Kanan) -->
    <section id="about" class="scroll-mt-17 max-w-7xl mx-auto px-6 lg:px-12 py-8">
        <div class="bg-gradient-to-r from-[#EEF2FF] via-white to-[#EEF2FF] rounded-3xl p-6 sm:p-8 lg:p-10 shadow-sm border border-indigo-100/80 grid grid-cols-1 lg:grid-cols-12 items-center gap-8 relative overflow-hidden">
            
            <!-- 3 Poin Keunggulan di Kiri -->
            <div class="lg:col-span-6 space-y-6">
                <div class="flex items-start gap-4">
                    <div class="w-11 h-11 rounded-xl bg-[#5B6EE1] text-white flex items-center justify-center shrink-0 shadow-md shadow-indigo-500/20">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Arsip Terverifikasi Prodi</h3>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">Seluruh data prestasi dan karya mahasiswa divalidasi langsung oleh tim Pendidikan Ilmu Komputer.</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="w-11 h-11 rounded-xl bg-[#5B6EE1] text-white flex items-center justify-center shrink-0 shadow-md shadow-indigo-500/20">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Portofolio Digital Terpusat</h3>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">Dokumentasi lengkap proyek aplikasi, publikasi ilmiah, hingga sertifikat kejuaraan dalam satu tempat.</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="w-11 h-11 rounded-xl bg-[#5B6EE1] text-white flex items-center justify-center shrink-0 shadow-md shadow-indigo-500/20">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Inspirasi & Kolaborasi Tim</h3>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">Temukan rekan tim lintas angkatan untuk mempersiapkan kompetisi teknologi berikutnya.</p>
                    </div>
                </div>
            </div>

            <!-- Foto Kanan -->
            <div class="lg:col-span-6">
                <div class="relative rounded-2xl overflow-hidden shadow-lg aspect-[16/10]">
                    <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=900&q=80" alt="Kolaborasi Mahasiswa" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#2B44B8]/40 via-transparent to-transparent"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER RINGKAS -->
    <footer class="bg-white border-t border-slate-200/80 py-6 text-center text-xs text-slate-400">
        &copy; {{ date('Y') }} SIPAKAR — Computer Science Education. All rights reserved.
    </footer>
</body>
</html>