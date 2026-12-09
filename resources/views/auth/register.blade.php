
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
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
        }

        .register-card {
            width: 100%;
            max-width: 1200px;
            min-height: 680px;
            display: grid;
            grid-template-columns: 1fr 1.15fr;
            background: white;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(126, 34, 102, 0.15);
        }

        .register-left {
            background: linear-gradient(145deg, #853d9a, #d94691);
            color: white;
            padding: 60px 45px;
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
            font-size: 36px;
            font-weight: 800;
            margin-bottom: 15px;
        }

        .register-left p {
            font-size: 16px;
            line-height: 1.9;
            color: #fce7f3;
            max-width: 390px;
        }

        .register-right {
            padding: 55px 75px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand {
            color: #853d9a;
            font-size: 32px;
            font-weight: 900;
            margin-bottom: 5px;
        }

        .subtitle {
            color: #888;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .form-title {
            font-size: 27px;
            font-weight: 800;
            color: #713b7d;
            margin-bottom: 5px;
        }

        .form-description {
            font-size: 14px;
            color: #999;
            margin-bottom: 15px;
        }

        .field {
            margin-top: 17px;
        }

        .field label {
            display: block;
            font-size: 14px;
            font-weight: 700;
            color: #713b7d;
            margin-bottom: 8px;
        }

        .field input {
            width: 100%;
            padding: 14px 17px;
            border: 1px solid #ead5ed;
            border-radius: 13px;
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
            margin-top: 6px;
        }

        .register-button {
            width: 100%;
            padding: 15px;
            margin-top: 28px;
            border: none;
            border-radius: 13px;
            background: linear-gradient(90deg, #853d9a, #d94691);
            color: white;
            font-size: 16px;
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
            font-size: 14px;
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

        @media (max-width: 900px) {
            .register-card {
                grid-template-columns: 1fr 1.1fr;
            }

            .register-right {
                padding: 40px 30px;
            }

            .register-left {
                padding: 35px 25px;
            }
        }

        @media (max-width: 700px) {
            .register-wrapper {
                padding: 15px;
            }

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

            .register-left p {
                font-size: 14px;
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

                <h2 class="form-title">Buat Akun Baru</h2>

                <p class="form-description">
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
