<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'admin');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('no_telepon', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('aktif', $request->status === 'aktif' ? 1 : 0);
        }

        $admins = $query->latest()->paginate(10)->withQueryString();

        $totalAdmin = User::where('role', 'admin')->count();
        $adminAktif = User::where('role', 'admin')->where('aktif', 1)->count();

        return view('admin.admin', compact(
            'admins',
            'totalAdmin',
            'adminAktif'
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
            'role'       => 'admin',
            'aktif'      => $request->has('aktif') ? 1 : 0,
        ]);

        return redirect()->route('admin.admin.index')
            ->with('success', 'Data administrator berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, User $admin)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'username'   => 'required|string|max:50|unique:users,username,' . $admin->id,
            'email'      => 'required|email|max:255|unique:users,email,' . $admin->id,
            'no_telepon' => 'nullable|string|max:20',
            'password'   => 'nullable|string|min:6',
        ]);

        $data = [
            'name'       => $request->name,
            'username'   => $request->username,
            'email'      => $request->email,
            'no_telepon' => $request->no_telepon,
            'aktif'      => $admin->id === Auth::id() ? 1 : ($request->has('aktif') ? 1 : 0),
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $admin->update($data);

        return redirect()->route('admin.admin.index')
            ->with('success', 'Data administrator berhasil diperbarui.');
    }

    public function destroy(User $admin)
    {
        if ($admin->id === Auth::id()) {
            return redirect()->route('admin.admin.index')
                ->with('error', 'Akun yang sedang Anda gunakan tidak dapat dihapus.');
        }

        $admin->delete();

        return redirect()->route('admin.admin.index')
            ->with('success', 'Data administrator berhasil dihapus.');
    }
}
