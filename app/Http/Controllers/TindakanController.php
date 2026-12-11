<?php

namespace App\Http\Controllers;

use App\Models\Tindakan;
use App\Models\Kunjungan;
use Illuminate\Http\Request;

class TindakanController extends Controller
{
    public function index()
    {
        $tindakan = Tindakan::with(['kunjungan.pasien', 'kunjungan.dokter'])->latest()->get();
        return view('tindakan.index', compact('tindakan'));
    }

    public function create()
    {
        $kunjungan = Kunjungan::with('pasien')->latest()->get();
        return view('tindakan.create', compact('kunjungan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kunjungan_id' => 'required|exists:kunjungan,id',
            'nama_tindakan' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        Tindakan::create($request->all());

        return redirect()->route('tindakan.index')->with('success', 'Data tindakan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $tindakan = Tindakan::findOrFail($id);
        $kunjungan = Kunjungan::with('pasien')->latest()->get();
        return view('tindakan.edit', compact('tindakan', 'kunjungan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kunjungan_id' => 'required|exists:kunjungan,id',
            'nama_tindakan' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        $tindakan = Tindakan::findOrFail($id);
        $tindakan->update($request->all());

        return redirect()->route('tindakan.index')->with('success', 'Data tindakan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Tindakan::findOrFail($id)->delete();
        return redirect()->route('tindakan.index')->with('success', 'Data tindakan berhasil dihapus.');
    }
}