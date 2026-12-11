@extends('layouts.app')

@section('title', 'Data Diagnosa - Klinik Kasih Alea')

@section('content')
    <div class="header">
        <div>
            <h1>Data Diagnosa</h1>
            <p>Kelola data diagnosa pasien Klinik Kasih Alea</p>
        </div>

        <a href="{{ route('diagnosa.create') }}" class="btn">
            + Tambah Diagnosa
        </a>
    </div>

    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="summary">
            <h3>Total Diagnosa</h3>
            <h2>{{ $diagnosa->count() }}</h2>
        </div>
    </div>

    <div class="card">
        <h2 style="color: #702C3B;">Daftar Diagnosa</h2>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Pasien (Tgl Kunjungan)</th>
                        <th>Nama Diagnosa</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($diagnosa as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                {{ $item->kunjungan->pasien->nama ?? '-' }}
                                ({{ $item->kunjungan->tanggal_kunjungan ?? '-' }})
                            </td>
                            <td>{{ $item->nama_diagnosa }}</td>
                            <td>{{ $item->keterangan ?? '-' }}</td>
                            <td>
                                <div class="action-group">
                                    <a href="{{ route('diagnosa.edit', $item->id) }}" class="btn btn-edit">Edit</a>
                                    <form action="{{ route('diagnosa.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus diagnosa ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-delete">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">Belum ada data diagnosa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection