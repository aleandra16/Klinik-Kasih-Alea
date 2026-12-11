@extends('layouts.app')

@section('title', 'Riwayat Medis Pasien - Klinik Kasih Alea')

@section('content')
    <style>
        @media print {
            .sidebar, .no-print {
                display: none !important;
            }
            .main-content {
                margin-left: 0 !important;
                padding: 0 !important;
            }
            .card {
                box-shadow: none !important;
                border: 1px solid #D5C5BC;
            }
        }
    </style>

    <div class="header">
        <div>
            <h1>Riwayat Rekam Medis Pasien</h1>
            <p>Catatan lengkap pemeriksaan, diagnosa, tindakan, dan resep obat</p>
        </div>

        <div class="action-group no-print">
            <button onclick="window.print()" class="btn">Cetak Rekam Medis</button>
            <a href="{{ route('pasien.index') }}" class="btn btn-edit">Kembali</a>
        </div>
    </div>

    <!-- BIODATA PASIEN -->
    <div class="card">
        <h2 style="color: #702C3B; margin-bottom: 15px;">Identitas Pasien</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 15px; font-size: 14px;">
            <div>
                <span style="color:#806D6F;">No. Rekam Medis:</span><br>
                <strong>{{ $pasien->no_rm }}</strong>
            </div>
            <div>
                <span style="color:#806D6F;">Nama Lengkap:</span><br>
                <strong>{{ $pasien->nama }}</strong>
            </div>
            <div>
                <span style="color:#806D6F;">Jenis Kelamin:</span><br>
                <strong>{{ $pasien->jenis_kelamin }}</strong>
            </div>
            <div>
                <span style="color:#806D6F;">Tanggal Lahir:</span><br>
                <strong>{{ $pasien->tanggal_lahir }}</strong>
            </div>
            <div>
                <span style="color:#806D6F;">No. Telepon:</span><br>
                <strong>{{ $pasien->no_telepon }}</strong>
            </div>
            <div>
                <span style="color:#806D6F;">Alamat:</span><br>
                <strong>{{ $pasien->alamat }}</strong>
            </div>
        </div>
    </div>

    <!-- RIWAYAT KUNJUNGAN -->
    <h2 style="color: #702C3B; margin-bottom: 15px;">
        Riwayat Kunjungan & Pemeriksaan ({{ $pasien->kunjungan->count() }} Kunjungan)
    </h2>

    @forelse ($pasien->kunjungan as $k)
        <div class="card">
            <div style="display:flex; justify-content:space-between; border-bottom:1px solid #EADDD5; padding-bottom:12px; margin-bottom:15px;">
                <div>
                    <strong style="color:#702C3B; font-size:16px;">
                        Tanggal Kunjungan: {{ $k->tanggal_kunjungan }}
                    </strong>
                    <div style="font-size:13px; color:#806D6F; margin-top:4px;">
                        Dokter / Pemeriksa: <strong>{{ $k->dokter->name ?? '-' }}</strong>
                    </div>
                </div>
                <div style="text-align:right; font-size:13px;">
                    <span>Tekanan Darah: <strong>{{ $k->tekanan_darah ?? '-' }}</strong></span> |
                    <span>Berat Badan: <strong>{{ $k->berat_badan ? $k->berat_badan . ' kg' : '-' }}</strong></span>
                </div>
            </div>

            <div style="margin-bottom: 14px; font-size: 14px;">
                <strong>Keluhan Utama:</strong> {{ $k->keluhan }}
                @if($k->catatan)
                    <br><span style="color:#806D6F; font-size:13px;">Catatan: {{ $k->catatan }}</span>
                @endif
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px; margin-top: 10px;">
                <!-- DIAGNOSA -->
                <div style="background:#FBF4EB; padding:14px; border-radius:8px;">
                    <strong style="color:#702C3B; display:block; margin-bottom:6px;">Diagnosa:</strong>
                    @forelse ($k->diagnosa as $diag)
                        <div style="font-size:13px; margin-bottom:4px;">
                            • <strong>{{ $diag->nama_diagnosa }}</strong>
                            @if($diag->keterangan) ({{ $diag->keterangan }}) @endif
                        </div>
                    @empty
                        <span style="font-size:13px; color:#806D6F;">Belum ada diagnosa.</span>
                    @endforelse
                </div>

                <!-- TINDAKAN -->
                <div style="background:#FBF4EB; padding:14px; border-radius:8px;">
                    <strong style="color:#702C3B; display:block; margin-bottom:6px;">Tindakan Medis:</strong>
                    @forelse ($k->tindakan as $tind)
                        <div style="font-size:13px; margin-bottom:4px;">
                            • <strong>{{ $tind->nama_tindakan }}</strong>
                            @if($tind->keterangan) ({{ $tind->keterangan }}) @endif
                        </div>
                    @empty
                        <span style="font-size:13px; color:#806D6F;">Tidak ada tindakan khusus.</span>
                    @endforelse
                </div>
            </div>

            <!-- RESEP OBAT -->
            <div style="background:#FBF4EB; padding:14px; border-radius:8px; margin-top:15px;">
                <strong style="color:#702C3B; display:block; margin-bottom:6px;">Resep & Obat:</strong>
                @forelse ($k->resep as $rsp)
                    @foreach ($rsp->details as $det)
                        <div style="font-size:13px; margin-bottom:4px;">
                            • <strong>{{ $det->nama_obat }}</strong> ({{ $det->dosis }}) — Jumlah: {{ $det->jumlah }} | Aturan: <em>{{ $det->aturan_pakai }}</em>
                        </div>
                    @endforeach
                @empty
                    <span style="font-size:13px; color:#806D6F;">Tidak ada resep obat.</span>
                @endforelse
            </div>
        </div>
    @empty
        <div class="card">
            <div class="empty">Pasien ini belum memiliki riwayat kunjungan.</div>
        </div>
    @endforelse
@endsection