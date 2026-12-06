
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - SIPENA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #fff7fc;
            color: #49364f;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 18px;
            box-sizing: border-box;
            background: linear-gradient(180deg, #853d9a, #d94691);
            color: white;
        }

        .brand {
            font-size: 27px;
            font-weight: 800;
        }

        .brand-sub {
            font-size: 12px;
            opacity: .85;
            margin-bottom: 35px;
        }

        .menu-title {
            font-size: 11px;
            opacity: .7;
            margin: 22px 12px 10px;
        }

        .menu a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 12px;
            margin-bottom: 7px;
            font-size: 14px;
        }

        .menu a:hover,
        .menu a.active {
            background: rgba(255,255,255,.23);
        }

        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .topbar h1 {
            color: #853d9a;
            font-size: 25px;
            font-weight: 800;
            margin: 0;
        }

        .user-pill {
            background: white;
            border: 1px solid #f2d8ee;
            border-radius: 30px;
            padding: 10px 16px;
            font-size: 13px;
            color: #853d9a;
        }

        .hero {
            background: linear-gradient(110deg, #f9d9ed, #e8dafa);
            border-radius: 22px;
            padding: 27px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .hero h2 {
            color: #71337f;
            font-size: 23px;
            font-weight: 800;
            margin: 0 0 8px;
        }

        .hero p {
            color: #705b78;
            font-size: 14px;
            margin: 0;
        }

        .hero-art {
            font-size: 55px;
        }

        .profile-card {
            background: white;
            border: 1px solid #f1dced;
            border-radius: 20px;
            padding: 24px;
            margin-bottom: 22px;
            box-shadow: 0 5px 18px rgba(115, 57, 120, .05);
        }

        .profile-card h3 {
            color: #71337f;
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .profile-card p {
            color: #927c98;
            font-size: 13px;
        }

        .profile-card input {
            border-color: #e8cde4 !important;
            border-radius: 10px !important;
        }

        .profile-card input:focus {
            border-color: #d94691 !important;
            --tw-ring-color: #d94691 !important;
        }

        .profile-card button {
            border-radius: 10px !important;
        }

        .profile-card label {
            color: #71337f;
        }

        @media(max-width: 600px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .main {
                margin-left: 0;
                padding: 16px;
            }

            .hero-art {
                display: none;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">SIPENA.</div>
    <div class="brand-sub">Sistem Informasi Pengelolaan Materi</div>

    <nav class="menu">
        <div class="menu-title">MENU UTAMA</div>
        <a href="{{ route('dashboard') }}">🏠 Dashboard</a>
        <a href="{{ route('mata-pelajaran.index') }}">📚 Mata Pelajaran</a>
        <a href="{{ route('kategori.index') }}">🗂️ Kategori Materi</a>
        <a href="{{ route('materi.index') }}">📖 Data Materi</a>
        <a href="{{ route('laporan.index') }}">📊 Laporan Materi</a>

        @if(auth()->user()->role === 'admin')
            <div class="menu-title">PENGELOLAAN</div>
            <a href="{{ route('pengguna.index') }}">👥 Manajemen Pengguna</a>
        @endif

        <a href="{{ route('profile.edit') }}" class="active">⚙️ Profile</a>

        <div class="menu-title">AKUN</div>
        <a href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            🚪 Logout
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
            @csrf
        </form>
    </nav>
</aside>

<main class="main">

    <div class="topbar">
        <h1>Pengaturan Profile ⚙️</h1>
        <div class="user-pill">👤 {{ auth()->user()->name }}</div>
    </div>

    <section class="hero">
        <div>
            <h2>Profile Pengguna SIPENA 🌸</h2>
            <p>Kelola informasi akun, keamanan password, dan pengaturan akun Anda.</p>
        </div>
        <div class="hero-art">👩‍🎓 📚</div>
    </section>

    <section class="profile-card">
        <h3>👤 Informasi Profil</h3>
        <p>Perbarui nama dan alamat email akun SIPENA Anda.</p>

        <div class="mt-5">
            @include('profile.partials.update-profile-information-form')
        </div>
    </section>

    <section class="profile-card">
        <h3>🔐 Keamanan Password</h3>
        <p>Ganti password secara berkala untuk menjaga keamanan akun.</p>

        <div class="mt-5">
            @include('profile.partials.update-password-form')
        </div>
    </section>

    <section class="profile-card">
        <h3>⚠️ Hapus Akun</h3>
        <p>Bagian ini digunakan jika Anda ingin menghapus akun SIPENA secara permanen.</p>

        <div class="mt-5">
            @include('profile.partials.delete-user-form')
        </div>
    </section>

</main>

</body>
</html>
