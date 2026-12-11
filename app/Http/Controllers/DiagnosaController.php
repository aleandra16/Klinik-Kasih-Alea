<?php

namespace App\Http\Controllers;

use App\Models\Diagnosa;
use App\Models\Kunjungan;
use Illuminate\Http\Request;

class DiagnosaController extends Controller
{
    public function index()
    {
        $diagnosa = Diagnosa::with(['kunjungan.pasien', 'kunjungan.dokter'])->latest()->get();
        return view('diagnosa.index', compact('diagnosa'));
    }

    public function create()
    {
        $kunjungan = Kunjungan::with('pasien')->latest()->get();
        return view('diagnosa.create', compact('kunjungan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kunjungan_id' => 'required|exists:kunjungan,id',
            'nama_diagnosa' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        Diagnosa::create($request->all());

        return redirect()->route('diagnosa.index')->with('success', 'Data diagnosa berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $diagnosa = Diagnosa::findOrFail($id);
        $kunjungan = Kunjungan::with('pasien')->latest()->get();
        return view('diagnosa.edit', compact('diagnosa', 'kunjungan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kunjungan_id' => 'required|exists:kunjungan,id',
            'nama_diagnosa' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        $diagnosa = Diagnosa::findOrFail($id);
        $diagnosa->update($request->all());

        return redirect()->route('diagnosa.index')->with('success', 'Data diagnosa berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Diagnosa::findOrFail($id)->delete();
        return redirect()->route('diagnosa.index')->with('success', 'Data diagnosa berhasil dihapus.');
    }
}