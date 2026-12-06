
<x-guest-layout>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #fce7f3, #f3e8ff, #fdf2f8);
        }

        .register-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 20px;
        }

        .register-card {
            width: 100%;
            max-width: 1050px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(126, 34, 102, 0.15);
        }

        .register-left {
            background: linear-gradient(145deg, #853d9a, #d94691);
            color: white;
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .school-icon {
            width: 190px;
            height: 190px;
            background: rgba(255,255,255,0.15);
            border: 2px solid rgba(255,255,255,0.3);
            border-radius: 45px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 100px;
            margin-bottom: 30px;
        }

        .register-left h1 {
            font-size: 34px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .register-left p {
            font-size: 15px;
            line-height: 1.8;
            color: #fce7f3;
        }

        .register-right {
            padding: 45px 50px;
        }

        .brand {
            color: #853d9a;
            font-size: 29px;
            font-weight: 900;
            margin-bottom: 5px;
        }

        .subtitle {
            color: #888;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .field {
            margin-top: 16px;
        }

        .field label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #713b7d;
            margin-bottom: 7px;
        }

        .field input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ead5ed;
            border-radius: 12px;
            background: #fdfaff;
            outline: none;
            font-size: 14px;
            transition: 0.2s;
        }

        .field input:focus {
            border-color: #d94691;
            box-shadow: 0 0 0 3px rgba(217,70,145,0.12);
        }

        .error-message {
            color: #dc2626;
            font-size: 12px;
            margin-top: 5px;
        }

        .register-button {
            width: 100%;
            padding: 14px;
            margin-top: 25px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(90deg, #853d9a, #d94691);
            color: white;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
        }

        .register-button:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }

        .login-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #853d9a;
            font-size: 13px;
            text-decoration: none;
        }

        .login-link:hover {
            color: #d94691;
            text-decoration: underline;
        }

        .footer-text {
            text-align: center;
            color: #aaa;
            font-size: 11px;
            margin-top: 25px;
        }

        @media (max-width: 768px) {
            .register-card {
                grid-template-columns: 1fr;
            }

            .register-left {
                padding: 35px 25px;
            }

            .school-icon {
                width: 110px;
                height: 110px;
                font-size: 65px;
                border-radius: 30px;
                margin-bottom: 18px;
            }

            .register-left h1 {
                font-size: 26px;
            }

            .register-right {
                padding: 35px 25px;
            }
        }
    </style>

    <div class="register-wrapper">
        <div class="register-card">

            <div class="register-left">
                <div class="school-icon">🏫</div>

                <h1>Selamat Datang!</h1>

                <p>
                    Bergabunglah bersama SIPENA untuk mengakses
                    berbagai materi pembelajaran secara mudah,
                    praktis, dan terorganisir.
                </p>

                <div style="margin-top: 25px; font-size: 35px;">
                    📚 ✏️ 🎓
                </div>
            </div>

            <div class="register-right">

                <div class="brand">SIPENA.</div>

                <div class="subtitle">
                    Sistem Informasi Pengelolaan Materi Pembelajaran
                </div>

                <h2 style="font-size: 23px; font-weight: 800; color: #713b7d;">
                    Buat Akun Baru
                </h2>

                <p style="font-size: 13px; color: #999; margin-top: 5px;">
                    Lengkapi formulir berikut untuk mendaftar.
                </p>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="field">
                        <label for="name">Nama Lengkap</label>

                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Masukkan nama lengkap"
                            required
                            autofocus
                            autocomplete="name"
                        >

                        @if ($errors->get('name'))
                            <div class="error-message">
                                @foreach ($errors->get('name') as $error)
                                    {{ $error }}<br>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="field">
                        <label for="email">Email</label>

                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Masukkan email"
                            required
                            autocomplete="username"
                        >

                        @if ($errors->get('email'))
                            <div class="error-message">
                                @foreach ($errors->get('email') as $error)
                                    {{ $error }}<br>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="field">
                        <label for="password">Password</label>

                        <input
                            id="password"
                            type="password"
                            name="password"
                            placeholder="Buat password"
                            required
                            autocomplete="new-password"
                        >

                        @if ($errors->get('password'))
                            <div class="error-message">
                                @foreach ($errors->get('password') as $error)
                                    {{ $error }}<br>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="field">
                        <label for="password_confirmation">
                            Konfirmasi Password
                        </label>

                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            placeholder="Ulangi password"
                            required
                            autocomplete="new-password"
                        >

                        @if ($errors->get('password_confirmation'))
                            <div class="error-message">
                                @foreach ($errors->get('password_confirmation') as $error)
                                    {{ $error }}<br>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <button type="submit" class="register-button">
                        Daftar Sekarang →
                    </button>

                    <a href="{{ route('login') }}" class="login-link">
                        Sudah punya akun? Masuk di sini
                    </a>

                </form>

                <div class="footer-text">
                    © {{ date('Y') }} SIPENA. All Rights Reserved.
                </div>

            </div>
        </div>
    </div>
</x-guest-layout>
