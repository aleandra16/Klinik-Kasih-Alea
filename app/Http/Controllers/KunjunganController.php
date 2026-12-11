<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kunjungan;
use App\Models\Pasien;
use App\Models\User;

class KunjunganController extends Controller
{
    // Menampilkan daftar kunjungan
    public function index()
    {
        $kunjungan = Kunjungan::with(['pasien', 'dokter'])
            ->latest()
            ->get();

        return view('kunjungan.index', compact('kunjungan'));
    }

    // Menampilkan form tambah kunjungan
    public function create()
    {
        $pasien = Pasien::all();
        $dokter = User::where('role', 'dokter')->get();

        return view('kunjungan.create', compact('pasien', 'dokter'));
    }

    // Menyimpan data kunjungan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'pasien_id' => 'required|exists:pasien,id',
            'user_id' => 'required|exists:users,id',
            'tanggal_kunjungan' => 'required|date',
            'keluhan' => 'required|string',
            'tekanan_darah' => 'nullable|string|max:20',
            'berat_badan' => 'nullable|numeric|min:0|max:999.99',
            'catatan' => 'nullable|string',
        ]);

        Kunjungan::create($validated);

        return redirect()->route('kunjungan.index')
            ->with('success', 'Data kunjungan berhasil ditambahkan!');
    }

    // Menampilkan form edit kunjungan
    public function edit($id)
    {
        $kunjungan = Kunjungan::findOrFail($id);
        $pasien = Pasien::all();
        $dokter = User::where('role', 'dokter')->get();

        return view('kunjungan.edit', compact(
            'kunjungan',
            'pasien',
            'dokter'
        ));
    }

    // Memperbarui data kunjungan
    public function update(Request $request, $id)
    {
        $kunjungan = Kunjungan::findOrFail($id);

        $validated = $request->validate([
            'pasien_id' => 'required|exists:pasien,id',
            'user_id' => 'required|exists:users,id',
            'tanggal_kunjungan' => 'required|date',
            'keluhan' => 'required|string',
            'tekanan_darah' => 'nullable|string|max:20',
            'berat_badan' => 'nullable|numeric|min:0|max:999.99',
            'catatan' => 'nullable|string',
        ]);

        $kunjungan->update($validated);

        return redirect()->route('kunjungan.index')
            ->with('success', 'Data kunjungan berhasil diperbarui!');
    }

    // Menghapus data kunjungan
    public function destroy($id)
    {
        $kunjungan = Kunjungan::findOrFail($id);

        $kunjungan->delete();

        return redirect()->route('kunjungan.index')
            ->with('success', 'Data kunjungan berhasil dihapus!');
    }
}