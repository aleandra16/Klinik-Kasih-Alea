<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pasien - Klinik Kasih Alea</title>

    <style>
        * {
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
            background: #FFFDF8;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(80,40,40,.07);
        }

        .header {
            background: #702C3B;
            color: white;
            padding: 25px 30px;
        }

        .form-card {
            padding: 30px;
        }

        label {
            display: block;
            color: #702C3B;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #DCCBC3;
            border-radius: 8px;
            background: #FFFCF7;
            font-size: 14px;
        }

        textarea {
            min-height: 90px;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-save {
            background: #702C3B;
            color: white;
        }

        .btn-back {
            background: #F0E4D8;
            color: #702C3B;
        }

        .error {
            color: #B42318;
            font-size: 13px;
            margin-top: 5px;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h2>♡ Edit Data Pasien</h2>
        <p>Klinik Kasih Alea</p>
    </div>

    <div class="form-card">

        <form action="{{ route('pasien.update', $pasien->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nomor Rekam Medis</label>
                <input type="text" name="no_rm"
                    value="{{ old('no_rm', $pasien->no_rm) }}" required>
                @error('no_rm')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Nama Pasien</label>
                <input type="text" name="nama"
                    value="{{ old('nama', $pasien->nama) }}" required>
            </div>

            <div class="form-group">
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin" required>
                    <option value="Laki-laki"
                        {{ old('jenis_kelamin', $pasien->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>
                        Laki-laki
                    </option>
                    <option value="Perempuan"
                        {{ old('jenis_kelamin', $pasien->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>
                        Perempuan
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label>Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir"
                    value="{{ old('tanggal_lahir', $pasien->tanggal_lahir) }}" required>
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" required>{{ old('alamat', $pasien->alamat) }}</textarea>
            </div>

            <div class="form-group">
                <label>Nomor Telepon</label>
                <input type="text" name="no_telepon"
                    value="{{ old('no_telepon', $pasien->no_telepon) }}" required>
            </div>

            <button type="submit" class="btn btn-save">
                Simpan Perubahan
            </button>

            <a href="{{ route('pasien.index') }}" class="btn btn-back">
                Kembali
            </a>

        </form>

    </div>
</div>

</body>
</html>