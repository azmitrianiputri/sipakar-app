<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Karya;
use App\Models\Prestasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MahasiswaDashboardController extends Controller
{

    public function index()
    {
        $user = Auth::user();

        // 1. Statistik Prestasi & Karya Milik Mahasiswa Login
        $prestasiDisetujui = Prestasi::where('user_id', $user->id)->where('status', 'disetujui')->count();
        $prestasiPending   = Prestasi::where('user_id', $user->id)->where('status', 'menunggu')->count();
        $prestasiDitolak   = Prestasi::where('user_id', $user->id)->where('status', 'ditolak')->count();

        $karyaDisetujui = Karya::where('user_id', $user->id)->where('status', 'disetujui')->count();
        $karyaPending   = Karya::where('user_id', $user->id)->where('status', 'menunggu')->count();
        $karyaDitolak   = Karya::where('user_id', $user->id)->where('status', 'ditolak')->count();

        $totalPrestasi = $prestasiDisetujui + $prestasiPending + $prestasiDitolak;
        $totalKarya    = $karyaDisetujui + $karyaPending + $karyaDitolak;

        $totalDisetujui = $prestasiDisetujui + $karyaDisetujui;
        $totalPending   = $prestasiPending + $karyaPending;
        $totalDitolak   = $prestasiDitolak + $karyaDitolak;
        $totalSemua     = $totalDisetujui + $totalPending + $totalDitolak;

        // Total Poin dari Prestasi yang sudah disetujui
        $totalPoin = Prestasi::where('user_id', $user->id)
            ->where('status', 'disetujui')
            ->sum('poin');

        // Persentase Progress Bar Status
        $persenDisetujui = $totalSemua > 0 ? round(($totalDisetujui / $totalSemua) * 100) : 0;
        $persenPending   = $totalSemua > 0 ? round(($totalPending / $totalSemua) * 100) : 0;
        $persenDitolak   = $totalSemua > 0 ? max(0, 100 - $persenDisetujui - $persenPending) : 0;

        // 2. Riwayat Pengajuan Terbaru Milik Mahasiswa (Gabungan Prestasi & Karya)
        $latestPrestasi = Prestasi::with(['kategori', 'verifikasi'])
            ->where('user_id', $user->id)
            ->latest()
            ->take(6)
            ->get()
            ->map(function ($item) {
                return (object) [
                    'id'         => $item->id,
                    'judul'      => $item->nama_prestasi,
                    'kategori'   => $item->kategori->nama ?? '-',
                    'jenis'      => 'prestasi',
                    'status'     => $item->status,
                    'catatan'    => $item->verifikasi->last()?->catatan,
                    'created_at' => $item->created_at,
                ];
            });

        $latestKarya = Karya::with(['kategori', 'verifikasi'])
            ->where('user_id', $user->id)
            ->latest()
            ->take(6)
            ->get()
            ->map(function ($item) {
                return (object) [
                    'id'         => $item->id,
                    'judul'      => $item->judul_karya,
                    'kategori'   => $item->kategori->nama ?? '-',
                    'jenis'      => 'karya',
                    'status'     => $item->status,
                    'catatan'    => $item->verifikasi->last()?->catatan,
                    'created_at' => $item->created_at,
                ];
            });

        $riwayatTerbaru = $latestPrestasi
            ->concat($latestKarya)
            ->sortByDesc('created_at')
            ->take(6)
            ->values();

        return view('mahasiswa.dashboard', compact(
            'user',
            'totalPrestasi',
            'totalKarya',
            'totalPoin',
            'totalSemua',
            'totalDisetujui',
            'totalPending',
            'totalDitolak',
            'persenDisetujui',
            'persenPending',
            'persenDitolak',
            'riwayatTerbaru'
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
