@extends('layouts.app')

@section('title', 'Data Pasien - Klinik Kasih Alea')

@section('content')
    <div class="header">
        <div>
            <h1>Data Pasien</h1>
            <p>Kelola data pasien Klinik Kasih Alea</p>
        </div>

        <a href="{{ route('pasien.create') }}" class="btn">
            + Tambah Pasien
        </a>
    </div>

    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="summary">
            <div>
                <h3>Total Pasien Terdaftar</h3>
                <h2>{{ $pasien->count() }}</h2>
            </div>
        </div>
    </div>

    <div class="card">
        <h2 style="color: #702C3B;">
            Daftar Pasien
        </h2>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>No. Rekam Medis</th>
                        <th>Nama Pasien</th>
                        <th>Jenis Kelamin</th>
                        <th>Tanggal Lahir</th>
                        <th>Alamat</th>
                        <th>No. Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pasien as $data)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $data->no_rm }}</td>
                            <td>{{ $data->nama }}</td>
                            <td>{{ $data->jenis_kelamin }}</td>
                            <td>{{ $data->tanggal_lahir }}</td>
                            <td>{{ $data->alamat }}</td>
                            <td>{{ $data->no_telepon }}</td>

                            <td>
                                <div class="action-group">
                                    <a href="{{ route('pasien.show', $data->id) }}" class="btn" style="padding: 8px 13px;">
                                        Riwayat
                                    </a>

                                    <a href="{{ route('pasien.edit', $data->id) }}" class="btn btn-edit">
                                        Edit
                                    </a>

                                    <form action="{{ route('pasien.destroy', $data->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus data pasien ini?')">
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
                            <td colspan="8" class="empty">
                                Belum ada data pasien.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection