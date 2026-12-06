
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Materi SIPENA</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            margin: 0;
            padding: 30px;
            background: linear-gradient(135deg, #fff7fb, #f5efff);
            color: #493653;
        }

        .container {
            max-width: 1250px;
            margin: auto;
        }

        .btn {
            display: inline-block;
            padding: 11px 17px;
            border: none;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
            font-size: 13px;
        }

        .btn:hover {
            transform: translateY(-2px);
            opacity: .9;
        }

        .btn-back {
            background: #fce7f3;
            color: #be185d;
            margin-bottom: 18px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            background: linear-gradient(110deg, #a855a5, #e879a9);
            padding: 30px;
            border-radius: 20px;
            color: white;
            margin-bottom: 22px;
            box-shadow: 0 8px 20px #e8c9e8;
        }

        .header h1 {
            margin: 0 0 10px;
            font-size: 27px;
        }

        .header p {
            margin: 0;
            opacity: .95;
        }

        .header-art {
            font-size: 75px;
            padding-right: 15px;
        }

        .user-info {
            background: white;
            padding: 16px 20px;
            border-radius: 13px;
            margin-bottom: 22px;
            color: #713b82;
            box-shadow: 0 4px 15px #eee0f0;
        }

        .welcome {
            background: linear-gradient(110deg, #fce7f3, #f3e8ff);
            border-radius: 17px;
            padding: 22px;
            margin-bottom: 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .welcome h2 {
            color: #853d9a;
            margin: 0 0 8px;
        }

        .welcome p {
            color: #806b89;
            margin: 0;
            font-size: 14px;
        }

        .welcome-art {
            font-size: 48px;
        }

        .section-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .section-title h2 {
            color: #713b82;
            margin: 0 0 5px;
        }

        .section-title p {
            margin: 0;
            color: #999;
            font-size: 13px;
        }

        .btn-add {
            background: linear-gradient(110deg, #a855a5, #d94691);
            color: white;
            padding: 13px 20px;
        }

        .panel {
            background: white;
            padding: 25px;
            border-radius: 18px;
            box-shadow: 0 5px 20px #eaddec;
            margin-bottom: 22px;
        }

        .panel h3 {
            margin-top: 0;
            color: #713b82;
        }

        .filter {
            display: grid;
            grid-template-columns: 1.3fr 1fr 1fr 1fr;
            gap: 14px;
        }

        .field label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #684d73;
            margin-bottom: 8px;
        }

        input, select {
            width: 100%;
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

        .filter-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 18px;
        }

        .btn-search {
            background: #a855a5;
            color: white;
        }

        .btn-reset {
            background: #fce7f3;
            color: #be185d;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 22px;
        }

        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 4px 15px #eee0f0;
        }

        .stat-icon {
            width: 52px;
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 13px;
            background: #fce7f3;
            font-size: 26px;
        }

        .stat-card p {
            margin: 0 0 5px;
            color: #999;
            font-size: 13px;
        }

        .stat-card strong {
            color: #713b82;
            font-size: 21px;
        }

        .table-panel {
            background: white;
            border-radius: 18px;
            box-shadow: 0 5px 20px #eaddec;
            overflow: hidden;
        }

        .table-heading {
            background: linear-gradient(110deg, #fce7f3, #f3e8ff);
            padding: 19px 23px;
        }

        .table-heading h3 {
            margin: 0;
            color: #713b82;
        }

        .table-wrap {
            overflow-x: auto;
            padding: 10px 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
            font-size: 13px;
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

        .category {
            display: inline-block;
            background: #f3e8ff;
            color: #7e3a91;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-aktif {
            display: inline-block;
            background: #dcfce7;
            color: #15803d;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-nonaktif {
            display: inline-block;
            background: #fee2e2;
            color: #b91c1c;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .action-links {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 9px;
        }

        .link-detail {
            color: #7e3a91;
            text-decoration: none;
            font-weight: 600;
        }

        .link-download {
            display: inline-block;
            background: #fce7f3;
            color: #be185d;
            padding: 7px 10px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 12px;
        }

        .link-edit {
            color: #7e3a91;
            text-decoration: none;
            font-weight: 600;
        }

        .btn-delete {
            border: none;
            background: #fee2e2;
            color: #b91c1c;
            padding: 7px 10px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #999;
        }

        .pagination {
            padding: 20px;
        }

        .pagination nav {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .pagination nav div {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
        }

        .pagination a, .pagination span {
            display: inline-block;
            padding: 8px 12px;
            border-radius: 8px;
            background: #fce7f3;
            color: #853d9a;
            text-decoration: none;
            font-size: 13px;
        }

        .pagination [aria-current="page"] span {
            background: #a855a5;
            color: white;
        }

        .alert {
            padding: 14px 18px;
            border-radius: 11px;
            margin-bottom: 18px;
        }

        .alert-success {
            background: #dcfce7;
            color: #15803d;
        }

        .alert-error {
            background: #fee2e2;
            color: #b91c1c;
        }

        .footer {
            text-align: center;
            color: #aa91b0;
            margin-top: 25px;
            font-size: 12px;
        }

        @media(max-width:850px) {
            .filter {
                grid-template-columns: repeat(2, 1fr);
            }

            .stats {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width:600px) {
            body {
                padding: 15px;
            }

            .header {
                padding: 22px;
            }

            .header h1 {
                font-size: 21px;
            }

            .header-art {
                font-size: 42px;
            }

            .welcome-art {
                font-size: 35px;
            }

            .panel {
                padding: 17px;
            }

            .filter {
                grid-template-columns: 1fr;
            }

            .filter-actions .btn {
                flex: 1;
                text-align: center;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <a href="{{ route('dashboard') }}" class="btn btn-back">
        ← Kembali ke Dashboard
    </a>

    <div class="header">
        <div>
            <h1>📚 Data Materi Pembelajaran</h1>
            <p>Sistem Informasi Pengelolaan Materi Pembelajaran</p>
            <p style="margin-top:10px; font-size:13px;">
                Kelola dan temukan materi pembelajaran dengan mudah
            </p>
        </div>
        <div class="header-art">🎒🏫</div>
    </div>

    <div class="user-info">
        👤 Pengguna:
        <strong>{{ auth()->user()->name }}</strong>
        &nbsp; | &nbsp;
        Role:
        <strong>{{ ucfirst(auth()->user()->role) }}</strong>
    </div>

    <div class="welcome">
        <div>
            <h2>✨ Ayo Belajar Bersama!</h2>
            <p>
                Temukan berbagai materi pembelajaran, baca, pelajari,
                dan unduh materi dengan mudah.
            </p>
        </div>
        <div class="welcome-art">📖✏️🎨</div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            ✅ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            ⚠️ {{ session('error') }}
        </div>
    @endif

    <div class="section-title">
        <div>
            <h2>📘 Koleksi Materi</h2>
            <p>Daftar materi pembelajaran yang tersedia di SIPENA</p>
        </div>

        @if(auth()->user()->role === 'admin')
            <a href="{{ route('materi.create') }}" class="btn btn-add">
                + Tambah Materi
            </a>
        @endif
    </div>

    <div class="panel">

        <h3>🔎 Cari Materi Pembelajaran</h3>

        <form action="{{ route('materi.index') }}" method="GET">

            <div class="filter">

                <div class="field">
                    <label>Judul Materi</label>
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari judul materi..."
                    >
                </div>

                <div class="field">
                    <label>Mata Pelajaran</label>
                    <select name="mata_pelajaran_id">
                        <option value="">Semua Mata Pelajaran</option>
                        @foreach($mataPelajaran as $mapel)
                            <option value="{{ $mapel->id }}"
                                {{ request('mata_pelajaran_id') == $mapel->id ? 'selected' : '' }}>
                                {{ $mapel->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label>Kategori</label>
                    <select name="kategori_id">
                        <option value="">Semua Kategori</option>
                        @foreach($kategori as $kat)
                            <option value="{{ $kat->id }}"
                                {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>
                                {{ $kat->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label>Status Materi</label>
                    <select name="status">
                        <option value="">Semua Status</option>
                        <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>
                            Nonaktif
                        </option>
                    </select>
                </div>

            </div>

            <div class="filter-actions">
                <button type="submit" class="btn btn-search">
                    🔍 Terapkan Filter
                </button>

                <a href="{{ route('materi.index') }}" class="btn btn-reset">
                    ↻ Reset Filter
                </a>
            </div>

        </form>
    </div>

    <div class="stats">

        <div class="stat-card">
            <div class="stat-icon">📚</div>
            <div>
                <p>Materi Ditemukan</p>
                <strong>{{ $materi->total() }}</strong>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">👤</div>
            <div>
                <p>Peran Pengguna</p>
                <strong>{{ ucfirst(auth()->user()->role) }}</strong>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">🏫</div>
            <div>
                <p>Platform Pembelajaran</p>
                <strong>SIPENA</strong>
            </div>
        </div>

    </div>

    <div class="table-panel">

        <div class="table-heading">
            <h3>📖 Daftar Materi Pembelajaran</h3>
        </div>

        <div class="table-wrap">

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul Materi</th>
                        <th>Mata Pelajaran</th>
                        <th>Kategori</th>
                        <th>File Materi</th>
                        <th>Status</th>

                        @if(auth()->user()->role === 'admin')
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @forelse($materi as $item)
                        <tr>

                            <td>
                                {{ $loop->iteration + ($materi->currentPage()-1)*$materi->perPage() }}
                            </td>

                            <td>
                                <strong>📘 {{ $item->judul }}</strong>
                            </td>

                            <td>
                                {{ $item->mataPelajaran->nama ?? '-' }}
                            </td>

                            <td>
                                <span class="category">
                                    {{ $item->kategori->nama ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <div class="action-links">
                                    <a href="{{ route('materi.show', $item->id) }}"
                                       class="link-detail">
                                        👁 Lihat File
                                    </a>

                                    @if($item->file_path)
                                        <a href="{{ route('materi.download', $item->id) }}"
                                           class="link-download">
                                            ⬇ Download
                                        </a>
                                    @else
                                        <span style="color:#aaa; font-size:12px;">
                                            File tidak tersedia
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <td>
                                @if($item->status == 'aktif')
                                    <span class="status-aktif">● Aktif</span>
                                @else
                                    <span class="status-nonaktif">● Nonaktif</span>
                                @endif
                            </td>

                            @if(auth()->user()->role === 'admin')
                                <td>
                                    <div class="action-links">

                                        <a href="{{ route('materi.edit', $item->id) }}"
                                           class="link-edit">
                                            ✏️ Edit
                                        </a>

                                        <form action="{{ route('materi.destroy', $item->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus materi ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn-delete">
                                                🗑 Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            @endif

                        </tr>

                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->role === 'admin' ? 7 : 6 }}"
                                class="empty">
                                <div style="font-size:45px; margin-bottom:10px;">
                                    📚
                                </div>
                                <strong>Belum ada materi yang ditemukan.</strong>
                                <p style="font-size:13px;">
                                    Coba ubah kata pencarian atau filter materi.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>

        <div class="pagination">
            {{ $materi->links() }}
        </div>

    </div>

    <div class="footer">
        © {{ date('Y') }} SIPENA - Sistem Informasi Pengelolaan Materi Pembelajaran
        <br>
        🌸 Semangat Belajar dan Raih Prestasi! 🌸
    </div>

</div>

</body>
</html>
