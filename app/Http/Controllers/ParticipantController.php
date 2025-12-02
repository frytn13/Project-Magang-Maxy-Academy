<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ParticipantController extends Controller
{
    // daftar peserta
    public function index()
    {
        $peserta = User::where('role', 'peserta')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('peserta.index', compact('peserta'));
    }

    // form tambah peserta
    public function create()
    {
        return view('peserta.create');
    }

    // simpan peserta baru
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'nullable|string|min:6',
        ]);

        $password = $request->password ?: 'password123';

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'role'     => 'peserta',
            'password' => Hash::make($password),
        ]);

        return redirect()->route('peserta.index')
            ->with('success', 'Peserta berhasil ditambahkan.');
    }

    // form edit peserta
    public function edit($id)
    {
        $peserta = User::where('role', 'peserta')->findOrFail($id);

        return view('peserta.edit', compact('peserta'));
    }

    // update peserta
    public function update(Request $request, $id)
    {
        $peserta = User::where('role', 'peserta')->findOrFail($id);

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $peserta->id,
        ]);

        $peserta->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        // kalau password diisi, ganti
        if ($request->filled('password')) {
            $peserta->update([
                'password' => Hash::make($request->password),
            ]);
        }

        return redirect()->route('peserta.index')
            ->with('success', 'Data peserta berhasil diupdate.');
    }

    // hapus peserta
    public function destroy($id)
    {
        $peserta = User::where('role', 'peserta')->findOrFail($id);
        $peserta->delete();

        return redirect()->route('peserta.index')
            ->with('success', 'Peserta berhasil dihapus.');
    }
}
