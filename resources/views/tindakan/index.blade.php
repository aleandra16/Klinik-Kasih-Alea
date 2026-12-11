@extends('layouts.app')

@section('title', 'Data Tindakan - Klinik Kasih Alea')

@section('content')
    <div class="header">
        <div>
            <h1>Data Tindakan</h1>
            <p>Kelola data tindakan medis pasien Klinik Kasih Alea</p>
        </div>

        <a href="{{ route('tindakan.create') }}" class="btn">
            + Tambah Tindakan
        </a>
    </div>

    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="summary">
            <h3>Total Tindakan</h3>
            <h2>{{ $tindakan->count() }}</h2>
        </div>
    </div>

    <div class="card">
        <h2 style="color: #702C3B;">Daftar Tindakan</h2>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Pasien (Tgl Kunjungan)</th>
                        <th>Nama Tindakan</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tindakan as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                {{ $item->kunjungan->pasien->nama ?? '-' }}
                                ({{ $item->kunjungan->tanggal_kunjungan ?? '-' }})
                            </td>
                            <td>{{ $item->nama_tindakan }}</td>
                            <td>{{ $item->keterangan ?? '-' }}</td>
                            <td>
                                <div class="action-group">
                                    <a href="{{ route('tindakan.edit', $item->id) }}" class="btn btn-edit">Edit</a>
                                    <form action="{{ route('tindakan.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus tindakan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-delete">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">Belum ada data tindakan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection