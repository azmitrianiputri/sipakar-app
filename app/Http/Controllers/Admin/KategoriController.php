<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriKarya;
use App\Models\KategoriPrestasi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->input('tab', 'prestasi');

        $kategoriPrestasi = KategoriPrestasi::withCount('prestasi')->latest()->get();
        $kategoriKarya    = KategoriKarya::withCount('karya')->latest()->get();

        return view('admin.kategori.index', compact(
            'tab',
            'kategoriPrestasi',
            'kategoriKarya'
        ));
    }

    public function store(Request $request)
    {
        $jenis = $request->input('jenis'); // 'prestasi' atau 'karya'
        $table = $jenis === 'karya' ? 'kategori_karya' : 'kategori_prestasi';

        $validated = $request->validate([
            'jenis'     => 'required|in:prestasi,karya',
            'nama'      => ['required', 'string', 'max:255', Rule::unique($table, 'nama')],
            'deskripsi' => 'nullable|string|max:1000',
        ], [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.unique'   => 'Nama kategori sudah terdaftar.',
        ]);

        if ($jenis === 'karya') {
            KategoriKarya::create([
                'nama'      => $validated['nama'],
                'deskripsi' => $validated['deskripsi'] ?? null,
            ]);
        } else {
            KategoriPrestasi::create([
                'nama'      => $validated['nama'],
                'deskripsi' => $validated['deskripsi'] ?? null,
            ]);
        }

        $label = $jenis === 'karya' ? 'Kategori Karya' : 'Kategori Prestasi';

        return redirect()->route('admin.kategori.index', ['tab' => $jenis])
            ->with('success', "{$label} berhasil ditambahkan.");
    }

    public function update(Request $request, string $jenis, int $id)
    {
        abort_unless(in_array($jenis, ['prestasi', 'karya']), 404);

        $table = $jenis === 'karya' ? 'kategori_karya' : 'kategori_prestasi';

        $validated = $request->validate([
            'nama'      => ['required', 'string', 'max:255', Rule::unique($table, 'nama')->ignore($id)],
            'deskripsi' => 'nullable|string|max:1000',
        ], [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.unique'   => 'Nama kategori sudah digunakan.',
        ]);

        $kategori = $jenis === 'karya'
            ? KategoriKarya::findOrFail($id)
            : KategoriPrestasi::findOrFail($id);

        $kategori->update([
            'nama'      => $validated['nama'],
            'deskripsi' => $validated['deskripsi'] ?? null,
        ]);

        $label = $jenis === 'karya' ? 'Kategori Karya' : 'Kategori Prestasi';

        return redirect()->route('admin.kategori.index', ['tab' => $jenis])
            ->with('success', "{$label} berhasil diperbarui.");
    }

    public function destroy(string $jenis, int $id)
    {
        abort_unless(in_array($jenis, ['prestasi', 'karya']), 404);

        if ($jenis === 'karya') {
            $kategori = KategoriKarya::withCount('karya')->findOrFail($id);
            if ($kategori->karya_count > 0) {
                return redirect()->route('admin.kategori.index', ['tab' => 'karya'])
                    ->with('error', "Kategori tidak dapat dihapus karena masih digunakan oleh {$kategori->karya_count} data karya.");
            }
            $kategori->delete();
        } else {
            $kategori = KategoriPrestasi::withCount('prestasi')->findOrFail($id);
            if ($kategori->prestasi_count > 0) {
                return redirect()->route('admin.kategori.index', ['tab' => 'prestasi'])
                    ->with('error', "Kategori tidak dapat dihapus karena masih digunakan oleh {$kategori->prestasi_count} data prestasi.");
            }
            $kategori->delete();
        }

        $label = $jenis === 'karya' ? 'Kategori Karya' : 'Kategori Prestasi';

        return redirect()->route('admin.kategori.index', ['tab' => $jenis])
            ->with('success', "{$label} berhasil dihapus.");
    }
}