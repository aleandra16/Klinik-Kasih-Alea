@extends('layouts.app')

@section('title', 'Edit Diagnosa - Klinik Kasih Alea')

@section('content')
    <div class="header">
        <div>
            <h1>Edit Diagnosa</h1>
            <p>Perbarui data diagnosa pasien</p>
        </div>
        <a href="{{ route('diagnosa.index') }}" class="btn btn-edit">Kembali</a>
    </div>

    <div class="card">
        <form action="{{ route('diagnosa.update', $diagnosa->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 18px;">
                <label style="display:block; margin-bottom:6px; font-weight:bold;">Pilih Kunjungan Pasien</label>
                <select name="kunjungan_id" required style="width:100%; padding:10px; border:1px solid #D5C5BC; border-radius:7px;">
                    @foreach ($kunjungan as $k)
                        <option value="{{ $k->id }}" {{ $diagnosa->kunjungan_id == $k->id ? 'selected' : '' }}>
                            {{ $k->pasien->nama ?? 'Pasien' }} - {{ $k->tanggal_kunjungan }} (Keluhan: {{ $k->keluhan }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 18px;">
                <label style="display:block; margin-bottom:6px; font-weight:bold;">Nama Diagnosa</label>
                <input type="text" name="nama_diagnosa" value="{{ $diagnosa->nama_diagnosa }}" required style="width:100%; padding:10px; border:1px solid #D5C5BC; border-radius:7px;">
            </div>

            <div style="margin-bottom: 22px;">
                <label style="display:block; margin-bottom:6px; font-weight:bold;">Keterangan</label>
                <textarea name="keterangan" rows="3" style="width:100%; padding:10px; border:1px solid #D5C5BC; border-radius:7px;">{{ $diagnosa->keterangan }}</textarea>
            </div>

            <button type="submit" class="btn">Update Diagnosa</button>
        </form>
    </div>
@endsection