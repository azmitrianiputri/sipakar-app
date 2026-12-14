<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Karya;
use App\Models\KategoriKarya;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MahasiswaKaryaController extends Controller
{

    public function index(Request $request)
    {
        $userId = Auth::id();

        $query = Karya::with(['kategori', 'verifikasi.verifikator'])
            ->where('user_id', $userId);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul_karya', 'like', "%{$search}%")
                  ->orWhere('sumber_karya', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $karyas    = $query->latest()->paginate(10)->withQueryString();
        $kategoris = KategoriKarya::orderBy('nama')->get();

        // Statistik ringkas pribadi
        $totalKarya     = Karya::where('user_id', $userId)->count();
        $karyaDisetujui = Karya::where('user_id', $userId)->where('status', 'disetujui')->count();
        $karyaMenunggu  = Karya::where('user_id', $userId)->where('status', 'menunggu')->count();
        $karyaDitolak   = Karya::where('user_id', $userId)->where('status', 'ditolak')->count();

        return view('mahasiswa.karya', compact(
            'karyas',
            'kategoris',
            'totalKarya',
            'karyaDisetujui',
            'karyaMenunggu',
            'karyaDitolak'
        ));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori_karya_id' => 'required|exists:kategori_karya,id',
            'judul_karya'       => 'required|string|max:255',
            'sumber_karya'      => 'nullable|string|max:255',
            'tahun_pembuatan'   => 'required|integer|min:2000|max:' . (date('Y') + 1),
            'tautan_proyek'     => 'nullable|url|max:255',
            'deskripsi'         => 'nullable|string',
            'file_karya'        => 'nullable|file|mimes:pdf,jpg,jpeg,png,zip|max:10240',
        ]);

        if (!$request->filled('tautan_proyek') && !$request->hasFile('file_karya')) {
            return back()->withInput()->with('error', 'Harap isi minimal Tautan Proyek atau unggah Berkas Karya.');
        }

        $filePath = $request->hasFile('file_karya')
            ? $request->file('file_karya')->store('karya', 'public')
            : null;

        Karya::create([
            'user_id'           => Auth::id(),
            'kategori_karya_id' => $validated['kategori_karya_id'],
            'judul_karya'       => $validated['judul_karya'],
            'sumber_karya'      => $validated['sumber_karya'] ?? null,
            'tahun_pembuatan'   => $validated['tahun_pembuatan'],
            'tautan_proyek'     => $validated['tautan_proyek'] ?? null,
            'deskripsi'         => $validated['deskripsi'] ?? null,
            'file_karya'        => $filePath,
            'status'            => 'menunggu',
        ]);

        return redirect()->route('mahasiswa.karya.index')
            ->with('success', 'Pengajuan karya berhasil dikirim dan sedang menunggu verifikasi.');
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
        abort_if($karya->user_id !== Auth::id(), 403);

        $validated = $request->validate([
            'kategori_karya_id' => 'required|exists:kategori_karya,id',
            'judul_karya'       => 'required|string|max:255',
            'sumber_karya'      => 'nullable|string|max:255',
            'tahun_pembuatan'   => 'required|integer|min:2000|max:' . (date('Y') + 1),
            'tautan_proyek'     => 'nullable|url|max:255',
            'deskripsi'         => 'nullable|string',
            'file_karya'        => 'nullable|file|mimes:pdf,jpg,jpeg,png,zip|max:10240',
        ]);

        if ($request->hasFile('file_karya')) {
            if ($karya->file_karya && Storage::disk('public')->exists($karya->file_karya)) {
                Storage::disk('public')->delete($karya->file_karya);
            }
            $karya->file_karya = $request->file('file_karya')->store('karya', 'public');
        }

        $karya->update([
            'kategori_karya_id' => $validated['kategori_karya_id'],
            'judul_karya'       => $validated['judul_karya'],
            'sumber_karya'      => $validated['sumber_karya'] ?? null,
            'tahun_pembuatan'   => $validated['tahun_pembuatan'],
            'tautan_proyek'     => $validated['tautan_proyek'] ?? null,
            'deskripsi'         => $validated['deskripsi'] ?? null,
            'file_karya'        => $karya->file_karya,
            'status'            => 'menunggu', // Reset ke menunggu agar diperiksa ulang verifikator
        ]);

        return redirect()->route('mahasiswa.karya.index')
            ->with('success', 'Data karya berhasil diperbarui dan diajukan untuk verifikasi ulang.');
    }

    public function destroy(Karya $karya)
    {
        abort_if($karya->user_id !== Auth::id(), 403);

        if ($karya->file_karya && Storage::disk('public')->exists($karya->file_karya)) {
            Storage::disk('public')->delete($karya->file_karya);
        }

        $karya->delete();

        return redirect()->route('mahasiswa.karya.index')
            ->with('success', 'Data karya berhasil dihapus.');
    }
}
