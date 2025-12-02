<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    /**
     * Tampilkan daftar user internal (admin/panitia).
     */
    public function index()
    {
        // Kalau mau user-management hanya untuk selain peserta:
        $users = User::where('role', '!=', 'peserta')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('user-management.index', compact('users'));
    }

    /**
     * Form tambah user.
     */
    public function create()
    {
        // Role-role internal yang bisa login ke sistem
        $roles = ['admin', 'panitia_absensi', 'panitia_makanan'];

        return view('user-management.create', compact('roles'));
    }

    /**
     * Simpan user baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'                  => 'required|string|max:255',
            'email'                 => 'required|email|unique:users,email',
            'role'                  => 'required|string|max:50',
            'password'              => 'required|string|min:6|confirmed',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'role'     => $request->role,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('user-management.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    /**
     * Form edit user.
     */
    public function edit(User $user)
    {
        $roles = ['admin', 'panitia_absensi', 'panitia_makanan'];

        return view('user-management.edit', compact('user', 'roles'));
    }

    /**
     * Update user.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'                  => 'required|string|max:255',
            'email'                 => 'required|email|unique:users,email,' . $user->id,
            'role'                  => 'required|string|max:50',
            'password'              => 'nullable|string|min:6|confirmed',
        ]);

        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
            'role'  => $request->role,
        ]);

        if ($request->filled('password')) {
            $user->update([
                'password' => Hash::make($request->password),
            ]);
        }

        return redirect()->route('user-management.index')
            ->with('success', 'User berhasil diupdate.');
    }

    /**
     * Hapus user.
     */
    public function destroy(User $user)
    {
        // Jangan izinkan hapus akun sendiri
        if (auth()->id() === $user->id) {
            return redirect()->route('user-management.index')
                ->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        $user->delete();

        return redirect()->route('user-management.index')
            ->with('success', 'User berhasil dihapus.');
    }
}
