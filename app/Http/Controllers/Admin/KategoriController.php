<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriKarya;
use App\Models\KategoriPrestasi;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    private function getModel(string $jenis)
    {
        return $jenis === 'prestasi' ? KategoriPrestasi::class : KategoriKarya::class;
    }

    public function index()
    {
        $kategoriPrestasi = KategoriPrestasi::withCount('prestasi')->latest()->get();
        $kategoriKarya    = KategoriKarya::withCount('karya')->latest()->get();

        return view('admin.kategori', compact('kategoriPrestasi', 'kategoriKarya'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request, string $jenis)
    {
        $request->validate([
            'nama'      => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
        ]);

        $model = $this->getModel($jenis);
        $model::create($request->only('nama', 'deskripsi'));

        return back()->with('success', 'Kategori ' . $jenis . ' berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $jenis, string $id)
    {
        $request->validate([
            'nama'      => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
        ]);

        $model = $this->getModel($jenis);
        $model::findOrFail($id)->update($request->only('nama', 'deskripsi'));

        return back()->with('success', 'Kategori ' . $jenis . ' berhasil diperbarui.');
    }

    public function destroy(string $jenis, string $id)
    {
        $model = $this->getModel($jenis);
        $item  = $model::findOrFail($id);

        // Cegah hapus jika kategori masih dipakai data prestasi/karya
        $dipakai = $jenis === 'prestasi' ? $item->prestasi()->exists() : $item->karya()->exists();
        if ($dipakai) {
            return back()->with('error', 'Kategori tidak bisa dihapus karena masih digunakan oleh data ' . $jenis . '.');
        }

        $item->delete();

        return back()->with('success', 'Kategori ' . $jenis . ' berhasil dihapus.');
    }
}
