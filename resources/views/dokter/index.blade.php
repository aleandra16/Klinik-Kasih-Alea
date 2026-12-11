@extends('layouts.app')

@section('title', 'Data Dokter - Klinik Kasih Alea')

@section('content')
    <div class="header">
        <div>
            <h1>Data Dokter</h1>
            <p>Kelola data dokter Klinik Kasih Alea</p>
        </div>

        <a href="{{ route('dokter.create') }}" class="btn">
            + Tambah Dokter
        </a>
    </div>

    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="summary">
            <h3>Total Dokter</h3>
            <h2>{{ $dokter->count() }}</h2>
        </div>
    </div>

    <div class="card">
        <h2 style="color: #702C3B;">
            Daftar Dokter
        </h2>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Dokter</th>
                        <th>Email</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($dokter as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->email }}</td>
                            <td>
                                <div class="action-group">
                                    <a href="{{ route('dokter.edit', $item->id) }}" class="btn btn-edit">
                                        Edit
                                    </a>

                                    <form action="{{ route('dokter.destroy', $item->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus dokter ini?')">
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
                            <td colspan="4" class="empty">
                                Belum ada data dokter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection