<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Klinik Kasih Alea')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #F5EBDD;
            color: #49383A;
        }

        .sidebar {
            width: 240px;
            height: 100vh;
            background-color: #702C3B;
            color: #FFFDF8;
            position: fixed;
            padding: 30px 20px;
        }

        .sidebar h2 {
            font-size: 22px;
            margin-bottom: 8px;
        }

        .sidebar p {
            font-size: 13px;
            color: #E8D5D0;
            margin-bottom: 40px;
        }

        .sidebar a {
            display: block;
            color: #FFFDF8;
            text-decoration: none;
            padding: 13px 15px;
            margin-bottom: 10px;
            border-radius: 8px;
        }

        .sidebar a.active,
        .sidebar a:hover {
            background-color: #A66B75;
        }

        .main-content {
            margin-left: 240px;
            padding: 35px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #702C3B;
            font-size: 28px;
        }

        .header p {
            margin-top: 8px;
            color: #806D6F;
        }

        .card {
            background-color: #FFFDF8;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.06);
            margin-bottom: 25px;
        }

        .summary h3 {
            color: #806D6F;
            font-size: 15px;
            margin-bottom: 10px;
        }

        .summary h2 {
            color: #702C3B;
            font-size: 30px;
        }

        .btn {
            display: inline-block;
            background-color: #702C3B;
            color: white;
            padding: 11px 18px;
            border-radius: 7px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 13px;
        }

        .btn:hover {
            background-color: #A66B75;
        }

        .btn-edit {
            background-color: #A66B75;
            padding: 8px 13px;
        }

        .btn-delete {
            background-color: #B42318;
            padding: 8px 13px;
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            white-space: nowrap;
        }

        th {
            background-color: #702C3B;
            color: white;
            padding: 14px 12px;
            text-align: left;
            font-size: 13px;
        }

        td {
            padding: 14px 12px;
            border-bottom: 1px solid #EADDD5;
            font-size: 13px;
        }

        tr:hover td {
            background-color: #FBF4EB;
        }

        .success {
            background-color: #E3F2E5;
            color: #28633A;
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #806D6F;
        }

        .action-group {
            display: flex;
            gap: 7px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
                padding: 20px;
            }

            .header {
                align-items: flex-start;
                gap: 15px;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

   <div class="sidebar" style="display:flex; flex-direction:column; justify-content:space-between;">
        <div>
            <h2>Klinik Kasih Alea</h2>
            <p style="margin-bottom: 15px;">Sistem Informasi Klinik</p>

            @auth
                <div style="background: rgba(255,255,255,0.12); padding: 10px 12px; border-radius: 8px; margin-bottom: 22px; font-size: 12px;">
                    <strong>{{ Auth::user()->name }}</strong><br>
                    <span style="color: #E8D5D0; text-transform: uppercase;">Role: {{ Auth::user()->role }}</span>
                </div>

                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('dokter.index') }}" class="{{ request()->routeIs('dokter.*') ? 'active' : '' }}">Data Dokter</a>
                @endif

                @if(in_array(Auth::user()->role, ['admin', 'petugas', 'dokter']))
                    <a href="{{ route('pasien.index') }}" class="{{ request()->routeIs('pasien.*') ? 'active' : '' }}">Data Pasien</a>
                    <a href="{{ route('kunjungan.index') }}" class="{{ request()->routeIs('kunjungan.*') ? 'active' : '' }}">Data Kunjungan</a>
                @endif

                @if(in_array(Auth::user()->role, ['admin', 'dokter']))
                    <a href="{{ route('diagnosa.index') }}" class="{{ request()->routeIs('diagnosa.*') ? 'active' : '' }}">Data Diagnosa</a>
                    <a href="{{ route('resep.index') }}" class="{{ request()->routeIs('resep.*') ? 'active' : '' }}">Data Resep</a>
                    <a href="{{ route('tindakan.index') }}" class="{{ request()->routeIs('tindakan.*') ? 'active' : '' }}">Data Tindakan</a>
                @endif
            @endauth
        </div>

        @auth
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" style="width:100%; background:#B42318; color:#FFFDF8; border:none; padding:11px; border-radius:8px; cursor:pointer; font-size:13px;">
                    Logout
                </button>
            </form>
        @endauth
    </div>

    <div class="main-content">
        @yield('content')
    </div>

</body>
</html>