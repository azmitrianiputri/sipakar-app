<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Karya;
use App\Models\Prestasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RepositoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user   = Auth::user();
        $userId = $user->id;

        $search = $request->input('search');
        $jenis  = $request->input('jenis'); // 'prestasi' | 'karya' | ''
        $tahun  = $request->input('tahun');

        // Default: hanya tampilkan yang sudah disetujui (sah masuk repository)
        $prestasiQuery = Prestasi::with('kategori')
            ->where('user_id', $userId)
            ->where('status', 'disetujui');

        $karyaQuery = Karya::with('kategori')
            ->where('user_id', $userId)
            ->where('status', 'disetujui');

        if ($search) {
            $prestasiQuery->where(function ($q) use ($search) {
                $q->where('nama_prestasi', 'like', "%{$search}%")
                  ->orWhere('penyelenggara', 'like', "%{$search}%")
                  ->orWhere('peringkat', 'like', "%{$search}%");
            });

            $karyaQuery->where(function ($q) use ($search) {
                $q->where('judul_karya', 'like', "%{$search}%")
                  ->orWhere('sumber_karya', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if ($tahun) {
            $prestasiQuery->where('tahun', $tahun);
            $karyaQuery->where('tahun_pembuatan', $tahun);
        }

        $prestasis = ($jenis === 'karya') ? collect() : $prestasiQuery->orderByDesc('tahun')->latest()->get();
        $karyas    = ($jenis === 'prestasi') ? collect() : $karyaQuery->orderByDesc('tahun_pembuatan')->latest()->get();

        // Gabungkan menjadi koleksi item portofolio terpadu
        $items = collect();

        foreach ($prestasis as $p) {
            $items->push([
                'tipe'        => 'prestasi',
                'judul'       => $p->nama_prestasi,
                'kategori'    => $p->kategori->nama ?? 'Prestasi',
                'sub_info'    => $p->penyelenggara,
                'badge_utama' => $p->peringkat,
                'badge_kedua' => $p->tingkat,
                'tahun'       => (int) $p->tahun,
                'poin'        => (int) $p->poin,
                'deskripsi'   => $p->deskripsi ?: 'Tidak ada deskripsi tambahan.',
                'file_url'    => $p->file_bukti ? asset('storage/' . $p->file_bukti) : '',
                'link_url'    => '',
                'created_at'  => $p->created_at,
            ]);
        }

        foreach ($karyas as $k) {
            $items->push([
                'tipe'        => 'karya',
                'judul'       => $k->judul_karya,
                'kategori'    => $k->kategori->nama ?? 'Karya',
                'sub_info'    => $k->sumber_karya ?: 'Karya Mandiri / Akademik',
                'badge_utama' => $k->kategori->nama ?? 'Karya',
                'badge_kedua' => $k->tautan_proyek ? 'Tersedia Tautan' : 'Dokumentasi Berkas',
                'tahun'       => (int) $k->tahun_pembuatan,
                'poin'        => null,
                'deskripsi'   => $k->deskripsi ?: 'Tidak ada deskripsi tambahan.',
                'file_url'    => $k->file_karya ? asset('storage/' . $k->file_karya) : '',
                'link_url'    => $k->tautan_proyek ?? '',
                'created_at'  => $k->created_at,
            ]);
        }

        // Urutkan berdasarkan tahun terbaru
        $items = $items->sortByDesc(fn ($item) => [$item['tahun'], $item['created_at']])->values();

        // Daftar tahun unik untuk dropdown filter
        $daftarTahun = Prestasi::where('user_id', $userId)->where('status', 'disetujui')->pluck('tahun')
            ->merge(Karya::where('user_id', $userId)->where('status', 'disetujui')->pluck('tahun_pembuatan'))
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();

        // Ringkasan statistik repository sah
        $totalPrestasiSah = Prestasi::where('user_id', $userId)->where('status', 'disetujui')->count();
        $totalKaryaSah    = Karya::where('user_id', $userId)->where('status', 'disetujui')->count();
        $totalPoinSah     = Prestasi::where('user_id', $userId)->where('status', 'disetujui')->sum('poin');

        return view('mahasiswa.repository', compact(
            'user',
            'items',
            'daftarTahun',
            'totalPrestasiSah',
            'totalKaryaSah',
            'totalPoinSah'
        ));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }
}
