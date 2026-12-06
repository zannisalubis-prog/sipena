
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIPENA</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #fff1f8, #f1eaff, #fff8fc);
            min-height: 100vh;
        }

        .container {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px;
        }

        .login-card {
            display: grid;
            grid-template-columns: 1fr 1fr;
            width: 1000px;
            max-width: 100%;
            min-height: 590px;
            background: white;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(130, 70, 130, .15);
        }

        /* PANEL KIRI */
        .left-panel {
            position: relative;
            overflow: hidden;
            background: linear-gradient(145deg, #a855a5, #e879a9);
            color: white;
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .left-panel::before {
            content: "";
            position: absolute;
            width: 220px;
            height: 220px;
            background: rgba(255,255,255,.10);
            border-radius: 50%;
            top: -70px;
            right: -70px;
        }

        .left-panel::after {
            content: "";
            position: absolute;
            width: 160px;
            height: 160px;
            background: rgba(255,255,255,.10);
            border-radius: 50%;
            bottom: -50px;
            left: -50px;
        }

        .logo {
            font-size: 43px;
            font-weight: 800;
            letter-spacing: 2px;
            position: relative;
            z-index: 1;
        }

        .tagline {
            font-size: 12px;
            color: #ffe5f3;
            letter-spacing: 1px;
        }

        .left-panel h2 {
            font-size: 28px;
            line-height: 1.5;
            margin-top: 35px;
            position: relative;
            z-index: 1;
        }

        .left-panel p {
            line-height: 1.8;
            color: #fff0f8;
            font-size: 14px;
            position: relative;
            z-index: 1;
        }

        .school-illustration {
            position: relative;
            z-index: 1;
            margin-top: 25px;
            padding: 20px;
            border-radius: 22px;
            background: rgba(255,255,255,.16);
            border: 1px solid rgba(255,255,255,.25);
            text-align: center;
        }

        .school-illustration .school {
            font-size: 65px;
            margin-bottom: 8px;
        }

        .school-illustration .supplies {
            font-size: 32px;
            letter-spacing: 7px;
        }

        .school-illustration h3 {
            font-size: 15px;
            margin-top: 12px;
        }

        .motto {
            font-weight: 600;
            margin-top: 20px;
        }

        /* PANEL KANAN */
        .right-panel {
            padding: 55px 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .welcome-icon {
            font-size: 38px;
            margin-bottom: 12px;
        }

        .right-panel h2 {
            font-size: 29px;
            color: #873d91;
            margin: 0 0 8px;
        }

        .subtitle {
            color: #a18da5;
            margin-bottom: 30px;
            font-size: 14px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #604b65;
            font-weight: 600;
            font-size: 14px;
        }

        .form-group input {
            width: 100%;
            padding: 14px;
            border: 1px solid #ead9eb;
            border-radius: 12px;
            outline: none;
            font-size: 14px;
            background: #fffafd;
            transition: .2s;
        }

        .form-group input:focus {
            border-color: #d94691;
            box-shadow: 0 0 0 3px #fce7f3;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #806e84;
            font-size: 13px;
            margin-bottom: 22px;
            cursor: pointer;
        }

        .remember input {
            accent-color: #d94691;
            width: 16px;
            height: 16px;
        }

        .login-button {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(90deg, #a855a5, #e879a9);
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 18px rgba(190, 80, 160, .25);
        }

        .register {
            text-align: center;
            margin-top: 25px;
            font-size: 13px;
            color: #95849a;
        }

        .register a {
            color: #d94691;
            font-weight: bold;
            text-decoration: none;
        }

        .register a:hover {
            text-decoration: underline;
        }

        .error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
        }

        .status-message {
            color: #15803d;
            background: #dcfce7;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        @media(max-width: 700px) {
            .container {
                padding: 15px;
            }

            .login-card {
                grid-template-columns: 1fr;
            }

            .left-panel {
                padding: 30px;
                text-align: center;
            }

            .left-panel h2 {
                font-size: 23px;
                margin-top: 20px;
            }

            .school-illustration .school {
                font-size: 48px;
            }

            .right-panel {
                padding: 35px 25px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="login-card">

        <!-- PANEL SEKOLAH -->
        <div class="left-panel">

            <div class="logo">SIPENA.</div>

            <div class="tagline">
                LEARNING MANAGEMENT SYSTEM
            </div>

            <h2>
                Selamat Datang di Ruang Belajar Digital! 🌸
            </h2>

            <p>
                Sistem Informasi Pengelolaan Materi Pembelajaran.
                Kelola materi, temukan pengetahuan, dan ciptakan
                pengalaman belajar yang lebih mudah dan menyenangkan.
            </p>

            <div class="school-illustration">

                <div class="school">🏫</div>

                <div class="supplies">
                    📚 ✏️ 🎒
                </div>

                <h3>Tempat Belajar dan Berbagi Ilmu</h3>

            </div>

            <p class="motto">
                ✨ Belajar Lebih Mudah, Mengajar Lebih Terarah.
            </p>

        </div>

        <!-- PANEL LOGIN -->
        <div class="right-panel">

            <div class="welcome-icon">👩‍🎓</div>

            <h2>Halo, Selamat Datang!</h2>

            <p class="subtitle">
                Silakan masuk menggunakan akun Anda
                untuk mengakses sistem SIPENA.
            </p>

            @if(session('status'))
                <div class="status-message">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">

                    <label for="email">
                        📧 Alamat Email
                    </label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email Anda"
                        required
                        autofocus
                        autocomplete="username"
                    >

                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>

                <div class="form-group">

                    <label for="password">
                        🔒 Password
                    </label>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="Masukkan password"
                        required
                        autocomplete="current-password"
                    >

                    @error('password')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>

                <label class="remember">
                    <input type="checkbox" name="remember" value="1">
                    Ingat saya
                </label>

                <button type="submit" class="login-button">
                    LOGIN SEKARANG →
                </button>

            </form>

            <div class="register">
                Belum memiliki akun?
                <a href="{{ route('register') }}">Daftar Sekarang</a>
            </div>

        </div>

    </div>

</div>

</body>
</html>
