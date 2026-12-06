
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard SIPENA</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: #fff8fc;
            color: #49354f;
        }

        a {
            text-decoration: none;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 255px;
            flex-shrink: 0;
            background: linear-gradient(180deg, #a855a5, #e879a9);
            color: white;
            padding: 28px 18px;
        }

        .brand {
            font-size: 30px;
            font-weight: 800;
            letter-spacing: 2px;
            padding: 5px 12px;
        }

        .brand-sub {
            font-size: 11px;
            padding: 0 12px;
            color: #ffe5f3;
        }

        .school-icon {
            text-align: center;
            font-size: 48px;
            margin: 25px 0 15px;
        }

        .menu-title {
            margin: 28px 12px 13px;
            font-size: 11px;
            color: #ffe0f0;
            letter-spacing: 1px;
        }

        .menu a {
            display: block;
            padding: 13px;
            color: white;
            border-radius: 12px;
            margin-bottom: 7px;
            font-size: 14px;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: rgba(255,255,255,.25);
            transform: translateX(4px);
        }

        .sidebar-bottom {
            margin-top: 40px;
            padding: 15px 12px;
            border-top: 1px solid rgba(255,255,255,.3);
            font-size: 13px;
        }

        .logout {
            margin-top: 12px;
            width: 100%;
            border: none;
            background: white;
            color: #be185d;
            padding: 11px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 700;
        }

        .logout:hover {
            background: #ffe4f1;
        }

        /* KONTEN */
        .main {
            flex: 1;
            min-width: 0;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .topbar h2 {
            color: #873d91;
            font-size: 25px;
        }

        .welcome {
            color: #a18da5;
            font-size: 13px;
            margin-top: 6px;
        }

        .profile {
            background: white;
            padding: 12px 18px;
            border-radius: 15px;
            box-shadow: 0 4px 15px #f1dfed;
            font-size: 13px;
        }

        /* BANNER SEKOLAH */
        .banner {
            position: relative;
            overflow: hidden;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            background: linear-gradient(110deg, #a855a5, #e879a9);
            padding: 35px;
            border-radius: 23px;
            color: white;
            margin-bottom: 28px;
            box-shadow: 0 9px 24px rgba(190, 80, 160, .18);
        }

        .banner::after {
            content: "✦";
            position: absolute;
            right: 35%;
            top: 15px;
            font-size: 35px;
            color: rgba(255,255,255,.4);
        }

        .banner-text {
            position: relative;
            z-index: 1;
            max-width: 650px;
        }

        .banner h2 {
            font-size: 27px;
            margin-bottom: 12px;
        }

        .banner p {
            font-size: 14px;
            line-height: 1.8;
        }

        .banner-illustration {
            min-width: 190px;
            text-align: center;
            background: rgba(255,255,255,.17);
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 25px;
            padding: 18px;
        }

        .banner-illustration .children {
            font-size: 58px;
            margin-bottom: 8px;
        }

        .banner-illustration .books {
            font-size: 30px;
        }

        .banner-illustration p {
            font-size: 12px;
            font-weight: 600;
            margin-top: 8px;
        }

        /* STATISTIK */
        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 22px;
            border-radius: 19px;
            box-shadow: 0 4px 18px #f1e4f1;
            border: 1px solid #f7e5f2;
            transition: .2s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 9px 22px #ead9eb;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            background: #fce7f3;
            font-size: 25px;
            margin-bottom: 15px;
        }

        .stat-card:nth-child(2) .stat-icon {
            background: #f3e8ff;
        }

        .stat-card:nth-child(3) .stat-icon {
            background: #fce7f3;
        }

        .stat-card:nth-child(4) .stat-icon {
            background: #e9e5ff;
        }

        .stat-card h3 {
            font-size: 29px;
            color: #873d91;
        }

        .stat-card p {
            font-size: 13px;
            color: #a18da5;
            margin-top: 6px;
        }

        /* MENU PENGELOLAAN */
        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 17px;
        }

        .section-heading h3 {
            color: #873d91;
            font-size: 20px;
        }

        .menu-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 30px;
        }

        .menu-card {
            display: block;
            background: white;
            padding: 23px;
            border-radius: 19px;
            box-shadow: 0 4px 18px #f1e4f1;
            border: 1px solid #f5e7f4;
            transition: .2s;
            color: #49354f;
        }

        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 9px 22px #ead9eb;
        }

        .menu-card .icon {
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fce7f3;
            border-radius: 16px;
            font-size: 29px;
            margin-bottom: 14px;
        }

        .menu-card:nth-child(2) .icon {
            background: #f3e8ff;
        }

        .menu-card:nth-child(3) .icon {
            background: #e9e5ff;
        }

        .menu-card h4 {
            color: #873d91;
            margin-bottom: 8px;
            font-size: 15px;
        }

        .menu-card p {
            color: #a18da5;
            font-size: 12px;
            line-height: 1.7;
        }

        .menu-card .arrow {
            display: block;
            margin-top: 14px;
            color: #d94691;
            font-size: 12px;
            font-weight: 700;
        }

        /* PANEL */
        .content-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 20px;
        }

        .panel {
            background: white;
            padding: 23px;
            border-radius: 19px;
            box-shadow: 0 4px 18px #f1e4f1;
            margin-bottom: 22px;
            min-width: 0;
        }

        .panel h3 {
            color: #873d91;
            font-size: 17px;
            margin-bottom: 20px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        th {
            text-align: left;
            color: #873d91;
            padding: 13px 9px;
            background: #fdf2f8;
        }

        td {
            padding: 13px 9px;
            border-bottom: 1px solid #f1e9f3;
        }

        .empty {
            text-align: center;
            color: #a18da5;
            padding: 25px;
        }

        .status {
            display: inline-block;
            background: #dcfce7;
            color: #15803d;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
        }

        /* GRAFIK */
        .chart-area {
            display: flex;
            height: 160px;
            align-items: end;
            justify-content: space-around;
            border-bottom: 1px solid #eee;
        }

        .bar-wrap {
            display: flex;
            flex-direction: column;
            align-items: center;
            height: 100%;
            justify-content: end;
            gap: 8px;
            flex: 1;
        }

        .bar {
            width: 35px;
            min-height: 5px;
            background: linear-gradient(180deg, #c084fc, #db2777);
            border-radius: 8px 8px 0 0;
        }

        .bar-label {
            font-size: 11px;
            color: #a18da5;
        }

        /* AKTIVITAS */
        .activity-item {
            padding: 14px 0;
            border-bottom: 1px solid #f1e9f3;
            font-size: 13px;
        }

        .activity-item strong {
            color: #873d91;
        }

        .activity-description {
            color: #873d91;
            margin-top: 7px;
            font-weight: 600;
        }

        .activity-detail {
            color: #a18da5;
            margin-top: 5px;
            line-height: 1.6;
        }

        .activity-item small {
            display: block;
            color: #b4a5b8;
            margin-top: 7px;
        }

        .activity-empty {
            text-align: center;
            color: #a18da5;
            padding: 25px 10px;
            line-height: 1.8;
        }

        .footer {
            text-align: center;
            color: #b4a5b8;
            font-size: 12px;
            margin-top: 25px;
        }

        /* RESPONSIVE */
        @media(max-width: 1050px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .menu-cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 750px) {
            .layout {
                display: block;
            }

            .sidebar {
                width: 100%;
            }

            .main {
                padding: 18px;
            }

            .content-grid {
                grid-template-columns: 1fr;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .banner {
                flex-direction: column;
                align-items: flex-start;
            }

            .banner-illustration {
                width: 100%;
            }

            .menu-cards {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 450px) {
            .stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">SIPENA.</div>

        <div class="brand-sub">
            Learning Management System
        </div>

        <div class="school-icon">🏫</div>

        <div class="menu-title">MENU UTAMA</div>

        <nav class="menu">

            <a href="{{ route('dashboard') }}"
               class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                🏠 Dashboard
            </a>

            <a href="{{ route('mata-pelajaran.index') }}"
               class="{{ request()->routeIs('mata-pelajaran.*') ? 'active' : '' }}">
                📚 Mata Pelajaran
            </a>

            <a href="{{ route('kategori.index') }}"
               class="{{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                📁 Kategori Materi
            </a>

            <a href="{{ route('materi.index') }}"
               class="{{ request()->routeIs('materi.*') ? 'active' : '' }}">
                📖 Data Materi
            </a>

            <a href="{{ route('laporan.index') }}"
               class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                📊 Laporan Materi
            </a>

            <div class="menu-title">PENGATURAN</div>

            @if(auth()->user()->role === 'admin')
                <a href="{{ route('pengguna.index') }}"
                   class="{{ request()->routeIs('pengguna.*') ? 'active' : '' }}">
                    👥 Manajemen Pengguna
                </a>
            @endif

            <a href="{{ route('profile.edit') }}"
               class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">
                👤 Profil Pengguna
            </a>

        </nav>

        <div class="sidebar-bottom">
            Login sebagai:
            <strong>{{ auth()->user()->name }}</strong>

            <br><br>
            Role:
            <strong>{{ ucfirst(auth()->user()->role) }}</strong>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="logout" type="submit">
                    🚪 Logout
                </button>
            </form>
        </div>

    </aside>

    <!-- KONTEN UTAMA -->
    <main class="main">

        <header class="topbar">
            <div>
                <h2>Dashboard SIPENA</h2>
                <p class="welcome">
                    Selamat datang di ruang belajar digital SIPENA.
                </p>
            </div>

            <div class="profile">
                👤 {{ auth()->user()->name }}
                ({{ ucfirst(auth()->user()->role) }})
            </div>
        </header>

        <!-- BANNER -->
        <section class="banner">

            <div class="banner-text">
                <h2>Halo, Selamat Datang! 🌸</h2>

                <p>
                    Selamat datang di SIPENA, tempat pengelolaan materi
                    pembelajaran secara digital. Mari belajar, berbagi ilmu,
                    dan menjelajahi pengetahuan dengan lebih mudah!
                </p>
            </div>

            <div class="banner-illustration">
                <div class="children">👩‍🎓👨‍🎓</div>
                <div class="books">📚 ✏️ 🎒</div>
                <p>Semangat Belajar!</p>
            </div>

        </section>

        <!-- STATISTIK -->
        <section class="stats">

            <div class="stat-card">
                <div class="stat-icon">📚</div>
                <h3>{{ $totalMapel }}</h3>
                <p>Total Mata Pelajaran</p>
            </div>

            <div class="stat-card">
                <div class="stat-icon">📁</div>
                <h3>{{ $totalKategori }}</h3>
                <p>Total Kategori</p>
            </div>

            <div class="stat-card">
                <div class="stat-icon">📖</div>
                <h3>{{ $totalMateri }}</h3>
                <p>Total Materi</p>
            </div>

            <div class="stat-card">
                <div class="stat-icon">👥</div>
                <h3>{{ $totalPengguna }}</h3>
                <p>Total Pengguna</p>
            </div>

        </section>

        <!-- MENU PENGELOLAAN -->
        <section>

            <div class="section-heading">
                <h3>🎀 Menu Pengelolaan</h3>
            </div>

            <div class="menu-cards">

                <a href="{{ route('mata-pelajaran.index') }}" class="menu-card">
                    <div class="icon">📚</div>
                    <h4>Mata Pelajaran</h4>
                    <p>Kelola seluruh data mata pelajaran pembelajaran.</p>
                    <span class="arrow">Buka Menu →</span>
                </a>

                <a href="{{ route('kategori.index') }}" class="menu-card">
                    <div class="icon">📁</div>
                    <h4>Kategori Materi</h4>
                    <p>Atur dan kelompokkan kategori materi pembelajaran.</p>
                    <span class="arrow">Buka Menu →</span>
                </a>

                <a href="{{ route('materi.index') }}" class="menu-card">
                    <div class="icon">📖</div>
                    <h4>Data Materi</h4>
                    <p>Kelola, unggah, dan akses materi pembelajaran.</p>
                    <span class="arrow">Buka Menu →</span>
                </a>

                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('pengguna.index') }}" class="menu-card">
                        <div class="icon">👥</div>
                        <h4>Manajemen Pengguna</h4>
                        <p>
                            Kelola akun pengguna, data pengguna,
                            serta hak akses Admin dan Pengguna.
                        </p>
                        <span class="arrow">Buka Menu →</span>
                    </a>
                @endif

                <a href="{{ route('laporan.index') }}" class="menu-card">
                    <div class="icon">📊</div>
                    <h4>Laporan Materi</h4>
                    <p>Lihat dan cetak laporan data materi pembelajaran.</p>
                    <span class="arrow">Buka Menu →</span>
                </a>

            </div>

        </section>

        <!-- KONTEN DASHBOARD -->
        <section class="content-grid">

            <div>

                <!-- MATERI TERBARU -->
                <div class="panel">

                    <h3>📖 Materi Terbaru</h3>

                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Judul Materi</th>
                                    <th>Mata Pelajaran</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($materiTerbaru as $materi)
                                    <tr>
                                        <td>{{ $materi->judul }}</td>
                                        <td>
                                            {{ $materi->mataPelajaran->nama ?? '-' }}
                                        </td>
                                        <td>
                                            <span class="status">
                                                {{ ucfirst($materi->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="empty">
                                            Belum ada materi pembelajaran.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>

                <!-- GRAFIK -->
                <div class="panel">

                    <h3>📊 Statistik Data</h3>

                    <div class="chart-area">

                        @foreach([
                            ['label' => 'Mapel', 'value' => $totalMapel, 'scale' => 10],
                            ['label' => 'Kategori', 'value' => $totalKategori, 'scale' => 10],
                            ['label' => 'Materi', 'value' => $totalMateri, 'scale' => 5],
                            ['label' => 'Pengguna', 'value' => $totalPengguna, 'scale' => 10]
                        ] as $item)

                            <div class="bar-wrap">
                                <div class="bar"
                                     style="height: {{ min(100, max(5, $item['value'] * $item['scale'])) }}%">
                                </div>

                                <span class="bar-label">
                                    {{ $item['label'] }}
                                </span>
                            </div>

                        @endforeach

                    </div>

                </div>

            </div>

            <!-- AKTIVITAS TERBARU -->
            <div class="panel">

                <h3>🔔 Aktivitas Terbaru</h3>

                @forelse($aktivitasTerbaru as $aktivitas)

                    <div class="activity-item">

                        <strong>
                            👤 {{ $aktivitas->user->name ?? 'Pengguna' }}
                        </strong>

                        <div class="activity-description">
                            {{ $aktivitas->aktivitas }}
                        </div>

                        @if($aktivitas->keterangan)
                            <p class="activity-detail">
                                {{ $aktivitas->keterangan }}
                            </p>
                        @endif

                        <small>
                            🕒 {{ $aktivitas->created_at->format('d-m-Y H:i') }}
                            ({{ $aktivitas->created_at->diffForHumans() }})
                        </small>

                    </div>

                @empty

                    <div class="activity-empty">
                        📚 Belum ada aktivitas pengguna.
                        <br>
                        Aktivitas yang dilakukan akan muncul di sini.
                    </div>

                @endforelse

            </div>

        </section>

        <div class="footer">
            © {{ date('Y') }} SIPENA.
            Sistem Informasi Pengelolaan Materi Pembelajaran.
            📚
        </div>

    </main>

</div>

</body>
</html>
