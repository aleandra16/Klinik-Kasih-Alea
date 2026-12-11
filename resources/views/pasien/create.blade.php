<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pasien - Klinik Kasih Alea</title>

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
        <h1>♡ Tambah Data Pasien</h1>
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

        <form action="{{ route('pasien.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nomor Rekam Medis</label>
                <input type="text" name="no_rm"
                    value="{{ old('no_rm') }}" required>
            </div>

            <div class="form-group">
                <label>Nama Pasien</label>
                <input type="text" name="nama"
                    value="{{ old('nama') }}" required>
            </div>

            <div class="form-group">
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin" required>
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="Laki-laki"
                        {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>
                        Laki-laki
                    </option>
                    <option value="Perempuan"
                        {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>
                        Perempuan
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label>Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir"
                    value="{{ old('tanggal_lahir') }}" required>
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" required>{{ old('alamat') }}</textarea>
            </div>

            <div class="form-group">
                <label>Nomor Telepon</label>
                <input type="text" name="no_telepon"
                    value="{{ old('no_telepon') }}" required>
            </div>

            <div class="button-group">
                <button type="submit" class="btn btn-save">
                    Simpan Data
                </button>

                <a href="{{ route('pasien.index') }}" class="btn btn-back">
                    Kembali
                </a>
            </div>

        </form>

    </div>

</div>

</body>
</html>