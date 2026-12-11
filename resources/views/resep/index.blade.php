@extends('layouts.app')

@section('title', 'Data Resep - Klinik Kasih Alea')

@section('content')
    <div class="header">
        <div>
            <h1>Data Resep</h1>
            <p>Kelola resep obat pasien Klinik Kasih Alea</p>
        </div>

        <a href="{{ route('resep.create') }}" class="btn">
            + Tambah Resep
        </a>
    </div>

    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="summary">
            <h3>Total Resep</h3>
            <h2>{{ $resep->count() }}</h2>
        </div>
    </div>

    <div class="card">
        <h2 style="color: #702C3B;">Daftar Resep</h2>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Pasien</th>
                        <th>Tanggal Resep</th>
                        <th>Daftar Obat</th>
                        <th>Catatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($resep as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->kunjungan->pasien->nama ?? '-' }}</td>
                            <td>{{ $item->tanggal_resep }}</td>
                            <td style="white-space: normal;">
                                @foreach ($item->details as $det)
                                    <div>• <strong>{{ $det->nama_obat }}</strong> ({{ $det->dosis }}) — {{ $det->jumlah }}x [{{ $det->aturan_pakai }}]</div>
                                @endforeach
                            </td>
                            <td>{{ $item->catatan ?? '-' }}</td>
                            <td>
                                <div class="action-group">
                                    <a href="{{ route('resep.edit', $item->id) }}" class="btn btn-edit">Edit</a>
                                    <form action="{{ route('resep.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus resep ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-delete">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty">Belum ada data resep.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection