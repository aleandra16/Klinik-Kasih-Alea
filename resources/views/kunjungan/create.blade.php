<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kunjungan - Klinik Kasih Alea</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: #F5EBDD;
            color: #49383A;
            padding: 35px 20px;
        }

        .container {
            max-width: 750px;
            margin: auto;
        }

        .header {
            background: #702C3B;
            color: white;
            padding: 25px 30px;
            border-radius: 15px 15px 0 0;
        }

        .header h1 {
            font-size: 25px;
            margin-bottom: 7px;
        }

        .header p {
            color: #E8CDD0;
        }

        .form-card {
            background: #FFFDF8;
            padding: 30px;
            border-radius: 0 0 15px 15px;
            box-shadow: 0 5px 20px rgba(80, 40, 40, 0.07);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: 600;
            color: #702C3B;
            margin-bottom: 8px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #DCCBC3;
            border-radius: 8px;
            background: #FFFCF7;
            font-size: 14px;
            color: #49383A;
            outline: none;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #A66B75;
            box-shadow: 0 0 0 3px rgba(166, 107, 117, 0.12);
        }

        textarea {
            resize: vertical;
            min-height: 90px;
        }

        .error {
            color: #B42318;
            font-size: 13px;
            margin-top: 5px;
        }

        .button-group {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        .btn {
            padding: 12px 22px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-save {
            background: #702C3B;
            color: white;
        }

        .btn-save:hover {
            background: #A66B75;
        }

        .btn-back {
            background: #F0E4D8;
            color: #702C3B;
        }

        .btn-back:hover {
            background: #E5D1C3;
        }

        @media (max-width: 500px) {
            .form-card {
                padding: 20px;
            }

            .button-group {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>♡ Tambah Data Kunjungan</h1>
        <p>Klinik Kasih Alea</p>
    </div>

    <div class="form-card">

        @if ($errors->any())
            <div style="background:#FCE8E8; padding:15px; border-radius:8px; margin-bottom:20px;">
                <strong>Periksa kembali data berikut:</strong>
                <ul style="margin:10px 0 0 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('kunjungan.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama Pasien</label>
                <select name="pasien_id" required>
                    <option value="">-- Pilih Pasien --</option>
                    @foreach ($pasien as $item)
                        <option value="{{ $item->id }}"
                            {{ old('pasien_id') == $item->id ? 'selected' : '' }}>
                            {{ $item->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Dokter</label>
                <select name="user_id" required>
                    <option value="">-- Pilih Dokter --</option>
                    @foreach ($dokter as $item)
                        <option value="{{ $item->id }}"
                            {{ old('user_id') == $item->id ? 'selected' : '' }}>
                            {{ $item->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Tanggal Kunjungan</label>
                <input type="date" name="tanggal_kunjungan"
                    value="{{ old('tanggal_kunjungan') }}" required>
            </div>

            <div class="form-group">
                <label>Keluhan Pasien</label>
                <textarea name="keluhan" required>{{ old('keluhan') }}</textarea>
            </div>

            <div class="form-group">
                <label>Tekanan Darah</label>
                <input type="text" name="tekanan_darah"
                    placeholder="Contoh: 120/80 mmHg"
                    value="{{ old('tekanan_darah') }}">
            </div>

            <div class="form-group">
                <label>Berat Badan (kg)</label>
                <input type="number" name="berat_badan"
                    step="0.01" min="0" max="999.99"
                    placeholder="Masukkan berat badan"
                    value="{{ old('berat_badan') }}">
            </div>

            <div class="form-group">
                <label>Catatan Dokter</label>
                <textarea name="catatan"
                    placeholder="Masukkan catatan dokter">{{ old('catatan') }}</textarea>
            </div>

            <div class="button-group">
                <button type="submit" class="btn btn-save">
                    Simpan Data
                </button>

                <a href="{{ route('kunjungan.index') }}" class="btn btn-back">
                    Kembali
                </a>
            </div>

        </form>

    </div>

</div>

</body>
</html>