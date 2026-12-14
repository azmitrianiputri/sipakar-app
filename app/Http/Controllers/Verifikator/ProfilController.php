<?php

namespace App\Http\Controllers\Verifikator;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Verifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        $totalVerifikasi = Verifikasi::where('diverifikasi_oleh', $user->id)->count();
        $totalDisetujui  = Verifikasi::where('diverifikasi_oleh', $user->id)->where('status', 'disetujui')->count();
        $totalDitolak    = Verifikasi::where('diverifikasi_oleh', $user->id)->where('status', 'ditolak')->count();

        return view('verifikator.profil', compact(
            'user',
            'totalVerifikasi',
            'totalDisetujui',
            'totalDitolak'
        ));
    }

    public function update(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'username'    => ['nullable', 'string', 'max:50', Rule::unique('users', 'username')->ignore($user->id)],
            'email'       => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'no_telepon'  => 'nullable|string|max:20',
            'foto_profil' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->boolean('hapus_foto')) {
            if ($user->foto_profil && Storage::disk('public')->exists($user->foto_profil)) {
                Storage::disk('public')->delete($user->foto_profil);
            }
            $user->foto_profil = null;
        }

        if ($request->hasFile('foto_profil')) {
            if ($user->foto_profil && Storage::disk('public')->exists($user->foto_profil)) {
                Storage::disk('public')->delete($user->foto_profil);
            }
            $user->foto_profil = $request->file('foto_profil')->store('profil', 'public');
        }

        $user->update([
            'name'        => $validated['name'],
            'username'    => $validated['username'] ?? $user->username,
            'email'       => $validated['email'],
            'no_telepon'  => $validated['no_telepon'] ?? null,
            'foto_profil' => $user->foto_profil,
        ]);

        return redirect()->route('verifikator.profil.index')
            ->with('success', 'Profil verifikator berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $request->validate([
            'current_password' => 'required|string',
            'password'         => 'required|string|min:8|confirmed',
        ], [
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
            'password.min'       => 'Kata sandi baru minimal 8 karakter.',
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Kata sandi saat ini tidak sesuai.');
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('verifikator.profil.index')
            ->with('success', 'Kata sandi berhasil diperbarui.');
    }
}