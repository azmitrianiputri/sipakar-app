<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class VerifikatorController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'verifikator')->withCount('riwayatVerifikasi');

        // Pencarian Nama, Username, Email, atau No. Telepon
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('no_telepon', 'like', "%{$search}%");
            });
        }

        // Filter Status Aktif
        if ($request->filled('status')) {
            $query->where('aktif', $request->status === 'aktif' ? 1 : 0);
        }

        $verifikators = $query->latest()->paginate(10)->withQueryString();

        $totalVerifikator = User::where('role', 'verifikator')->count();
        $verifikatorAktif = User::where('role', 'verifikator')->where('aktif', 1)->count();

        return view('admin.verifikator', compact(
            'verifikators',
            'totalVerifikator',
            'verifikatorAktif'
        ));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'username'   => 'required|string|max:50|unique:users,username',
            'email'      => 'required|email|max:255|unique:users,email',
            'no_telepon' => 'nullable|string|max:20',
            'password'   => 'required|string|min:6',
        ], [
            'username.unique' => 'Username sudah digunakan.',
            'email.unique'    => 'Email sudah terdaftar.',
        ]);

        User::create([
            'name'       => $request->name,
            'username'   => $request->username,
            'email'      => $request->email,
            'no_telepon' => $request->no_telepon,
            'password'   => Hash::make($request->password),
            'role'       => 'verifikator',
            'aktif'      => $request->has('aktif') ? 1 : 0,
        ]);

        return redirect()->route('admin.verifikator.index')
            ->with('success', 'Data verifikator berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, User $verifikator)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'username'   => 'required|string|max:50|unique:users,username,' . $verifikator->id,
            'email'      => 'required|email|max:255|unique:users,email,' . $verifikator->id,
            'no_telepon' => 'nullable|string|max:20',
            'password'   => 'nullable|string|min:6',
        ]);

        $data = [
            'name'       => $request->name,
            'username'   => $request->username,
            'email'      => $request->email,
            'no_telepon' => $request->no_telepon,
            'aktif'      => $request->has('aktif') ? 1 : 0,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $verifikator->update($data);

        return redirect()->route('admin.verifikator.index')
            ->with('success', 'Data verifikator berhasil diperbarui.');
    }

    public function destroy(User $verifikator)
    {
        $verifikator->delete();

        return redirect()->route('admin.verifikator.index')
            ->with('success', 'Data verifikator berhasil dihapus.');
    }
}
