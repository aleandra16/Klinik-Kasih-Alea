@extends('layouts.app')

@section('title', 'Tambah Resep - Klinik Kasih Alea')

@section('content')
    <div class="header">
        <div>
            <h1>Tambah Resep</h1>
            <p>Buat resep obat untuk kunjungan pasien</p>
        </div>
        <a href="{{ route('resep.index') }}" class="btn btn-edit">Kembali</a>
    </div>

    <div class="card">
        <form action="{{ route('resep.store') }}" method="POST">
            @csrf

            <div style="margin-bottom: 18px;">
                <label style="display:block; margin-bottom:6px; font-weight:bold;">Pilih Kunjungan Pasien</label>
                <select name="kunjungan_id" required style="width:100%; padding:10px; border:1px solid #D5C5BC; border-radius:7px;">
                    <option value="">-- Pilih Kunjungan --</option>
                    @foreach ($kunjungan as $k)
                        <option value="{{ $k->id }}">
                            {{ $k->pasien->nama ?? 'Pasien' }} - {{ $k->tanggal_kunjungan }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 18px;">
                <label style="display:block; margin-bottom:6px; font-weight:bold;">Tanggal Resep</label>
                <input type="date" name="tanggal_resep" value="{{ date('Y-m-d') }}" required style="width:100%; padding:10px; border:1px solid #D5C5BC; border-radius:7px;">
            </div>

            <div style="margin-bottom: 18px;">
                <label style="display:block; margin-bottom:6px; font-weight:bold;">Catatan Resep</label>
                <textarea name="catatan" rows="2" placeholder="Catatan tambahan (opsional)" style="width:100%; padding:10px; border:1px solid #D5C5BC; border-radius:7px;"></textarea>
            </div>

            <h3 style="color:#702C3B; margin-bottom:12px;">Detail Obat</h3>
            <div id="obat-wrapper">
                <div class="obat-row" style="display:grid; grid-template-columns: 2fr 1fr 1fr 2fr auto; gap:10px; margin-bottom:10px;">
                    <input type="text" name="nama_obat[]" placeholder="Nama Obat (cth: Paracetamol)" required style="padding:10px; border:1px solid #D5C5BC; border-radius:7px;">
                    <input type="text" name="dosis[]" placeholder="Dosis (cth: 500mg)" required style="padding:10px; border:1px solid #D5C5BC; border-radius:7px;">
                    <input type="number" name="jumlah[]" placeholder="Jumlah" min="1" required style="padding:10px; border:1px solid #D5C5BC; border-radius:7px;">
                    <input type="text" name="aturan_pakai[]" placeholder="Aturan Pakai (cth: 3x1 sesudah makan)" required style="padding:10px; border:1px solid #D5C5BC; border-radius:7px;">
                    <button type="button" onclick="this.parentElement.remove()" class="btn btn-delete">X</button>
                </div>
            </div>

            <button type="button" onclick="tambahObat()" class="btn btn-edit" style="margin-bottom:20px;">+ Tambah Baris Obat</button>
            <br>
            <button type="submit" class="btn">Simpan Resep</button>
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