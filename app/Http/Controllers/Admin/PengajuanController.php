<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Karya;
use App\Models\Prestasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengajuanController extends Controller
{

    public function index()
    {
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
