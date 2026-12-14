<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Karya;
use App\Models\Prestasi;
use App\Models\User;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{

    public function index()
    {
        // 1. Statistik Status Pengajuan (Gabungan Prestasi + Karya)
        $prestasiDisetujui = Prestasi::where('status', 'disetujui')->count();
        $prestasiPending   = Prestasi::where('status', 'menunggu')->count();
        $prestasiDitolak   = Prestasi::where('status', 'ditolak')->count();

        $karyaDisetujui = Karya::where('status', 'disetujui')->count();
        $karyaPending   = Karya::where('status', 'menunggu')->count();
        $karyaDitolak   = Karya::where('status', 'ditolak')->count();

        $totalDisetujui = $prestasiDisetujui + $karyaDisetujui;
        $totalPending   = $prestasiPending + $karyaPending;
        $totalDitolak   = $prestasiDitolak + $karyaDitolak;
        $totalPengajuan = $totalDisetujui + $totalPending + $totalDitolak;

        // Persentase untuk Progress Bar (hindari pembagian dengan 0)
        $persenDisetujui = $totalPengajuan > 0 ? round(($totalDisetujui / $totalPengajuan) * 100) : 0;
        $persenPending   = $totalPengajuan > 0 ? round(($totalPending / $totalPengajuan) * 100) : 0;
        $persenDitolak   = $totalPengajuan > 0 ? max(0, 100 - $persenDisetujui - $persenPending) : 0;

        // 2. 4 Kartu Statistik Utama
        $totalPrestasi    = Prestasi::count();
        $totalKarya       = Karya::count();
        $totalMahasiswa   = User::where('role', 'mahasiswa')->count();
        $totalVerifikator = User::where('role', 'verifikator')->count();

        // 3. Pengajuan Terbaru (Status 'menunggu' dari Prestasi & Karya, ambil 6 terbaru)
        $latestPrestasi = Prestasi::with(['mahasiswa', 'kategori'])
            ->where('status', 'menunggu')
            ->latest()
            ->take(6)
            ->get()
            ->map(function ($item) {
                return (object) [
                    'id'         => $item->id,
                    'mahasiswa'  => $item->mahasiswa,
                    'judul'      => $item->nama_prestasi,
                    'kategori'   => $item->kategori,
                    'jenis'      => 'prestasi',
                    'created_at' => $item->created_at,
                ];
            });

        $latestKarya = Karya::with(['mahasiswa', 'kategori'])
            ->where('status', 'menunggu')
            ->latest()
            ->take(6)
            ->get()
            ->map(function ($item) {
                return (object) [
                    'id'         => $item->id,
                    'mahasiswa'  => $item->mahasiswa,
                    'judul'      => $item->judul_karya,
                    'kategori'   => $item->kategori,
                    'jenis'      => 'karya',
                    'created_at' => $item->created_at,
                ];
            });

        $pengajuanTerbaru = $latestPrestasi
            ->concat($latestKarya)
            ->sortByDesc('created_at')
            ->take(6)
            ->values();

        return view('admin.dashboard', compact(
            'totalPengajuan',
            'totalDisetujui',
            'totalPending',
            'totalDitolak',
            'persenDisetujui',
            'persenPending',
            'persenDitolak',
            'totalPrestasi',
            'totalKarya',
            'totalMahasiswa',
            'totalVerifikator',
            'pengajuanTerbaru'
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
