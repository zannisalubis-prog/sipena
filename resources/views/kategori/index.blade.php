
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori Materi - SIPENA</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            margin: 0;
            background: #faf7fc;
            color: #392c43;
        }

        .sidebar {
            position: fixed;
            width: 245px;
            height: 100vh;
            background: linear-gradient(180deg, #853d9a, #d94691);
            padding: 28px 18px;
            color: white;
        }

        .brand {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .sub {
            font-size: 11px;
            margin-top: 5px;
        }

        .menu-title {
            margin: 35px 10px 12px;
            font-size: 11px;
            color: #f5c8ed;
        }

        .menu a {
            display: block;
            padding: 13px;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            margin-bottom: 7px;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: rgba(255,255,255,.22);
        }

        .main {
            margin-left: 245px;
            padding: 35px;
        }

        .welcome {
            background: linear-gradient(110deg, #fce7f3, #ede9fe);
            padding: 25px 30px;
            border-radius: 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .welcome h2 {
            color: #632c78;
            margin: 0 0 8px;
        }

        .muted {
            color: #91869a;
            font-size: 13px;
            margin: 0;
        }

        .welcome-icon {
            font-size: 48px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 15px #eee4f0;
            border: 1px solid #f5e8f5;
        }

        .stat-icon {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .stat-card h3 {
            margin: 0;
            color: #713486;
            font-size: 25px;
        }

        .stat-card p {
            color: #999;
            font-size: 13px;
            margin: 5px 0 0;
        }

        .panel {
            background: white;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 4px 18px #eee4f0;
            border: 1px solid #f5e8f5;
        }

        .panel-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 22px;
        }

        .panel-heading h3 {
            color: #713486;
            margin: 0 0 6px;
        }

        .btn {
            display: inline-block;
            padding: 11px 17px;
            border: none;
            border-radius: 9px;
            text-decoration: none;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
        }

        .primary {
            background: linear-gradient(100deg, #9d4edd, #d94691);
            color: white;
        }

        .search-form {
            display: flex;
            gap: 10px;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }

        .search-form input {
            flex: 1;
            min-width: 180px;
            padding: 12px 15px;
            border: 1px solid #eaddec;
            border-radius: 9px;
            outline: none;
            font-size: 14px;
        }

        .search-form input:focus {
            border-color: #c084fc;
        }

        .search-btn {
            background: #853d9a;
            color: white;
        }

        .reset-btn {
            background: #f3e8ff;
            color: #7e22ce;
        }

        .table-wrapper {
            overflow-x: auto;
            border: 1px solid #f0e3f2;
            border-radius: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        thead {
            background: linear-gradient(100deg, #fce7f3, #ede9fe);
            color: #632c78;
        }

        th, td {
            padding: 16px;
            text-align: left;
            font-size: 13px;
        }

        th {
            font-weight: 700;
        }

        tbody tr {
            border-bottom: 1px solid #f4eaf5;
        }

        tbody tr:hover {
            background: #fff7fc;
        }

        .category-name {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
            color: #713486;
        }

        .folder {
            background: #f3e8ff;
            padding: 9px;
            border-radius: 10px;
            font-size: 20px;
        }

        .edit-btn {
            background: #f3e8ff;
            color: #7e22ce;
            margin-right: 5px;
        }

        .delete-btn {
            background: #fee2e2;
            color: #dc2626;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
            padding: 13px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
        }

        .error {
            background: #fee2e2;
            color: #b91c1c;
            padding: 13px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
        }

        .empty {
            text-align: center;
            padding: 40px;
            color: #999;
        }

        .empty-icon {
            font-size: 45px;
            margin-bottom: 10px;
        }

        .pagination {
            margin-top: 22px;
        }

        .footer {
            text-align: center;
            color: #a78bb2;
            font-size: 12px;
            margin-top: 28px;
        }

        @media(max-width: 750px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 18px;
            }

            .welcome {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">SIPENA.</div>
    <div class="sub">Learning Management System</div>

    <div class="menu-title">MENU UTAMA</div>

    <nav class="menu">
        <a href="{{ route('dashboard') }}">🏠 Dashboard</a>
        <a href="{{ route('mata-pelajaran.index') }}">📚 Mata Pelajaran</a>
        <a href="{{ route('kategori.index') }}" class="active">📁 Kategori Materi</a>
        <a href="{{ route('materi.index') }}">📖 Data Materi</a>
        <a href="{{ route('laporan.index') }}">📊 Laporan Materi</a>
        <a href="{{ route('profile.edit') }}">👤 Profil</a>
    </nav>
</aside>

<main class="main">

    <section class="welcome">
        <div>
            <h2>Halo, Selamat Datang di Kategori Materi! 🌸</h2>
            <p class="muted">
                Kelola dan kelompokkan materi pembelajaran agar lebih mudah ditemukan dan dipelajari.
            </p>
        </div>

        <div class="welcome-icon">📚📁✏️</div>
    </section>

    @if(session('success'))
        <div class="success">
            🎉 {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="error">
            <ul style="margin:0; padding-left:20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="stats">
        <div class="stat-card">
            <div class="stat-icon">📁</div>
            <h3>{{ $kategori->total() }}</h3>
            <p>Total Kategori Materi</p>
        </div>

        <div class="stat-card">
            <div class="stat-icon">🔍</div>
            <h3>{{ $kategori->count() }}</h3>
            <p>Kategori Ditampilkan</p>
        </div>

        <div class="stat-card">
            <div class="stat-icon">🌷</div>
            <h3>{{ auth()->user()->role === 'admin' ? 'Admin' : 'Pengguna' }}</h3>
            <p>Status Akun</p>
        </div>
    </section>

    <section class="panel">

        <div class="panel-heading">
            <div>
                <h3>📖 Daftar Kategori Materi</h3>
                <p class="muted">Data kategori yang tersimpan di database SIPENA.</p>
            </div>

            @if(auth()->user()->role === 'admin')
                <a href="{{ route('kategori.create') }}" class="btn primary">
                    + Tambah Kategori
                </a>
            @endif
        </div>

        <form action="{{ route('kategori.index') }}" method="GET" class="search-form">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="🔍 Cari nama kategori..."
            >

            <button type="submit" class="btn search-btn">
                Cari
            </button>

            <a href="{{ route('kategori.index') }}" class="btn reset-btn">
                Reset
            </a>

        </form>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>

                        @if(auth()->user()->role === 'admin')
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @forelse($kategori as $item)

                        <tr>
                            <td>
                                {{ $loop->iteration + ($kategori->currentPage()-1)*$kategori->perPage() }}
                            </td>

                            <td>
                                <div class="category-name">
                                    <span class="folder">📁</span>
                                    {{ $item->nama }}
                                </div>
                            </td>

                            <td>
                                {{ $item->deskripsi ?: '-' }}
                            </td>

                            @if(auth()->user()->role === 'admin')
                                <td style="white-space:nowrap;">

                                    <a href="{{ route('kategori.edit', $item->id) }}"
                                       class="btn edit-btn">
                                        ✏️ Edit
                                    </a>

                                    <form
                                        action="{{ route('kategori.destroy', $item->id) }}"
                                        method="POST"
                                        style="display:inline;"
                                        onsubmit="return confirm('Yakin ingin menghapus kategori ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn delete-btn">
                                            🗑️ Hapus
                                        </button>
                                    </form>

                                </td>
                            @endif
                        </tr>

                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->role === 'admin' ? 4 : 3 }}">
                                <div class="empty">
                                    <div class="empty-icon">📚</div>
                                    <strong>Belum ada data kategori.</strong>
                                    <p>Silakan tambahkan kategori materi baru.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $kategori->appends(request()->query())->links() }}
        </div>

    </section>

    <div class="footer">
        © {{ date('Y') }} SIPENA. Belajar Lebih Mudah, Mengajar Lebih Terarah. 📚
    </div>

</main>

</body>
</html>
