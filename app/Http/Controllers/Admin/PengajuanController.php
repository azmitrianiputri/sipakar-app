<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Karya;
use App\Models\Prestasi;
use App\Models\Verifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengajuanController extends Controller
{

    public function index()
    {
        // Ambil semua pengajuan yang statusnya masih 'menunggu'
        $pengajuanPrestasi = Prestasi::with(['mahasiswa', 'kategori'])
            ->where('status', 'menunggu')
            ->latest()
            ->get();

        $pengajuanKarya = Karya::with(['mahasiswa', 'kategori'])
            ->where('status', 'menunggu')
            ->latest()
            ->get();

        return view('admin.pengajuan', compact('pengajuanPrestasi', 'pengajuanKarya'));
    }

    public function verifikasi(Request $request, string $jenis, int $id)
    {
        $request->validate([
            'status'  => 'required|in:disetujui,ditolak',
            'catatan' => 'nullable|string',
        ]);

        $item = $jenis === 'prestasi'
            ? Prestasi::findOrFail($id)
            : Karya::findOrFail($id);

        // Update status pada tabel prestasi / karya
        $item->update(['status' => $request->status]);

        // Catat riwayat ke tabel verifikasi (morphMany)
        $item->verifikasi()->create([
            'diverifikasi_oleh' => Auth::id(),
            'status'            => $request->status,
            'catatan'           => $request->catatan,
        ]);

        return back()->with('success', 'Pengajuan ' . $jenis . ' berhasil ' . $request->status . '.');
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
