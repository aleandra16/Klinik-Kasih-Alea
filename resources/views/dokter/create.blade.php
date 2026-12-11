<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Dokter - Klinik Kasih Alea</title>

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

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #DCCBC3;
            border-radius: 8px;
            background: #FFFCF7;
            font-size: 14px;
            color: #49383A;
            outline: none;
        }

        input:focus {
            border-color: #A66B75;
            box-shadow: 0 0 0 3px rgba(166, 107, 117, 0.12);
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
        }

        .btn-save {
            background: #702C3B;
            color: white;
        }

        .btn-back {
            background: #F0E4D8;
            color: #702C3B;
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
        <h1>♡ Tambah Data Dokter</h1>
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

        <form action="{{ route('dokter.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama Dokter</label>
                <input type="text" name="name"
                    placeholder="Masukkan nama dokter"
                    value="{{ old('name') }}" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email"
                    placeholder="Masukkan email dokter"
                    value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password"
                    placeholder="Minimal 8 karakter" required>
            </div>

            <div class="button-group">
                <button type="submit" class="btn btn-save">
                    Simpan Data
                </button>

                <a href="{{ route('dokter.index') }}" class="btn btn-back">
                    Kembali
                </a>
            </div>

        </form>

    </div>

</div>

</body>
</html>