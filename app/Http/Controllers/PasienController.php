<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pasien;

class PasienController extends Controller
{
    // Menampilkan daftar pasien
    public function index()
    {
        $pasien = Pasien::all();

        return view('pasien.index', compact('pasien'));
    }

    // Menampilkan riwayat medis lengkap per pasien
    public function show($id)
    {
        $pasien = Pasien::with([
            'kunjungan' => function ($query) {$query->orderBy('tanggal_kunjungan', 'desc');
            },
            'kunjungan.dokter',
            'kunjungan.diagnosa',
            'kunjungan.tindakan',
            'kunjungan.resep.details',
        ])->findOrFail($id);

        return view('pasien.show', compact('pasien'));
    }

    // Menampilkan form tambah pasien
    public function create()
    {
        return view('pasien.create');
    }

    // Menyimpan data pasien
    public function store(Request $request)
    {
        $validated =$request->validate([
            'no_rm' => 'required|string|max:20|unique:pasien,no_rm',
            'nama' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'no_telepon' => 'required|string|max:15',
        ]);

        Pasien::create($validated);

        return redirect()->route('pasien.index')
            ->with('success', 'Data pasien berhasil ditambahkan!');
    }

    // Menampilkan form edit pasien
    public function edit($id)
    {
        $pasien = Pasien::findOrFail($id);

        return view('pasien.edit', compact('pasien'));
    }

    // Memperbarui data pasien
    public function update(Request $request,$id)
    {
        $pasien = Pasien::findOrFail($id);

        $validated =$request->validate([
            'no_rm' => 'required|string|max:20|unique:pasien,no_rm,' . $id,
            'nama' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'no_telepon' => 'required|string|max:15',
        ]);

        $pasien->update($validated);

        return redirect()->route('pasien.index')
            ->with('success', 'Data pasien berhasil diperbarui!');
    }

    // Menghapus data pasien
    public function destroy($id)
    {
        $pasien = Pasien::findOrFail($id);

        $pasien->delete();

        return redirect()->route('pasien.index')
            ->with('success', 'Data pasien berhasil dihapus!');
    }
}