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
        $request->validate([
            'user_id'           => 'required|exists:users,id',
            'kategori_karya_id' => 'required|exists:kategori_karya,id',
            'judul_karya'       => 'required|string|max:255',
            'sumber_karya'      => 'nullable|string|max:150',
            'tahun_pembuatan'   => 'nullable|digits:4',
            'tautan_proyek'     => 'nullable|url|max:255',
            'file_karya'        => 'nullable|file|mimes:pdf,zip,rar,doc,docx,ppt,pptx,jpg,jpeg,png|max:10240',
            'thumbnail'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'deskripsi'         => 'nullable|string',
            'status'            => 'required|in:menunggu,disetujui,ditolak',
        ]);

        $filePath = $request->hasFile('file_karya')
            ? $request->file('file_karya')->store('karya/files', 'public')
            : null;

        $thumbPath = $request->hasFile('thumbnail')
            ? $request->file('thumbnail')->store('karya/thumbnails', 'public')
            : null;

        Karya::create([
            'user_id'           => $request->user_id,
            'kategori_karya_id' => $request->kategori_karya_id,
            'judul_karya'       => $request->judul_karya,
            'sumber_karya'      => $request->sumber_karya,
            'tahun_pembuatan'   => $request->tahun_pembuatan ?? date('Y'),
            'tautan_proyek'     => $request->tautan_proyek,
            'file_karya'        => $filePath,
            'thumbnail'         => $thumbPath,
            'deskripsi'         => $request->deskripsi,
            'status'            => $request->status,
        ]);

        return redirect()->route('admin.karya.index')
            ->with('success', 'Data karya berhasil ditambahkan.');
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
        $request->validate([
            'user_id'           => 'required|exists:users,id',
            'kategori_karya_id' => 'required|exists:kategori_karya,id',
            'judul_karya'       => 'required|string|max:255',
            'sumber_karya'      => 'nullable|string|max:150',
            'tahun_pembuatan'   => 'nullable|digits:4',
            'tautan_proyek'     => 'nullable|url|max:255',
            'file_karya'        => 'nullable|file|mimes:pdf,zip,rar,doc,docx,ppt,pptx,jpg,jpeg,png|max:10240',
            'thumbnail'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'deskripsi'         => 'nullable|string',
            'status'            => 'required|in:menunggu,disetujui,ditolak',
        ]);

        $data = [
            'user_id'           => $request->user_id,
            'kategori_karya_id' => $request->kategori_karya_id,
            'judul_karya'       => $request->judul_karya,
            'sumber_karya'      => $request->sumber_karya,
            'tahun_pembuatan'   => $request->tahun_pembuatan ?? $karya->tahun_pembuatan,
            'tautan_proyek'     => $request->tautan_proyek,
            'deskripsi'         => $request->deskripsi,
            'status'            => $request->status,
        ];

        if ($request->hasFile('file_karya')) {
            if ($karya->file_karya && Storage::disk('public')->exists($karya->file_karya)) {
                Storage::disk('public')->delete($karya->file_karya);
            }
            $data['file_karya'] = $request->file('file_karya')->store('karya/files', 'public');
        }

        if ($request->hasFile('thumbnail')) {
            if ($karya->thumbnail && Storage::disk('public')->exists($karya->thumbnail)) {
                Storage::disk('public')->delete($karya->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('karya/thumbnails', 'public');
        }

        $karya->update($data);

        return redirect()->route('admin.karya.index')
            ->with('success', 'Data karya berhasil diperbarui.');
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
