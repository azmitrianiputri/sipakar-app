<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Karya;
use App\Models\Prestasi;
use App\Models\Verifikasi;
use Illuminate\Http\Request;

class VerifikasiController extends Controller
{

    public function index(Request $request)
    {
        $prestasiTerverifikasi = Prestasi::with(['mahasiswa', 'kategori', 'verifikasi.verifikator'])
            ->whereIn('status', ['disetujui', 'ditolak'])
            ->latest('updated_at')
            ->get();

        $karyaTerverifikasi = Karya::with(['mahasiswa', 'kategori', 'verifikasi.verifikator'])
            ->whereIn('status', ['disetujui', 'ditolak'])
            ->latest('updated_at')
            ->get();

        return view('admin.verifikasi', compact('prestasiTerverifikasi', 'karyaTerverifikasi'));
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
