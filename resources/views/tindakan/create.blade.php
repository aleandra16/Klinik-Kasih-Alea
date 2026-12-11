@extends('layouts.app')

@section('title', 'Tambah Tindakan - Klinik Kasih Alea')

@section('content')
    <div class="header">
        <div>
            <h1>Tambah Tindakan</h1>
            <p>Input tindakan medis yang diberikan kepada pasien</p>
        </div>
        <a href="{{ route('tindakan.index') }}" class="btn btn-edit">Kembali</a>
    </div>

    <div class="card">
        <form action="{{ route('tindakan.store') }}" method="POST">
            @csrf

            <div style="margin-bottom: 18px;">
                <label style="display:block; margin-bottom:6px; font-weight:bold;">Pilih Kunjungan Pasien</label>
                <select name="kunjungan_id" required style="width:100%; padding:10px; border:1px solid #D5C5BC; border-radius:7px;">
                    <option value="">-- Pilih Kunjungan --</option>
                    @foreach ($kunjungan as $k)
                        <option value="{{ $k->id }}">
                            {{ $k->pasien->nama ?? 'Pasien' }} - {{ $k->tanggal_kunjungan }} (Keluhan: {{ $k->keluhan }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 18px;">
                <label style="display:block; margin-bottom:6px; font-weight:bold;">Nama Tindakan</label>
                <input type="text" name="nama_tindakan" required placeholder="Contoh: Cek Tekanan Darah / Jahit Luka / Nebulizer" style="width:100%; padding:10px; border:1px solid #D5C5BC; border-radius:7px;">
            </div>

            <div style="margin-bottom: 22px;">
                <label style="display:block; margin-bottom:6px; font-weight:bold;">Keterangan</label>
                <textarea name="keterangan" rows="3" placeholder="Catatan tindakan medis..." style="width:100%; padding:10px; border:1px solid #D5C5BC; border-radius:7px;"></textarea>
            </div>

            <button type="submit" class="btn">Simpan Tindakan</button>
        </form>
    </div>
@endsection