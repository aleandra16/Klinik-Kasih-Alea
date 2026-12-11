@extends('layouts.app')

@section('title', 'Edit Resep - Klinik Kasih Alea')

@section('content')
    <div class="header">
        <div>
            <h1>Edit Resep</h1>
            <p>Perbarui data resep obat pasien</p>
        </div>
        <a href="{{ route('resep.index') }}" class="btn btn-edit">Kembali</a>
    </div>

    <div class="card">
        <form action="{{ route('resep.update', $resep->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 18px;">
                <label style="display:block; margin-bottom:6px; font-weight:bold;">Pilih Kunjungan Pasien</label>
                <select name="kunjungan_id" required style="width:100%; padding:10px; border:1px solid #D5C5BC; border-radius:7px;">
                    @foreach ($kunjungan as $k)
                        <option value="{{ $k->id }}" {{ $resep->kunjungan_id == $k->id ? 'selected' : '' }}>
                            {{ $k->pasien->nama ?? 'Pasien' }} - {{ $k->tanggal_kunjungan }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 18px;">
                <label style="display:block; margin-bottom:6px; font-weight:bold;">Tanggal Resep</label>
                <input type="date" name="tanggal_resep" value="{{ $resep->tanggal_resep }}" required style="width:100%; padding:10px; border:1px solid #D5C5BC; border-radius:7px;">
            </div>

            <div style="margin-bottom: 18px;">
                <label style="display:block; margin-bottom:6px; font-weight:bold;">Catatan Resep</label>
                <textarea name="catatan" rows="2" style="width:100%; padding:10px; border:1px solid #D5C5BC; border-radius:7px;">{{ $resep->catatan }}</textarea>
            </div>

            <h3 style="color:#702C3B; margin-bottom:12px;">Detail Obat</h3>
            <div id="obat-wrapper">
                @foreach ($resep->details as $det)
                    <div class="obat-row" style="display:grid; grid-template-columns: 2fr 1fr 1fr 2fr auto; gap:10px; margin-bottom:10px;">
                        <input type="text" name="nama_obat[]" value="{{ $det->nama_obat }}" required style="padding:10px; border:1px solid #D5C5BC; border-radius:7px;">
                        <input type="text" name="dosis[]" value="{{ $det->dosis }}" required style="padding:10px; border:1px solid #D5C5BC; border-radius:7px;">
                        <input type="number" name="jumlah[]" value="{{ $det->jumlah }}" min="1" required style="padding:10px; border:1px solid #D5C5BC; border-radius:7px;">
                        <input type="text" name="aturan_pakai[]" value="{{ $det->aturan_pakai }}" required style="padding:10px; border:1px solid #D5C5BC; border-radius:7px;">
                        <button type="button" onclick="this.parentElement.remove()" class="btn btn-delete">X</button>
                    </div>
                @endforeach
            </div>

            <button type="button" onclick="tambahObat()" class="btn btn-edit" style="margin-bottom:20px;">+ Tambah Baris Obat</button>
            <br>
            <button type="submit" class="btn">Update Resep</button>
        </form>
    </div>

    <script>
        function tambahObat() {
            const wrapper = document.getElementById('obat-wrapper');
            const row = document.createElement('div');
            row.className = 'obat-row';
            row.style = 'display:grid; grid-template-columns: 2fr 1fr 1fr 2fr auto; gap:10px; margin-bottom:10px;';
            row.innerHTML = `
                <input type="text" name="nama_obat[]" placeholder="Nama Obat" required style="padding:10px; border:1px solid #D5C5BC; border-radius:7px;">
                <input type="text" name="dosis[]" placeholder="Dosis" required style="padding:10px; border:1px solid #D5C5BC; border-radius:7px;">
                <input type="number" name="jumlah[]" placeholder="Jumlah" min="1" required style="padding:10px; border:1px solid #D5C5BC; border-radius:7px;">
                <input type="text" name="aturan_pakai[]" placeholder="Aturan Pakai" required style="padding:10px; border:1px solid #D5C5BC; border-radius:7px;">
                <button type="button" onclick="this.parentElement.remove()" class="btn btn-delete">X</button>
            `;
            wrapper.appendChild(row);
        }
    </script>
@endsection