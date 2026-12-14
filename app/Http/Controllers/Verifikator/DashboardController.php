<?php

namespace App\Http\Controllers\Verifikator;

use App\Http\Controllers\Controller;
use App\Models\Karya;
use App\Models\Prestasi;
use App\Models\Verifikasi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $user = Auth::user();

        $pendingPrestasi   = Prestasi::where('status', 'menunggu')->count();
        $pendingKarya      = Karya::where('status', 'menunggu')->count();
        $totalPending      = $pendingPrestasi + $pendingKarya;

        $totalDisetujui    = Prestasi::where('status', 'disetujui')->count()
                           + Karya::where('status', 'disetujui')->count();
        $totalDitolak      = Prestasi::where('status', 'ditolak')->count()
                           + Karya::where('status', 'ditolak')->count();
        $totalDiprosesSaya = Verifikasi::where('diverifikasi_oleh', $user->id)->count();

        $prestasiBaru = Prestasi::with(['user', 'kategori'])
            ->where('status', 'menunggu')
            ->latest()
            ->take(5)
            ->get()
            ->map(fn ($p) => [
                'id'         => $p->id,
                'jenis'      => 'prestasi',
                'mahasiswa'  => $p->user->name ?? 'Mahasiswa',
                'nim'        => $p->user->nim ?? '-',
                'judul'      => $p->nama_prestasi,
                'kategori'   => $p->kategori->nama ?? '-',
                'info_extra' => $p->peringkat . ' • ' . $p->tingkat,
                'tanggal'    => $p->created_at,
            ]);

        $karyaBaru = Karya::with(['user', 'kategori'])
            ->where('status', 'menunggu')
            ->latest()
            ->take(5)
            ->get()
            ->map(fn ($k) => [
                'id'         => $k->id,
                'jenis'      => 'karya',
                'mahasiswa'  => $k->user->name ?? 'Mahasiswa',
                'nim'        => $k->user->nim ?? '-',
                'judul'      => $k->judul_karya,
                'kategori'   => $k->kategori->nama ?? '-',
                'info_extra' => 'Tahun ' . $k->tahun_pembuatan,
                'tanggal'    => $k->created_at,
            ]);

        $antreanTerbaru = $prestasiBaru->concat($karyaBaru)
            ->sortByDesc('tanggal')
            ->take(6)
            ->values();

        return view('verifikator.dashboard', compact(
            'user',
            'pendingPrestasi',
            'pendingKarya',
            'totalPending',
            'totalDisetujui',
            'totalDitolak',
            'totalDiprosesSaya',
            'antreanTerbaru'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
