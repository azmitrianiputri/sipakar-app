<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\KategoriPrestasi;
use App\Models\Prestasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PrestasiController extends Controller
{

    public function index(Request $request)
    {
        $userId = Auth::id();

        $query = Prestasi::with(['kategori', 'verifikasi.verifikator'])
            ->where('user_id', $userId);

        if ($request->filled('search')) {
            $search =$request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_prestasi', 'like', "\%{$search}%")
                  ->orWhere('penyelenggara', 'like', "%{$search}%")
                  ->orWhere('peringkat', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status',$request->status);
        }

        $prestasis = $query->latest()->paginate(10)->withQueryString();$kategoris = KategoriPrestasi::orderBy('nama')->get();

        // Statistik ringkas pribadi
        $totalPrestasi     = Prestasi::where('user_id',$userId)->count();
        $prestasiDisetujui = Prestasi::where('user_id',$userId)->where('status', 'disetujui')->count();
        $prestasiMenunggu  = Prestasi::where('user_id',$userId)->where('status', 'menunggu')->count();
        $totalPoin         = Prestasi::where('user_id',$userId)->where('status', 'disetujui')->sum('poin');

        return view('mahasiswa.prestasi', compact(
            'prestasis',
            'kategoris',
            'totalPrestasi',
            'prestasiDisetujui',
            'prestasiMenunggu',
            'totalPoin'
        ));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
       $validated =$request->validate([
            'kategori_prestasi_id' => 'required|exists:kategori_prestasi,id',
            'nama_prestasi'        => 'required|string|max:255',
            'penyelenggara'        => 'required|string|max:255',
            'tingkat'              => 'required|in:Internasional,Nasional,Regional / Provinsi,Universitas / Lokal',
            'peringkat'            => 'required|string|max:100',
            'tahun'                => 'required|integer|min:2000|max:' . (date('Y') + 1),
            'deskripsi'            => 'nullable|string',
            'file_bukti'           => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $filePath =$request->file('file_bukti')->store('prestasi', 'public');

        Prestasi::create([
            'user_id'              => Auth::id(),
            'kategori_prestasi_id' => $validated['kategori_prestasi_id'],
            'nama_prestasi'        => $validated['nama_prestasi'],
            'penyelenggara'        => $validated['penyelenggara'],
            'tingkat'              => $validated['tingkat'],
            'peringkat'            => $validated['peringkat'],
            'tahun'                => $validated['tahun'],
            'deskripsi'            => $validated['deskripsi'] ?? null,
            'file_bukti'           => $filePath,
            'poin'                 => 0,
            'status'               => 'menunggu',
        ]);

        return redirect()->route('mahasiswa.prestasi.index')
            ->with('success', 'Pengajuan prestasi berhasil dikirim dan sedang menunggu verifikasi.');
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
        abort_if($prestasi->user_id !== Auth::id(), 403);

        $validated =$request->validate([
            'kategori_prestasi_id' => 'required|exists:kategori_prestasi,id',
            'nama_prestasi'        => 'required|string|max:255',
            'penyelenggara'        => 'required|string|max:255',
            'tingkat'              => 'required|in:Internasional,Nasional,Regional / Provinsi,Universitas / Lokal',
            'peringkat'            => 'required|string|max:100',
            'tahun'                => 'required|integer|min:2000|max:' . (date('Y') + 1),
            'deskripsi'            => 'nullable|string',
            'file_bukti'           => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        if ($request->hasFile('file_bukti')) {
            if ($prestasi->file_bukti && Storage::disk('public')->exists($prestasi->file_bukti)) {
                Storage::disk('public')->delete($prestasi->file_bukti);
            }
            $prestasi->file_bukti =$request->file('file_bukti')->store('prestasi', 'public');
        }

        $prestasi->update([
            'kategori_prestasi_id' => $validated['kategori_prestasi_id'],
            'nama_prestasi'        => $validated['nama_prestasi'],
            'penyelenggara'        => $validated['penyelenggara'],
            'tingkat'              => $validated['tingkat'],
            'peringkat'            => $validated['peringkat'],
            'tahun'                => $validated['tahun'],
            'deskripsi'            => $validated['deskripsi'] ?? null,
            'file_bukti'           => $prestasi->file_bukti,
            'poin'                 => 0,
            'status'               => 'menunggu', // Reset ke menunggu agar diperiksa ulang verifikator
        ]);

        return redirect()->route('mahasiswa.prestasi.index')
            ->with('success', 'Data prestasi berhasil diperbarui dan diajukan untuk verifikasi ulang.');
    }

    public function destroy(Prestasi $prestasi)
    {
       abort_if($prestasi->user_id !== Auth::id(), 403);

        if ($prestasi->file_bukti && Storage::disk('public')->exists($prestasi->file_bukti)) {
            Storage::disk('public')->delete($prestasi->file_bukti);
        }

        $prestasi->delete();

        return redirect()->route('mahasiswa.prestasi.index')
            ->with('success', 'Data prestasi berhasil dihapus.');
    }
}
