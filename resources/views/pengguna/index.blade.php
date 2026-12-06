
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pengguna - SIPENA</title>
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
            left: 0;
            top: 0;
            background: linear-gradient(180deg, #853d9a, #d94691);
            color: white;
            padding: 25px 18px;
            box-sizing: border-box;
        }
        .brand { font-size: 27px; font-weight: 800; margin-bottom: 5px; }
        .brand-sub { font-size: 12px; opacity: .85; margin-bottom: 35px; }
        .menu-title { font-size: 11px; opacity: .7; margin: 22px 12px 10px; }
        .menu a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 12px;
            margin-bottom: 7px;
            font-size: 14px;
            transition: .2s;
        }
        .menu a:hover, .menu a.active { background: rgba(255,255,255,.23); }
        .main { margin-left: 250px; padding: 30px; }
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }
        .topbar h1 { color: #853d9a; font-size: 25px; font-weight: 800; margin: 0; }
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
            margin-bottom: 22px;
        }
        .hero h2 { color: #71337f; font-size: 23px; font-weight: 800; margin: 0 0 8px; }
        .hero p { color: #705b78; font-size: 14px; margin: 0; }
        .hero-art { font-size: 55px; }
        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 22px;
        }
        .stat {
            background: white;
            border: 1px solid #f2dced;
            border-radius: 18px;
            padding: 19px;
            box-shadow: 0 4px 14px rgba(115, 57, 120, .05);
        }
        .stat-label { color: #927c98; font-size: 13px; }
        .stat-number { color: #853d9a; font-size: 27px; font-weight: 800; margin-top: 5px; }
        .panel {
            background: white;
            border: 1px solid #f1dced;
            border-radius: 20px;
            padding: 22px;
            box-shadow: 0 5px 18px rgba(115, 57, 120, .05);
        }
        .panel-title { font-size: 18px; font-weight: 800; color: #71337f; margin-bottom: 5px; }
        .panel-desc { font-size: 13px; color: #927c98; margin-bottom: 20px; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 750px; font-size: 13px; }
        th {
            background: #f9e6f3;
            color: #71337f;
            padding: 15px 12px;
            text-align: left;
            white-space: nowrap;
        }
        td { padding: 14px 12px; border-bottom: 1px solid #f4eaf2; }
        tbody tr:hover { background: #fff8fc; }
        .role-admin, .role-user {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
        }
        .role-admin { background: #eee0fa; color: #783b91; }
        .role-user { background: #fce2f0; color: #c13d83; }
        .btn {
            display: inline-block;
            border: 0;
            border-radius: 9px;
            padding: 8px 12px;
            color: white;
            text-decoration: none;
            font-size: 12px;
            cursor: pointer;
            font-weight: 600;
        }
        .btn-edit { background: #9560b4; }
        .btn-edit:hover { background: #784492; }
        .btn-delete { background: #e66b91; }
        .btn-delete:hover { background: #cf4774; }
        .btn-back {
            display: inline-block;
            background: #853d9a;
            color: white;
            text-decoration: none;
            padding: 11px 17px;
            border-radius: 11px;
            font-size: 13px;
            margin-top: 20px;
        }
        .alert { padding: 13px 16px; border-radius: 12px; margin-bottom: 17px; font-size: 13px; }
        .success { background: #e1f7e9; color: #267347; }
        .error { background: #ffe5e9; color: #b52e50; }
        .empty { text-align: center; color: #927c98; padding: 30px; }
        .account-note { font-size: 11px; color: #9560a5; font-style: italic; }
        @media(max-width: 850px) {
            .sidebar { width: 205px; }
            .main { margin-left: 205px; padding: 20px; }
            .stats { grid-template-columns: 1fr; }
        }
        @media(max-width: 600px) {
            .sidebar { position: relative; width: 100%; min-height: auto; }
            .main { margin-left: 0; padding: 16px; }
            .hero-art { display: none; }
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

        <div class="menu-title">PENGELOLAAN</div>
        <a href="{{ route('pengguna.index') }}" class="active">👥 Manajemen Pengguna</a>
        <a href="{{ route('profile.edit') }}">⚙️ Profile</a>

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
        <h1>Manajemen Pengguna 👥</h1>
        <div class="user-pill">👤 {{ auth()->user()->name }} · Admin</div>
    </div>

    <section class="hero">
        <div>
            <h2>Kelola Pengguna SIPENA 🌸</h2>
            <p>Atur akun Admin dan Pengguna agar pengelolaan materi pembelajaran berjalan dengan baik.</p>
        </div>
        <div class="hero-art">👩‍🏫 📚</div>
    </section>

    @if(session('success'))
        <div class="alert success">✓ {{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert error">⚠ {{ session('error') }}</div>
    @endif

    <section class="stats">
        <div class="stat">
            <div class="stat-label">👥 Total Pengguna</div>
            <div class="stat-number">{{ $pengguna->total() }}</div>
        </div>
        <div class="stat">
            <div class="stat-label">🛡️ Admin</div>
            <div class="stat-number">{{ \App\Models\User::where('role', 'admin')->count() }}</div>
        </div>
        <div class="stat">
            <div class="stat-label">🎓 Pengguna</div>
            <div class="stat-number">{{ \App\Models\User::where('role', 'pengguna')->count() }}</div>
        </div>
    </section>

    <section class="panel">
        <div class="panel-title">📋 Data Pengguna</div>
        <div class="panel-desc">Daftar akun yang terdaftar dalam sistem SIPENA.</div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Tanggal Daftar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengguna as $item)
                        <tr>
                            <td>{{ $loop->iteration + ($pengguna->currentPage() - 1) * $pengguna->perPage() }}</td>
                            <td><strong>{{ $item->name }}</strong></td>
                            <td>{{ $item->email }}</td>
                            <td>
                                @if($item->role === 'admin')
                                    <span class="role-admin">Admin</span>
                                @else
                                    <span class="role-user">Pengguna</span>
                                @endif
                            </td>
                            <td>{{ $item->created_at ? $item->created_at->format('d-m-Y') : '-' }}</td>
                            <td>
                                <div style="display:flex; gap:7px; align-items:center;">
                                    <a href="{{ route('pengguna.edit', $item->id) }}" class="btn btn-edit">✏️ Edit</a>

                                    @if($item->id !== auth()->id())
                                        <form action="{{ route('pengguna.destroy', $item->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-delete">🗑 Hapus</button>
                                        </form>
                                    @else
                                        <span class="account-note">Akun Anda</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty">Belum ada pengguna terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:20px;">
            {{ $pengguna->links() }}
        </div>

        <a href="{{ route('dashboard') }}" class="btn-back">← Kembali ke Dashboard</a>
    </section>
</main>

</body>
</html>
