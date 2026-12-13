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

        // Pencarian nama prestasi, penyelenggara, peringkat, atau nama/NIM mahasiswa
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

        // Filter Kategori
        if ($request->filled('kategori')) {
            $query->where('kategori_prestasi_id', $request->kategori);
        }

        // Filter Tingkat
        if ($request->filled('tingkat')) {
            $query->where('tingkat', $request->tingkat);
        }

        // Filter Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $prestasis = $query->latest()->paginate(10)->withQueryString();

        // Statistik Status
        $totalPrestasi     = Prestasi::count();
        $prestasiDisetujui = Prestasi::where('status', 'disetujui')->count();
        $prestasiMenunggu  = Prestasi::where('status', 'menunggu')->count();
        $prestasiDitolak   = Prestasi::where('status', 'ditolak')->count();

        // Data Master untuk Dropdown Form & Filter
        $mahasiswas = User::where('role', 'mahasiswa')->orderBy('name')->get(['id', 'name', 'nim']);
        $kategoris  = KategoriPrestasi::orderBy('nama')->get(['id', 'nama']);

        return view('admin.prestasi', compact(
            'prestasis',
            'totalPrestasi',
            'prestasiDisetujui',
            'prestasiMenunggu',
            'prestasiDitolak',
            'mahasiswas',
            'kategoris'
        ));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id'              => 'required|exists:users,id',
            'kategori_prestasi_id' => 'required|exists:kategori_prestasi,id',
            'nama_prestasi'        => 'required|string|max:255',
            'penyelenggara'        => 'required|string|max:255',
            'tingkat'              => 'required|string|max:100',
            'peringkat'            => 'required|string|max:100',
            'poin'                 => 'nullable|integer|min:0',
            'tanggal_kegiatan'     => 'nullable|date',
            'tahun'                => 'nullable|digits:4',
            'deskripsi'            => 'nullable|string',
            'file_bukti'           => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'status'               => 'required|in:menunggu,disetujui,ditolak',
        ]);

        $filePath = null;
        if ($request->hasFile('file_bukti')) {
            $filePath = $request->file('file_bukti')->store('prestasi', 'public');
        }

        Prestasi::create([
            'user_id'              => $request->user_id,
            'kategori_prestasi_id' => $request->kategori_prestasi_id,
            'nama_prestasi'        => $request->nama_prestasi,
            'penyelenggara'        => $request->penyelenggara,
            'tingkat'              => $request->tingkat,
            'peringkat'            => $request->peringkat,
            'poin'                 => $request->poin ?? 0,
            'tanggal_kegiatan'     => $request->tanggal_kegiatan,
            'tahun'                => $request->tahun ?? ($request->tanggal_kegiatan ? date('Y', strtotime($request->tanggal_kegiatan)) : date('Y')),
            'deskripsi'            => $request->deskripsi,
            'file_bukti'           => $filePath,
            'status'               => $request->status,
        ]);

        return redirect()->route('admin.prestasi.index')
            ->with('success', 'Data prestasi berhasil ditambahkan.');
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
        $request->validate([
            'user_id'              => 'required|exists:users,id',
            'kategori_prestasi_id' => 'required|exists:kategori_prestasi,id',
            'nama_prestasi'        => 'required|string|max:255',
            'penyelenggara'        => 'required|string|max:255',
            'tingkat'              => 'required|string|max:100',
            'peringkat'            => 'required|string|max:100',
            'poin'                 => 'nullable|integer|min:0',
            'tanggal_kegiatan'     => 'nullable|date',
            'tahun'                => 'nullable|digits:4',
            'deskripsi'            => 'nullable|string',
            'file_bukti'           => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'status'               => 'required|in:menunggu,disetujui,ditolak',
        ]);

        $data = [
            'user_id'              => $request->user_id,
            'kategori_prestasi_id' => $request->kategori_prestasi_id,
            'nama_prestasi'        => $request->nama_prestasi,
            'penyelenggara'        => $request->penyelenggara,
            'tingkat'              => $request->tingkat,
            'peringkat'            => $request->peringkat,
            'poin'                 => $request->poin ?? 0,
            'tanggal_kegiatan'     => $request->tanggal_kegiatan,
            'tahun'                => $request->tahun ?? ($request->tanggal_kegiatan ? date('Y', strtotime($request->tanggal_kegiatan)) : $prestasi->tahun),
            'deskripsi'            => $request->deskripsi,
            'status'               => $request->status,
        ];

        if ($request->hasFile('file_bukti')) {
            if ($prestasi->file_bukti && Storage::disk('public')->exists($prestasi->file_bukti)) {
                Storage::disk('public')->delete($prestasi->file_bukti);
            }
            $data['file_bukti'] = $request->file('file_bukti')->store('prestasi', 'public');
        }

        $prestasi->update($data);

        return redirect()->route('admin.prestasi.index')
            ->with('success', 'Data prestasi berhasil diperbarui.');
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
