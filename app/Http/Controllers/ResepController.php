<?php

namespace App\Http\Controllers;

use App\Models\Resep;
use App\Models\DetailResep;
use App\Models\Kunjungan;
use Illuminate\Http\Request;

class ResepController extends Controller
{
    public function index()
    {
        $resep = Resep::with(['kunjungan.pasien', 'details'])->latest()->get();
        return view('resep.index', compact('resep'));
    }

    public function create()
    {
        $kunjungan = Kunjungan::with('pasien')->latest()->get();
        return view('resep.create', compact('kunjungan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kunjungan_id' => 'required|exists:kunjungan,id',
            'tanggal_resep' => 'required|date',
            'catatan' => 'nullable|string',
            'nama_obat.*' => 'required|string|max:255',
            'dosis.*' => 'required|string|max:255',
            'jumlah.*' => 'required|integer|min:1',
            'aturan_pakai.*' => 'required|string|max:255',
        ]);

        $resep = Resep::create([
            'kunjungan_id' => $request->kunjungan_id,
            'tanggal_resep' => $request->tanggal_resep,
            'catatan' => $request->catatan,
        ]);

        if ($request->has('nama_obat')) {
            foreach ($request->nama_obat as $index => $obat) {
                DetailResep::create([
                    'resep_id' => $resep->id,
                    'nama_obat' => $obat,
                    'dosis' => $request->dosis[$index],
                    'jumlah' => $request->jumlah[$index],
                    'aturan_pakai' => $request->aturan_pakai[$index],
                ]);
            }
        }

        return redirect()->route('resep.index')->with('success', 'Data resep berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $resep = Resep::with('details')->findOrFail($id);
        $kunjungan = Kunjungan::with('pasien')->latest()->get();
        return view('resep.edit', compact('resep', 'kunjungan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kunjungan_id' => 'required|exists:kunjungan,id',
            'tanggal_resep' => 'required|date',
            'catatan' => 'nullable|string',
            'nama_obat.*' => 'required|string|max:255',
            'dosis.*' => 'required|string|max:255',
            'jumlah.*' => 'required|integer|min:1',
            'aturan_pakai.*' => 'required|string|max:255',
        ]);

        $resep = Resep::findOrFail($id);
        $resep->update([
            'kunjungan_id' => $request->kunjungan_id,
            'tanggal_resep' => $request->tanggal_resep,
            'catatan' => $request->catatan,
        ]);

        $resep->details()->delete();

        if ($request->has('nama_obat')) {
            foreach ($request->nama_obat as $index => $obat) {
                DetailResep::create([
                    'resep_id' => $resep->id,
                    'nama_obat' => $obat,
                    'dosis' => $request->dosis[$index],
                    'jumlah' => $request->jumlah[$index],
                    'aturan_pakai' => $request->aturan_pakai[$index],
                ]);
            }
        }

        return redirect()->route('resep.index')->with('success', 'Data resep berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Resep::findOrFail($id)->delete();
        return redirect()->route('resep.index')->with('success', 'Data resep berhasil dihapus.');
    }
}