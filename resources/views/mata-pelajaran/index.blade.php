
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mata Pelajaran - SIPENA</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            margin: 0;
            background: #fff8fc;
            color: #49354f;
        }

        a {
            text-decoration: none;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            width: 255px;
            height: 100vh;
            overflow-y: auto;
            background: linear-gradient(180deg, #a855a5, #e879a9);
            padding: 28px 18px;
            color: white;
        }

        .brand {
            font-size: 30px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .sub {
            font-size: 11px;
            margin-top: 5px;
            color: #ffe5f3;
        }

        .school-icon {
            text-align: center;
            font-size: 48px;
            margin: 25px 0;
        }

        .menu-title {
            margin: 28px 10px 12px;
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
            margin-top: 35px;
            padding: 15px 10px;
            border-top: 1px solid rgba(255,255,255,.3);
            font-size: 13px;
        }

        .logout {
            width: 100%;
            margin-top: 12px;
            padding: 11px;
            border: none;
            border-radius: 10px;
            background: white;
            color: #be185d;
            font-weight: 700;
            cursor: pointer;
        }

        /* KONTEN */
        .main {
            margin-left: 255px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        h2 {
            color: #873d91;
            margin-bottom: 5px;
        }

        .muted {
            color: #a18da5;
            font-size: 13px;
        }

        .profile {
            background: white;
            padding: 12px 18px;
            border-radius: 14px;
            box-shadow: 0 4px 15px #f1dfed;
            font-size: 13px;
        }

        /* BANNER */
        .welcome-banner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            background: linear-gradient(110deg, #a855a5, #e879a9);
            color: white;
            padding: 25px 30px;
            border-radius: 20px;
            margin-top: 25px;
            box-shadow: 0 8px 20px rgba(190,80,160,.15);
        }

        .welcome-banner h3 {
            font-size: 21px;
            margin: 0 0 8px;
        }

        .welcome-banner p {
            font-size: 13px;
            line-height: 1.7;
            margin: 0;
        }

        .banner-icon {
            font-size: 55px;
            min-width: 90px;
            text-align: center;
        }

        /* PANEL */
        .panel {
            background: white;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 4px 18px #f1e4f1;
            margin-top: 25px;
            border: 1px solid #f8e8f3;
        }

        .panel-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .panel-head h3 {
            color: #873d91;
            margin: 0 0 7px;
            font-size: 19px;
        }

        /* TOMBOL */
        .btn {
            display: inline-block;
            border: 0;
            border-radius: 10px;
            padding: 11px 17px;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .primary {
            background: linear-gradient(100deg, #a855a5, #e879a9);
            color: white;
        }

        .edit {
            background: #f3e8ff;
            color: #7e22ce;
        }

        .delete {
            background: #fee2e2;
            color: #b91c1c;
        }

        /* PENCARIAN */
        .search {
            display: flex;
            gap: 9px;
            flex-wrap: wrap;
        }

        input {
            padding: 12px 14px;
            border: 1px solid #eaddec;
            border-radius: 10px;
            outline: none;
            min-width: 220px;
            background: #fffafd;
            font-size: 13px;
        }

        input:focus {
            border-color: #c084fc;
            box-shadow: 0 0 0 3px #fce7f3;
        }

        /* TABEL */
        .table-wrap {
            width: 100%;
            overflow-x: auto;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            min-width: 600px;
        }

        th {
            background: #fdf2f8;
            color: #873d91;
            text-align: left;
            font-weight: 700;
        }

        th, td {
            padding: 15px 12px;
            border-bottom: 1px solid #f1e9f3;
        }

        tbody tr:hover {
            background: #fffafd;
        }

        .code-badge {
            display: inline-block;
            background: #f3e8ff;
            color: #7e22ce;
            padding: 6px 11px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 11px;
        }

        .empty {
            text-align: center;
            color: #a18da5;
            padding: 30px;
        }

        .actions {
            display: flex;
            gap: 7px;
            align-items: center;
        }

        .alert {
            padding: 13px;
            border-radius: 10px;
            margin-top: 18px;
            font-size: 13px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .pagination {
            margin-top: 20px;
        }

        .pagination nav > div:first-child {
            display: none;
        }

        .pagination a,
        .pagination span {
            display: inline-block;
            padding: 7px 11px;
            border: 1px solid #eee;
            border-radius: 7px;
            text-decoration: none;
            color: #783b8b;
            margin: 2px;
        }

        .footer {
            text-align: center;
            color: #b4a5b8;
            font-size: 12px;
            margin-top: 25px;
        }

        /* RESPONSIVE */
        @media(max-width:750px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 18px;
            }

            .welcome-banner {
                align-items: flex-start;
                flex-direction: column;
            }

            .banner-icon {
                align-self: center;
            }

            .panel {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<aside class="sidebar">

    <div class="brand">SIPENA.</div>
    <div class="sub">Learning Management System</div>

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

    </nav>

    <div class="menu-title">PENGATURAN</div>

    <nav class="menu">

        <a href="{{ route('profile.edit') }}"
           class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">
            👤 Profil Pengguna
        </a>

        @if(auth()->user()->role === 'admin')
            <a href="{{ route('pengguna.index') }}"
               class="{{ request()->routeIs('pengguna.*') ? 'active' : '' }}">
                👥 Manajemen Pengguna
            </a>
        @endif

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
            <h2>📚 Data Mata Pelajaran</h2>

            <p class="muted">
                Kelola seluruh data mata pelajaran SIPENA.
            </p>
        </div>

        <div class="profile">
            👤 {{ auth()->user()->name }}<br>
            <small>{{ ucfirst(auth()->user()->role) }}</small>
        </div>

    </header>

    <!-- BANNER -->
    <section class="welcome-banner">

        <div>
            <h3>Selamat Datang di Kelas SIPENA! 🌸</h3>

            <p>
                Temukan dan kelola berbagai mata pelajaran.
                Semua informasi pembelajaran tersimpan rapi
                dalam satu tempat.
            </p>
        </div>

        <div class="banner-icon">
            📚✏️🎒
        </div>

    </section>

    <!-- PESAN -->
    @if(session('success'))
        <div class="alert success">
            🎉 {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- PANEL DATA -->
    <section class="panel">

        <div class="panel-head">

            <div>
                <h3>📖 Daftar Mata Pelajaran</h3>

                <p class="muted">
                    Data mata pelajaran yang tersimpan di database SIPENA.
                </p>
            </div>

            @if(auth()->user()->role === 'admin')
                <a href="{{ route('mata-pelajaran.create') }}"
                   class="btn primary">
                    + Tambah Mata Pelajaran
                </a>
            @endif

        </div>

        <!-- PENCARIAN -->
        <form action="{{ route('mata-pelajaran.index') }}"
              method="GET"
              class="search">

            <input
                type="text"
                name="search"
                placeholder="🔍 Cari kode atau nama mata pelajaran..."
                value="{{ request('search') }}"
            >

            <button type="submit" class="btn primary">
                Cari
            </button>

            <a href="{{ route('mata-pelajaran.index') }}"
               class="btn edit">
                Reset
            </a>

        </form>

        <!-- TABEL -->
        <div class="table-wrap">

            <table>

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode</th>
                        <th>Nama Mata Pelajaran</th>
                        <th>Deskripsi</th>

                        @if(auth()->user()->role === 'admin')
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>

                <tbody>

                    @forelse($mataPelajaran as $item)

                        <tr>

                            <td>
                                {{ $mataPelajaran->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <span class="code-badge">
                                    {{ $item->kode }}
                                </span>
                            </td>

                            <td>
                                <strong>{{ $item->nama }}</strong>
                            </td>

                            <td>
                                {{ $item->deskripsi ?: '-' }}
                            </td>

                            @if(auth()->user()->role === 'admin')
                                <td>

                                    <div class="actions">

                                        <a href="{{ route('mata-pelajaran.edit', $item->id) }}"
                                           class="btn edit">
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('mata-pelajaran.destroy', $item->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn delete">
                                                Hapus
                                            </button>

                                        </form>

                                    </div>

                                </td>
                            @endif

                        </tr>

                    @empty

                        <tr>
                            <td colspan="{{ auth()->user()->role === 'admin' ? 5 : 4 }}"
                                class="empty">

                                📚 Belum ada data mata pelajaran.
                                Silakan tambahkan data baru.

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- PAGINATION -->
        <div class="pagination">
            {{ $mataPelajaran->links() }}
        </div>

    </section>

    <div class="footer">
        © {{ date('Y') }} SIPENA. Sistem Informasi Pengelolaan Materi Pembelajaran. 📚
    </div>

</main>

</body>
</html>
