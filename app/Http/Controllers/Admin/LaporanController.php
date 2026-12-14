<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Karya;
use App\Models\KategoriKarya;
use App\Models\KategoriPrestasi;
use App\Models\Prestasi;
use App\Models\User;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $tahun    = $request->input('tahun');
        $angkatan = $request->input('angkatan');
        $status   = $request->input('status', 'disetujui'); // Default 'disetujui'

        // Query Dasar Prestasi
        $prestasiQuery = Prestasi::with(['mahasiswa', 'kategori'])
            ->when($tahun, fn($q) => $q->where('tahun', $tahun))
            ->when($status && $status !== 'semua', fn($q) => $q->where('status', $status))
            ->when($angkatan, fn($q) => $q->whereHas('mahasiswa', fn($u) => $u->where('angkatan', $angkatan)));

        // Query Dasar Karya
        $karyaQuery = Karya::with(['mahasiswa', 'kategori'])
            ->when($tahun, fn($q) => $q->where('tahun_pembuatan', $tahun))
            ->when($status && $status !== 'semua', fn($q) => $q->where('status', $status))
            ->when($angkatan, fn($q) => $q->whereHas('mahasiswa', fn($u) => $u->where('angkatan', $angkatan)));

        $prestasis = (clone $prestasiQuery)->latest()->get();
        $karyas    = (clone $karyaQuery)->latest()->get();

        // 1. Statistik KPI
        $totalPrestasi = $prestasis->count();
        $totalKarya    = $karyas->count();
        $totalPoin     = $prestasis->sum('poin');
        $mahasiswaUnik = $prestasis->pluck('user_id')->merge($karyas->pluck('user_id'))->unique()->count();

        // 2. Rekap Prestasi per Tingkat
        $daftarTingkat = ['Internasional', 'Nasional', 'Regional / Provinsi', 'Universitas / Lokal'];
        $rekapTingkat  = collect($daftarTingkat)->map(function ($t) use ($prestasis) {
            $subset = $prestasis->where('tingkat', $t);
            return [
                'tingkat' => $t,
                'jumlah'  => $subset->count(),
                'poin'    => $subset->sum('poin'),
            ];
        });

        // 3. Rekap per Kategori Prestasi & Karya
        $rekapKategoriPrestasi = KategoriPrestasi::orderBy('nama')->get()->map(function ($kat) use ($prestasis) {
            $subset = $prestasis->where('kategori_prestasi_id', $kat->id);
            return [
                'nama'   => $kat->nama,
                'jumlah' => $subset->count(),
                'poin'   => $subset->sum('poin'),
            ];
        });

        $rekapKategoriKarya = KategoriKarya::orderBy('nama')->get()->map(function ($kat) use ($karyas) {
            return [
                'nama'   => $kat->nama,
                'jumlah' => $karyas->where('kategori_karya_id', $kat->id)->count(),
            ];
        });

        // 4. Leaderboard Mahasiswa Berprestasi & Berkarya
        $leaderboard = User::where('role', 'mahasiswa')
            ->when($angkatan, fn($q) => $q->where('angkatan', $angkatan))
            ->get()
            ->map(function ($mhs) use ($prestasis, $karyas) {
                $pMhs = $prestasis->where('user_id', $mhs->id);
                $kMhs = $karyas->where('user_id', $mhs->id);
                return [
                    'name'            => $mhs->name,
                    'nim'             => $mhs->nim,
                    'angkatan'        => $mhs->angkatan,
                    'jumlah_prestasi' => $pMhs->count(),
                    'jumlah_karya'    => $kMhs->count(),
                    'total_poin'      => $pMhs->sum('poin'),
                ];
            })
            ->filter(fn($row) => $row['jumlah_prestasi'] > 0 || $row['jumlah_karya'] > 0)
            ->sortByDesc(fn($row) => [$row['total_poin'], $row['jumlah_prestasi'], $row['jumlah_karya']])
            ->values();

        // Data Opsi Filter Dropdown
        $listTahun = Prestasi::select('tahun')->whereNotNull('tahun')->pluck('tahun')
            ->merge(Karya::select('tahun_pembuatan')->whereNotNull('tahun_pembuatan')->pluck('tahun_pembuatan'))
            ->unique()->sortDesc()->values();

        $listAngkatan = User::where('role', 'mahasiswa')
            ->whereNotNull('angkatan')->distinct()->orderByDesc('angkatan')->pluck('angkatan');

        return view('admin.laporan', compact(
            'tahun',
            'angkatan',
            'status',
            'totalPrestasi',
            'totalKarya',
            'totalPoin',
            'mahasiswaUnik',
            'rekapTingkat',
            'rekapKategoriPrestasi',
            'rekapKategoriKarya',
            'leaderboard',
            'prestasis',
            'karyas',
            'listTahun',
            'listAngkatan'
        ));
    }

    public function exportCsv(Request $request)
    {
        $tahun    = $request->input('tahun');
        $angkatan = $request->input('angkatan');
        $status   = $request->input('status', 'disetujui');

        $prestasis = Prestasi::with(['mahasiswa', 'kategori'])
            ->when($tahun, fn($q) => $q->where('tahun', $tahun))
            ->when($status && $status !== 'semua', fn($q) => $q->where('status', $status))
            ->when($angkatan, fn($q) => $q->whereHas('mahasiswa', fn($u) => $u->where('angkatan', $angkatan)))
            ->latest()->get();

        $karyas = Karya::with(['mahasiswa', 'kategori'])
            ->when($tahun, fn($q) => $q->where('tahun_pembuatan', $tahun))
            ->when($status && $status !== 'semua', fn($q) => $q->where('status', $status))
            ->when($angkatan, fn($q) => $q->whereHas('mahasiswa', fn($u) => $u->where('angkatan', $angkatan)))
            ->latest()->get();

        $filename = 'laporan-sipakar-' . ($tahun ?: 'semua-tahun') . '-' . now()->format('Ymd_His') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($prestasis, $karyas) {
            $file = fopen('php://output', 'w');
            // BOM UTF-8 agar rapi saat dibuka di Microsoft Excel
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, ['Jenis', 'NIM', 'Nama Mahasiswa', 'Angkatan', 'Judul / Nama Prestasi', 'Kategori', 'Tingkat / Sumber', 'Peringkat', 'Tahun', 'Poin', 'Status']);

            foreach ($prestasis as $p) {
                fputcsv($file, [
                    'Prestasi',
                    $p->mahasiswa->nim ?? '-',
                    $p->mahasiswa->name ?? '-',
                    $p->mahasiswa->angkatan ?? '-',
                    $p->nama_prestasi,
                    $p->kategori->nama ?? '-',
                    $p->tingkat,
                    $p->peringkat,
                    $p->tahun ?? '-',
                    $p->poin,
                    ucfirst($p->status),
                ]);
            }

            foreach ($karyas as $k) {
                fputcsv($file, [
                    'Karya',
                    $k->mahasiswa->nim ?? '-',
                    $k->mahasiswa->name ?? '-',
                    $k->mahasiswa->angkatan ?? '-',
                    $k->judul_karya,
                    $k->kategori->nama ?? '-',
                    $k->sumber_karya ?? '-',
                    '-',
                    $k->tahun_pembuatan ?? '-',
                    0,
                    ucfirst($k->status),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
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
