<?php

namespace App\Http\Controllers\Verifikator;

use App\Http\Controllers\Controller;
use App\Models\Karya;
use App\Models\Prestasi;
use App\Models\Verifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerifikasiController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->input('tab', 'prestasi');

        $prestasis = Prestasi::with(['user', 'kategori'])
            ->latest()
            ->paginate(10, ['*'], 'prestasi_page')
            ->withQueryString();

        $karyas = Karya::with(['user', 'kategori'])
            ->latest()
            ->paginate(10, ['*'], 'karya_page')
            ->withQueryString();

        return view('verifikator.verifikasi', compact(
            'tab',
            'prestasis',
            'karyas'
        ));
    }

    public function proses(Request $request, string $jenis, int $id)
    {
        abort_unless(in_array($jenis, ['prestasi', 'karya']), 404);

        $validated = $request->validate([
            'status'  => 'required|in:disetujui,ditolak',
            'catatan' => 'nullable|string|max:1000',
        ], [
            'status.required' => 'Status verifikasi wajib dipilih.',
            'status.in'       => 'Status verifikasi tidak valid.',
        ]);

        $model = $jenis === 'prestasi'
            ? Prestasi::findOrFail($id)
            : Karya::findOrFail($id);

        $model->update([
            'status' => $validated['status'],
        ]);

        Verifikasi::create([
            'diverifikasi_oleh' => Auth::id(),
            'diverifikasi_type' => $model::class,
            'diverifikasi_id'   => $model->id,
            'status'            => $validated['status'],
            'catatan'           => $validated['catatan'] ?? null,
        ]);

        $label = $jenis === 'prestasi' ? 'Prestasi' : 'Karya';
        $statusLabel = $validated['status'] === 'disetujui' ? 'disetujui' : 'ditolak';

        return redirect()->route('verifikator.verifikasi.index', ['tab' => $jenis])
            ->with('success', "Data {$label} berhasil {$statusLabel}.");
    }

    public function riwayat(Request $request)
    {
        $riwayats = Verifikasi::with(['diverifikasi.user', 'verifikator'])
            ->latest()
            ->paginate(10);

        return view('verifikator.riwayat', compact('riwayats'));
    }
}