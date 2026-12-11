<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Klinik Kasih Alea</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }

        body {
            background-color: #702C3B;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-wrapper {
            background-color: #FFFFFF;
            width: 100%;
            max-width: 1040px;
            min-height: 600px;
            border-radius: 36px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            padding: 22px;
            gap: 22px;
            box-shadow: 0 24px 48px rgba(0, 0, 0, 0.35);
        }

        .left-column {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 24px 36px;
        }

        .form-box {
            width: 100%;
            max-width: 340px;
        }

        .title-row {
            text-align: center;
            margin-bottom: 18px;
        }

        .title-row h1 {
            font-size: 30px;
            font-weight: 700;
            color: #1A1A1A;
            letter-spacing: -0.5px;
        }

        .clinic-badge {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 11px 16px;
            border: 1px solid #E2E2E2;
            border-radius: 999px;
            background-color: #FFFFFF;
            color: #1A1A1A;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .clinic-badge svg {
            width: 17px;
            height: 17px;
            fill: #702C3B;
        }

        .input-group {
            position: relative;
            margin-bottom: 14px;
        }

        .input-group input {
            width: 100%;
            padding: 13px 42px 13px 18px;
            border: 1px solid #E2E2E2;
            border-radius: 999px;
            font-size: 13.5px;
            color: #1A1A1A;
            background-color: #FFFFFF;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .input-group input::placeholder {
            color: #A8A8A8;
        }

        .input-group input:focus {
            border-color: #F7941D;
            box-shadow: 0 0 0 3px rgba(247, 148, 29, 0.15);
        }

        .input-icon {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #B0B0B0;
            display: flex;
            align-items: center;
            pointer-events: none;
        }

        .options-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 11.5px;
            color: #666666;
            margin: 6px 4px 20px;
        }

        .options-row label {
            display: flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
        }

        .options-row input[type="checkbox"] {
            accent-color: #F7941D;
            width: 14px;
            height: 14px;
            cursor: pointer;
        }

        .options-row span {
            color: #888888;
        }

        .btn-submit {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 999px;
            background-color: #F7941D;
            color: #FFFFFF;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s;
            margin-bottom: 16px;
        }

        .btn-submit:hover {
            background-color: #E38210;
        }

        .bottom-note {
            text-align: center;
            font-size: 12px;
            color: #888888;
        }

        .bottom-note strong {
            color: #702C3B;
        }

        .error-alert {
            background-color: #FDECEA;
            color: #B42318;
            border-radius: 14px;
            padding: 10px 14px;
            font-size: 12.5px;
            margin-bottom: 14px;
            text-align: center;
        }

        .right-column {
            width: 100%;
            height: 100%;
            min-height: 540px;
            border-radius: 26px;
            overflow: hidden;
            position: relative;
            background-color: #162B1D;
        }

        .hospital-photo {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
        }

        .right-caption {
            position: absolute;
            bottom: 22px;
            left: 22px;
            right: 22px;
            background: rgba(22, 43, 29, 0.82);
            backdrop-filter: blur(6px);
            color: #FFFDF8;
            padding: 14px 18px;
            border-radius: 16px;
            font-size: 12.5px;
            line-height: 1.45;
            z-index: 2;
        }

        .right-caption strong {
            display: block;
            font-size: 14px;
            color: #FFE066;
            margin-bottom: 2px;
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="left-column">
            <div class="form-box">
                <div class="title-row">
                    <h1>Selamat Datang</h1>
                </div>

                <div class="clinic-badge">
                    <svg viewBox="0 0 24 24">
                        <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-2 10h-4v4h-2v-4H7v-2h4V7h2v4h4v2z"/>
                    </svg>
                    <span>Klinik Kasih Alea</span>
                </div>

                @if ($errors->any())
                    <div class="error-alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf

                    <div class="input-group">
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="Email">
                        <span class="input-icon">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <rect width="20" height="16" x="2" y="4" rx="2"></rect>
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                            </svg>
                        </span>
                    </div>

                    <div class="input-group">
                        <input type="password" name="password" required placeholder="Password">
                        <span class="input-icon">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>
                        </span>
                    </div>

                    <div class="options-row">
                        <label>
                            <input type="checkbox" name="remember">
                            Remember for 30 days
                        </label>
                        <span>Sistem Rekam Medis</span>
                    </div>

                    <button type="submit" class="btn-submit">Log In</button>

                    <div class="bottom-note">
                        Akses khusus <strong>Admin, Dokter & Petugas</strong>
                    </div>
                </form>
            </div>
        </div>

        <div class="right-column">
            <img src="{{ asset('images/rs.jpg') }}" alt="Suasana Klinik Kasih Alea" class="hospital-photo">
            <div class="right-caption">
                <strong>Klinik Kasih Alea</strong>
                Sistem Informasi Rekam Medis & Pelayanan Pasien Terpadu
            </div>
        </div>
    </div>
</body>
</html>