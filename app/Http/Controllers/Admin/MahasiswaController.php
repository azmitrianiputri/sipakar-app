<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'mahasiswa')->withCount(['prestasi', 'karya']);

        // Pencarian Nama, NIM, Username, atau Email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nim', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter Angkatan
        if ($request->filled('angkatan')) {
            $query->where('angkatan', $request->angkatan);
        }

        // Filter Status Aktif
        if ($request->filled('status')) {
            $query->where('aktif', $request->status === 'aktif' ? 1 : 0);
        }

        $mahasiswas = $query->orderBy('nim', 'asc')->paginate(10)->withQueryString();

        // Data ringkasan statistik untuk kartu atas
        $totalMahasiswa = User::where('role', 'mahasiswa')->count();
        $mahasiswaAktif = User::where('role', 'mahasiswa')->where('aktif', 1)->count();
        $listAngkatan = User::where('role', 'mahasiswa')
            ->whereNotNull('angkatan')
            ->distinct()
            ->orderBy('angkatan', 'desc')
            ->pluck('angkatan');

        return view('admin.mahasiswa', compact(
            'mahasiswas',
            'totalMahasiswa',
            'mahasiswaAktif',
            'listAngkatan'
        ));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim'        => 'required|string|max:10|unique:users,nim',
            'name'       => 'required|string|max:255',
            'username'   => 'required|string|max:50|unique:users,username',
            'email'      => 'required|email|max:255|unique:users,email',
            'angkatan'   => 'required|string|max:5',
            'no_telepon' => 'nullable|string|max:20',
            'password'   => 'required|string|min:6',
        ], [
            'nim.unique'      => 'NIM sudah terdaftar.',
            'username.unique' => 'Username sudah digunakan.',
            'email.unique'    => 'Email sudah terdaftar.',
        ]);

        User::create([
            'nim'        => $request->nim,
            'name'       => $request->name,
            'username'   => $request->username,
            'email'      => $request->email,
            'angkatan'   => $request->angkatan,
            'no_telepon' => $request->no_telepon,
            'password'   => Hash::make($request->password),
            'role'       => 'mahasiswa',
            'aktif'      => $request->has('aktif') ? 1 : 0,
        ]);

        return redirect()->route('admin.mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, User $mahasiswa)
    {
        $request->validate([
            'nim'        => 'required|string|max:10|unique:users,nim,' . $mahasiswa->id,
            'name'       => 'required|string|max:255',
            'username'   => 'required|string|max:50|unique:users,username,' . $mahasiswa->id,
            'email'      => 'required|email|max:255|unique:users,email,' . $mahasiswa->id,
            'angkatan'   => 'required|string|max:5',
            'no_telepon' => 'nullable|string|max:20',
            'password'   => 'nullable|string|min:6',
        ]);

        $data = [
            'nim'        => $request->nim,
            'name'       => $request->name,
            'username'   => $request->username,
            'email'      => $request->email,
            'angkatan'   => $request->angkatan,
            'no_telepon' => $request->no_telepon,
            'aktif'      => $request->has('aktif') ? 1 : 0,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $mahasiswa->update($data);

        return redirect()->route('admin.mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function destroy(User $mahasiswa)
    {
        $mahasiswa->delete();

        return redirect()->route('admin.mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}