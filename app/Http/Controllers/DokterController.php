<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DokterController extends Controller
{
    // Menampilkan data dokter
    public function index()
    {
        $dokter = User::where('role', 'dokter')->get();

        return view('dokter.index', compact('dokter'));
    }

    // Menampilkan form tambah dokter
    public function create()
    {
        return view('dokter.create');
    }

    // Menyimpan data dokter
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'dokter',
        ]);

        return redirect()->route('dokter.index')
            ->with('success', 'Data dokter berhasil ditambahkan.');
    }

    // Menampilkan form edit dokter
    public function edit($id)
    {
        $dokter = User::where('role', 'dokter')->findOrFail($id);

        return view('dokter.edit', compact('dokter'));
    }

    // Memperbarui data dokter
    public function update(Request $request, $id)
    {
        $dokter = User::where('role', 'dokter')->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $dokter->id,
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $request->validate([
                'password' => 'min:8',
            ]);

            $data['password'] = Hash::make($request->password);
        }

        $dokter->update($data);

        return redirect()->route('dokter.index')
            ->with('success', 'Data dokter berhasil diperbarui.');
    }

    // Menghapus data dokter
    public function destroy($id)
    {
        $dokter = User::where('role', 'dokter')->findOrFail($id);

        $dokter->delete();

        return redirect()->route('dokter.index')
            ->with('success', 'Data dokter berhasil dihapus.');
    }
}