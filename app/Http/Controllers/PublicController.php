<?php

namespace App\Http\Controllers;

use App\Models\Karya;
use App\Models\KategoriKarya;
use App\Models\KategoriPrestasi;
use App\Models\Prestasi;
use App\Models\User;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function beranda()
    {
        $katPrestasi = KategoriPrestasi::orderBy('nama')->get();
        $katKarya = KategoriKarya::orderBy('nama')->get();

        $prestasiUnggulan = Prestasi::with(['user', 'kategori'])
            ->where('status', 'disetujui')
            ->latest()
            ->take(4)
            ->get()
            ->map(function ($p) {
                $fallback = 'https://images.unsplash.com/photo-1555949963-aa79dcee981c?auto=format&fit=crop&w=600&q=80';
                return [
                    'id'       => $p->id,
                    'jenis'    => 'prestasi',
                    'judul'    => $p->nama_prestasi,
                    'penulis'  => $p->user->name ?? 'Mahasiswa',
                    'angkatan' => $p->user->angkatan ?? '-',
                    'event'    => $p->penyelenggara,
                    'badge'    => $p->peringkat . ' • ' . ucfirst($p->tingkat),
                    'gambar'   => $this->resolveImageUrl($p->file_bukti, $fallback),
                    'url'      => route('public.prestasi.detail', $p->id),
                ];
            });

        $karyaUnggulan = Karya::with(['user', 'kategori'])
            ->where('status', 'disetujui')
            ->latest()
            ->take(4)
            ->get()
            ->map(function ($k) {
                $fallback = 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=600&q=80';
                return [
                    'id'       => $k->id,
                    'jenis'    => 'karya',
                    'judul'    => $k->judul_karya,
                    'penulis'  => $k->user->name ?? 'Mahasiswa',
                    'angkatan' => $k->user->angkatan ?? '-',
                    'event'    => $k->kategori->nama ?? 'Karya Mahasiswa',
                    'badge'    => 'Tahun ' . $k->tahun_pembuatan,
                    'gambar'   => $this->resolveImageUrl($k->file_karya, $fallback),
                    'url'      => route('public.karya.detail', $k->id),
                ];
            });

        $unggulan = $prestasiUnggulan->concat($karyaUnggulan)->take(8)->values();
        $daftarTahun = range(date('Y'), 2022);

        return view('public.beranda', compact(
            'katPrestasi',
            'katKarya',
            'unggulan',
            'daftarTahun'
        ));
    }

    public function prestasi(Request $request)
    {
        $katPrestasi = KategoriPrestasi::orderBy('nama')->get();
        $daftarTahun = range(date('Y'), 2022);

        $query = Prestasi::with(['user', 'kategori'])
            ->where('status', 'disetujui');

        if ($request->filled('kategori_id')) {
            $query->where('kategori_prestasi_id', $request->kategori_id);
        }

        if ($request->filled('tingkat')) {
            $query->where('tingkat', $request->tingkat);
        }

        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('nama_prestasi', 'like', "%{$q}%")
                    ->orWhere('penyelenggara', 'like', "%{$q}%")
                    ->orWhere('peringkat', 'like', "%{$q}%")
                    ->orWhereHas('user', function ($u) use ($q) {
                        $u->where('name', 'like', "%{$q}%")
                          ->orWhere('nim', 'like', "%{$q}%");
                    });
            });
        }

        $prestasis = $query->latest()->paginate(12)->withQueryString();

        return view('public.katalog', [
            'mode'        => 'prestasi',
            'items'       => $prestasis,
            'kategoris'   => $katPrestasi,
            'daftarTahun' => $daftarTahun,
            'filters'     => $request->all(),
        ]);
    }

    public function karya(Request $request)
    {
        $katKarya = KategoriKarya::orderBy('nama')->get();
        $daftarTahun = range(date('Y'), 2022);

        $query = Karya::with(['user', 'kategori'])
            ->where('status', 'disetujui');

        if ($request->filled('kategori_id')) {
            $query->where('kategori_karya_id', $request->kategori_id);
        }

        if ($request->filled('sumber_karya')) {
            $query->where('sumber_karya', 'like', '%' . $request->sumber_karya . '%');
        }

        if ($request->filled('tahun_pembuatan')) {
            $query->where('tahun_pembuatan', $request->tahun_pembuatan);
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('judul_karya', 'like', "%{$q}%")
                    ->orWhere('deskripsi', 'like', "%{$q}%")
                    ->orWhereHas('user', function ($u) use ($q) {
                        $u->where('name', 'like', "%{$q}%")
                          ->orWhere('nim', 'like', "%{$q}%");
                    });
            });
        }

        $karyas = $query->latest()->paginate(12)->withQueryString();

        return view('public.katalog', [
            'mode'        => 'karya',
            'items'       => $karyas,
            'kategoris'   => $katKarya,
            'daftarTahun' => $daftarTahun,
            'filters'     => $request->all(),
        ]);
    }

    public function mahasiswa(Request $request)
    {
        $daftarTahun = range(date('Y'), 2022);

        $query = User::where('role', 'mahasiswa')
            ->where('aktif', 1)
            ->withCount([
                'prestasi' => fn ($q) => $q->where('status', 'disetujui'),
                'karya'    => fn ($q) => $q->where('status', 'disetujui'),
            ]);

        if ($request->filled('angkatan')) {
            $query->where('angkatan', $request->angkatan);
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('nim', 'like', "%{$q}%");
            });
        }

        $mahasiswas = $query->orderBy('name')->paginate(12)->withQueryString();

        return view('public.mahasiswa', [
            'mahasiswas'  => $mahasiswas,
            'daftarTahun' => $daftarTahun,
            'filters'     => $request->all(),
        ]);
    }

    public function detailPrestasi(Prestasi $prestasi)
    {
        abort_unless($prestasi->status === 'disetujui', 404);
        $prestasi->load(['user', 'kategori']);

        return view('public.detail', [
            'jenis' => 'prestasi',
            'item'  => $prestasi,
        ]);
    }

    public function detailKarya(Karya $karya)
    {
        abort_unless($karya->status === 'disetujui', 404);
        $karya->load(['user', 'kategori']);

        return view('public.detail', [
            'jenis' => 'karya',
            'item'  => $karya,
        ]);
    }

    private function resolveImageUrl(?string $path, string $fallback): string
    {
        if (!$path) {
            return $fallback;
        }

        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'])) {
            return asset('storage/' . $path);
        }

        return $fallback;
    }
}