@extends('layouts.app')

@section('title', 'Data Kunjungan - Klinik Kasih Alea')

@section('content')
    <div class="header">
        <div>
            <h1>Data Kunjungan</h1>
            <p>Kelola data kunjungan pasien Klinik Kasih Alea</p>
        </div>

        <a href="{{ route('kunjungan.create') }}" class="btn">
            + Tambah Kunjungan
        </a>
    </div>

    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="summary">
            <h3>Total Kunjungan</h3>
            <h2>{{ $kunjungan->count() }}</h2>
        </div>
    </div>

    <div class="card">
        <h2 style="color: #702C3B;">
            Daftar Kunjungan
        </h2>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Pasien</th>
                        <th>Dokter</th>
                        <th>Tanggal Kunjungan</th>
                        <th>Keluhan</th>
                        <th>Tekanan Darah</th>
                        <th>Berat Badan</th>
                        <th>Catatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($kunjungan as $data)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $data->pasien->nama ?? '-' }}</td>
                            <td>{{ $data->dokter->name ?? '-' }}</td>
                            <td>{{ $data->tanggal_kunjungan }}</td>
                            <td>{{ $data->keluhan }}</td>
                            <td>{{ $data->tekanan_darah ?? '-' }}</td>
                            <td>{{ $data->berat_badan ?? '-' }}</td>
                            <td>{{ $data->catatan ?? '-' }}</td>
                            <td>
                                <div class="action-group">
                                    <a href="{{ route('kunjungan.edit', $data->id) }}" class="btn btn-edit">
                                        Edit
                                    </a>

                                    <form action="{{ route('kunjungan.destroy', $data->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus kunjungan ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-delete">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="empty">
                                Belum ada data kunjungan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection