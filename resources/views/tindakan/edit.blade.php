@extends('layouts.app')

@section('title', 'Edit Tindakan - Klinik Kasih Alea')

@section('content')
    <div class="header">
        <div>
            <h1>Edit Tindakan</h1>
            <p>Perbarui data tindakan medis pasien</p>
        </div>
        <a href="{{ route('tindakan.index') }}" class="btn btn-edit">Kembali</a>
    </div>

    <div class="card">
        <form action="{{ route('tindakan.update', $tindakan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 18px;">
                <label style="display:block; margin-bottom:6px; font-weight:bold;">Pilih Kunjungan Pasien</label>
                <select name="kunjungan_id" required style="width:100%; padding:10px; border:1px solid #D5C5BC; border-radius:7px;">
                    @foreach ($kunjungan as $k)
                        <option value="{{ $k->id }}" {{ $tindakan->kunjungan_id == $k->id ? 'selected' : '' }}>
                            {{ $k->pasien->nama ?? 'Pasien' }} - {{ $k->tanggal_kunjungan }} (Keluhan: {{ $k->keluhan }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 18px;">
                <label style="display:block; margin-bottom:6px; font-weight:bold;">Nama Tindakan</label>
                <input type="text" name="nama_tindakan" value="{{ $tindakan->nama_tindakan }}" required style="width:100%; padding:10px; border:1px solid #D5C5BC; border-radius:7px;">
            </div>

            <div style="margin-bottom: 22px;">
                <label style="display:block; margin-bottom:6px; font-weight:bold;">Keterangan</label>
                <textarea name="keterangan" rows="3" style="width:100%; padding:10px; border:1px solid #D5C5BC; border-radius:7px;">{{ $tindakan->keterangan }}</textarea>
            </div>

            <button type="submit" class="btn">Update Tindakan</button>
        </form>
    </div>
@endsection