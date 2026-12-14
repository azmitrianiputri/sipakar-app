<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Karya;
use App\Models\KategoriKarya;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KaryaController extends Controller
{
    public function index(Request $request)
    {
        $query = Karya::with(['mahasiswa', 'kategori']);

        // Pencarian judul karya, sumber karya, deskripsi, atau nama/NIM mahasiswa
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul_karya', 'like', "%{$search}%")
                  ->orWhere('sumber_karya', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%")
                  ->orWhereHas('mahasiswa', function ($u) use ($search) {
                      $u->where('name', 'like', "%{$search}%")
                        ->orWhere('nim', 'like', "%{$search}%");
                  });
            });
        }

        // Filter Kategori Karya
        if ($request->filled('kategori')) {
            $query->where('kategori_karya_id', $request->kategori);
        }

        // Filter Tahun Pembuatan
        if ($request->filled('tahun')) {
            $query->where('tahun_pembuatan', $request->tahun);
        }

        // Filter Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $karyas = $query->latest()->paginate(10)->withQueryString();

        // Statistik Status
        $totalKarya     = Karya::count();
        $karyaDisetujui = Karya::where('status', 'disetujui')->count();
        $karyaMenunggu  = Karya::where('status', 'menunggu')->count();
        $karyaDitolak   = Karya::where('status', 'ditolak')->count();

        // Data Master Dropdown & Filter
        $mahasiswas = User::where('role', 'mahasiswa')->orderBy('name')->get(['id', 'name', 'nim']);
        $kategoris  = KategoriKarya::orderBy('nama')->get(['id', 'nama']);
        $tahuns     = Karya::select('tahun_pembuatan')
            ->whereNotNull('tahun_pembuatan')
            ->distinct()
            ->orderByDesc('tahun_pembuatan')
            ->pluck('tahun_pembuatan');

        return view('admin.karya', compact(
            'karyas',
            'totalKarya',
            'karyaDisetujui',
            'karyaMenunggu',
            'karyaDitolak',
            'mahasiswas',
            'kategoris',
            'tahuns'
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

    public function update(Request $request, Karya $karya)
    {
        //
    }

    public function destroy(Karya $karya)
    {
        if ($karya->file_karya && Storage::disk('public')->exists($karya->file_karya)) {
            Storage::disk('public')->delete($karya->file_karya);
        }

        if ($karya->thumbnail && Storage::disk('public')->exists($karya->thumbnail)) {
            Storage::disk('public')->delete($karya->thumbnail);
        }

        $karya->delete();

        return redirect()->route('admin.karya.index')
            ->with('success', 'Data karya berhasil dihapus.');
    }
}
