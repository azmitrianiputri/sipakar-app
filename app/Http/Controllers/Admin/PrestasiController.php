<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriPrestasi;
use App\Models\Prestasi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PrestasiController extends Controller
{
    public function index(Request $request)
    {
        $query = Prestasi::with(['mahasiswa', 'kategori']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_prestasi', 'like', "%{$search}%")
                  ->orWhere('penyelenggara', 'like', "%{$search}%")
                  ->orWhere('peringkat', 'like', "%{$search}%")
                  ->orWhereHas('mahasiswa', function ($u) use ($search) {
                      $u->where('name', 'like', "%{$search}%")
                        ->orWhere('nim', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori_prestasi_id', $request->kategori);
        }

        if ($request->filled('tingkat')) {
            $query->where('tingkat', $request->tingkat);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $prestasis = $query->latest()->paginate(10)->withQueryString();

        $totalPrestasi     = Prestasi::count();
        $prestasiDisetujui = Prestasi::where('status', 'disetujui')->count();
        $prestasiMenunggu  = Prestasi::where('status', 'menunggu')->count();
        $prestasiDitolak   = Prestasi::where('status', 'ditolak')->count();
        $kategoris         = KategoriPrestasi::orderBy('nama')->get(['id', 'nama']);

        return view('admin.prestasi', compact(
            'prestasis',
            'totalPrestasi',
            'prestasiDisetujui',
            'prestasiMenunggu',
            'prestasiDitolak',
            'kategoris'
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

    public function update(Request $request, Prestasi $prestasi)
    {
        //
    }

    public function destroy(Prestasi $prestasi)
    {
        if ($prestasi->file_bukti && Storage::disk('public')->exists($prestasi->file_bukti)) {
            Storage::disk('public')->delete($prestasi->file_bukti);
        }

        $prestasi->delete();

        return redirect()->route('admin.prestasi.index')
            ->with('success', 'Data prestasi berhasil dihapus.');
    }
}
