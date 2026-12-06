
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Materi | SIPENA</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            margin: 0;
            background: #fff7fc;
            color: #493653;
        }

        .sidebar {
            width: 245px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            padding: 25px 17px;
            background: linear-gradient(180deg, #853d9a, #bd65a8);
            color: white;
            overflow-y: auto;
        }

        .brand {
            font-size: 25px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 5px;
        }

        .brand-desc {
            text-align: center;
            font-size: 11px;
            opacity: .85;
            margin-bottom: 35px;
        }

        .menu-title {
            font-size: 11px;
            opacity: .7;
            margin: 20px 12px 10px;
            text-transform: uppercase;
        }

        .menu a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 12px 13px;
            border-radius: 10px;
            margin-bottom: 6px;
            font-size: 14px;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: rgba(255,255,255,.22);
        }

        .logout-button {
            width: 100%;
            text-align: left;
            background: transparent;
            color: white;
            border: none;
            padding: 12px 13px;
            border-radius: 10px;
            font-size: 14px;
            cursor: pointer;
        }

        .logout-button:hover {
            background: rgba(255,255,255,.22);
        }

        .main {
            margin-left: 245px;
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
            margin: 0;
            color: #713b82;
        }

        .topbar p {
            margin: 5px 0 0;
            color: #a18ba8;
            font-size: 13px;
        }

        .user {
            background: white;
            padding: 11px 17px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #eaddec;
            font-size: 13px;
        }

        .banner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 28px;
            border-radius: 20px;
            color: white;
            background: linear-gradient(110deg, #a855a5, #e879a9);
            box-shadow: 0 8px 20px #ead0e8;
            margin-bottom: 23px;
        }

        .banner h1 {
            margin: 0 0 9px;
            font-size: 26px;
        }

        .banner p {
            margin: 0;
            font-size: 13px;
            opacity: .95;
        }

        .banner-art {
            font-size: 65px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 17px;
            margin-bottom: 23px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 15px #eee0f0;
            border: 1px solid #f7e8f5;
        }

        .stat-icon {
            font-size: 26px;
            margin-bottom: 9px;
        }

        .stat-card p {
            margin: 0 0 7px;
            font-size: 13px;
            color: #9b82a3;
        }

        .stat-card strong {
            font-size: 24px;
            color: #713b82;
        }

        .panel {
            background: white;
            padding: 25px;
            border-radius: 18px;
            box-shadow: 0 5px 20px #eaddec;
        }

        .panel h2 {
            color: #713b82;
            margin: 0 0 7px;
        }

        .description {
            color: #a18ba8;
            font-size: 13px;
            margin-bottom: 22px;
        }

        .filter {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 22px;
        }

        input, select {
            padding: 12px;
            border: 1px solid #e8cce9;
            border-radius: 10px;
            outline: none;
            background: #fffaff;
            color: #493653;
        }

        input:focus, select:focus {
            border-color: #c084c7;
            box-shadow: 0 0 0 3px #f8e7fa;
        }

        .filter input {
            flex: 1;
            min-width: 180px;
        }

        .filter select {
            min-width: 150px;
        }

        .btn {
            display: inline-block;
            padding: 11px 16px;
            border: none;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            transition: .2s;
        }

        .btn:hover {
            transform: translateY(-2px);
            opacity: .9;
        }

        .btn-search {
            background: #a855a5;
            color: white;
        }

        .btn-reset {
            background: #fce7f3;
            color: #be185d;
        }

        .btn-print {
            background: #7e3a91;
            color: white;
        }

        .btn-pdf {
            background: #dc477f;
            color: white;
        }

        .table-wrap {
            overflow-x: auto;
            border-radius: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            min-width: 750px;
        }

        th {
            background: #fdf2f8;
            color: #8b3f9e;
            text-align: left;
        }

        th, td {
            padding: 14px 12px;
            border-bottom: 1px solid #f1e9f3;
        }

        tbody tr:hover {
            background: #fff9fd;
        }

        .status-aktif {
            display: inline-block;
            background: #dcfce7;
            color: #15803d;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-nonaktif {
            display: inline-block;
            background: #fee2e2;
            color: #b91c1c;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #999;
        }

        .footer {
            text-align: center;
            color: #aa91b0;
            margin-top: 25px;
            font-size: 12px;
        }

        @media print {
            body {
                background: white;
            }

            .sidebar, .topbar, .filter, .footer {
                display: none !important;
            }

            .main {
                margin: 0;
                padding: 0;
            }

            .banner {
                background: white;
                color: black;
                box-shadow: none;
                border: 1px solid #ddd;
            }

            .banner-art {
                display: none;
            }

            .panel, .stat-card {
                box-shadow: none;
                border: 1px solid #ddd;
            }

            .stats {
                display: none;
            }
        }

        @media(max-width:850px) {
            .sidebar {
                width: 190px;
            }

            .main {
                margin-left: 190px;
                padding: 20px;
            }

            .stats {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width:600px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 15px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .banner {
                padding: 20px;
            }

            .banner h1 {
                font-size: 21px;
            }

            .banner-art {
                font-size: 40px;
            }

            .filter {
                flex-direction: column;
            }

            .filter input,
            .filter select,
            .filter button,
            .filter a {
                width: 100%;
                text-align: center;
            }

            .panel {
                padding: 17px;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <div class="brand">SIPENA.</div>
    <div class="brand-desc">Sistem Informasi Pembelajaran</div>

    <div class="menu">
        <div class="menu-title">Menu Utama</div>

        <a href="{{ route('dashboard') }}">🏠 Dashboard</a>
        <a href="{{ route('mata-pelajaran.index') }}">📘 Mata Pelajaran</a>
        <a href="{{ route('kategori.index') }}">🗂️ Kategori Materi</a>
        <a href="{{ route('materi.index') }}">📚 Data Materi</a>
        <a href="{{ route('laporan.index') }}" class="active">📊 Laporan Materi</a>

        @if(auth()->user()->role === 'admin')
            <div class="menu-title">Administrasi</div>
            <a href="{{ route('pengguna.index') }}">👥 Manajemen Pengguna</a>
        @endif

        <div class="menu-title">Akun</div>
        <a href="{{ route('profile.edit') }}">👤 Profile</a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-button">🚪 Logout</button>
        </form>
    </div>

</aside>

<main class="main">

    <div class="topbar">
        <div>
            <h2>Laporan Materi</h2>
            <p>Informasi dan rekapitulasi materi pembelajaran SIPENA</p>
        </div>

        <div class="user">
            👋 {{ auth()->user()->name }}
            ({{ ucfirst(auth()->user()->role) }})
        </div>
    </div>

    <div class="banner">
        <div>
            <h1>📊 Laporan Materi SIPENA</h1>
            <p>Sistem Informasi Pengelolaan Materi Pembelajaran</p>
            <p style="margin-top:10px;">
                Pantau dan lihat data materi pembelajaran dengan mudah.
            </p>
        </div>

        <div class="banner-art">📚🎓</div>
    </div>

    <!-- Statistik laporan -->
    <div class="stats">

        <div class="stat-card">
            <div class="stat-icon">📚</div>
            <p>Total Materi</p>
            <strong>{{ $totalMateri }}</strong>
        </div>

        <div class="stat-card">
            <div class="stat-icon">✅</div>
            <p>Materi Aktif</p>
            <strong>{{ $materiAktif }}</strong>
        </div>

        <div class="stat-card">
            <div class="stat-icon">⏸️</div>
            <p>Materi Nonaktif</p>
            <strong>{{ $materiNonaktif }}</strong>
        </div>

    </div>

    <div class="panel">

        <h2>📋 Data Laporan Materi</h2>

        <p class="description">
            Daftar materi pembelajaran yang tersimpan dalam sistem SIPENA.
        </p>

        <!-- Form pencarian dan filter -->
        <form action="{{ route('laporan.index') }}" method="GET" class="filter">

            <input
                type="text"
                name="search"
                placeholder="🔍 Cari judul materi..."
                value="{{ request('search') }}"
            >

            <select name="status">
                <option value="">Semua Status</option>

                <option value="aktif"
                    {{ request('status') == 'aktif' ? 'selected' : '' }}>
                    Aktif
                </option>

                <option value="nonaktif"
                    {{ request('status') == 'nonaktif' ? 'selected' : '' }}>
                    Nonaktif
                </option>
            </select>

            <button type="submit" class="btn btn-search">
                🔍 Cari
            </button>

            <a href="{{ route('laporan.index') }}" class="btn btn-reset">
                ↻ Reset
            </a>

            <button type="button" onclick="window.print()" class="btn btn-print">
                🖨️ Cetak Laporan
            </button>

            <a
                href="{{ route('laporan.pdf', request()->query()) }}"
                class="btn btn-pdf">
                📄 Download PDF
            </a>

        </form>

        <!-- Tabel laporan -->
        <div class="table-wrap">

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul Materi</th>
                        <th>Mata Pelajaran</th>
                        <th>Kategori</th>
                        <th>Pengunggah</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($laporan as $index => $materi)

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <strong>{{ $materi->judul }}</strong>
                            </td>

                            <td>
                                {{ $materi->mataPelajaran->nama ?? '-' }}
                            </td>

                            <td>
                                {{ $materi->kategori->nama ?? '-' }}
                            </td>

                            <td>
                                {{ $materi->user->name ?? '-' }}
                            </td>

                            <td>
                                @if($materi->status == 'aktif')
                                    <span class="status-aktif">Aktif</span>
                                @else
                                    <span class="status-nonaktif">Nonaktif</span>
                                @endif
                            </td>

                            <td>
                                {{ $materi->created_at?->format('d-m-Y') }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="empty">
                                📚 Belum ada data materi untuk dilaporkan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

        </div>

    </div>

    <div class="footer">
        © {{ date('Y') }} SIPENA - Sistem Informasi Pengelolaan Materi Pembelajaran
        <br>
        Belajar Lebih Mudah dengan SIPENA 💗
    </div>

</main>

</body>
</html>
