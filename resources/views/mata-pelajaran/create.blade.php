
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mata Pelajaran - SIPENA</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            margin: 0;
            background: #faf7fc;
            color: #493653;
        }

        .sidebar {
            position: fixed;
            width: 245px;
            height: 100vh;
            background: linear-gradient(180deg, #853d9a, #d94691);
            padding: 28px 18px;
            color: white;
            overflow-y: auto;
        }

        .brand {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .sub {
            font-size: 11px;
            margin-top: 5px;
            color: #fce7f3;
        }

        .menu-title {
            margin: 35px 10px 12px;
            font-size: 11px;
            color: #f5c8ed;
            letter-spacing: 1px;
        }

        .menu a {
            display: block;
            padding: 13px;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            margin-bottom: 7px;
            font-size: 14px;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: rgba(255, 255, 255, .22);
        }

        .sidebar-footer {
            margin-top: 35px;
            padding: 15px 10px;
            border-top: 1px solid rgba(255,255,255,.2);
            font-size: 11px;
            color: #fce7f3;
            line-height: 1.7;
        }

        .main {
            margin-left: 245px;
            padding: 35px;
            min-height: 100vh;
        }

        .top-heading {
            margin-bottom: 25px;
        }

        .top-heading h1 {
            color: #713b82;
            font-size: 27px;
            margin: 0 0 8px;
        }

        .muted {
            color: #9985a0;
            font-size: 13px;
            margin: 0;
        }

        .user-info {
            background: white;
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 22px;
            color: #713b82;
            box-shadow: 0 4px 15px #eee0f0;
            font-size: 13px;
        }

        .banner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 25px;
            border-radius: 17px;
            background: linear-gradient(110deg, #fce7f3, #f3e8ff);
            margin-bottom: 23px;
        }

        .banner h2 {
            color: #853d9a;
            margin: 0 0 8px;
            font-size: 20px;
        }

        .banner p {
            color: #806b89;
            margin: 0;
            font-size: 13px;
        }

        .banner-art {
            font-size: 48px;
        }

        .panel {
            background: white;
            padding: 28px;
            border-radius: 17px;
            max-width: 850px;
            box-shadow: 0 4px 18px #eee4f0;
            overflow: hidden;
        }

        .panel-heading {
            padding-bottom: 18px;
            margin-bottom: 20px;
            border-bottom: 1px solid #f1e5f3;
        }

        .panel-heading h3 {
            color: #713b82;
            font-size: 20px;
            margin: 0 0 7px;
        }

        .panel-heading p {
            color: #9985a0;
            font-size: 13px;
            margin: 0;
        }

        .tip {
            background: #fff5fa;
            border: 1px solid #f5e0eb;
            border-radius: 11px;
            padding: 14px;
            color: #806b89;
            font-size: 12px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 21px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-weight: 600;
            font-size: 14px;
            color: #713b82;
        }

        .required {
            color: #e11d48;
        }

        input,
        textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #eaddec;
            border-radius: 9px;
            outline: none;
            font-size: 14px;
            background: #fffaff;
            color: #493653;
        }

        input:focus,
        textarea:focus {
            border-color: #c084c7;
            box-shadow: 0 0 0 3px #f8e7fa;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
        }

        .error-box {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            padding: 15px;
            border-radius: 11px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .error-box ul {
            padding-left: 20px;
            margin-bottom: 0;
        }

        .form-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            padding-top: 20px;
            border-top: 1px solid #f1e5f3;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            border: 0;
            border-radius: 9px;
            text-decoration: none;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            transition: .2s;
        }

        .btn:hover {
            transform: translateY(-2px);
            opacity: .9;
        }

        .primary {
            background: linear-gradient(100deg, #9d4edd, #d94691);
            color: white;
        }

        .back {
            background: #f3e8ff;
            color: #7e22ce;
        }

        .footer {
            margin-top: 25px;
            text-align: center;
            color: #aa91b0;
            font-size: 12px;
        }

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

            .banner-art {
                font-size: 35px;
            }

            .panel {
                padding: 20px;
            }
        }

        @media(max-width:480px) {
            .banner {
                padding: 18px;
            }

            .top-heading h1 {
                font-size: 22px;
            }

            .form-actions .btn {
                flex: 1;
                text-align: center;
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

        <a href="{{ route('mata-pelajaran.index') }}" class="active">
            📚 Mata Pelajaran
        </a>

        <a href="{{ route('kategori.index') }}">
            📁 Kategori Materi
        </a>

        <a href="{{ route('materi.index') }}">
            📖 Data Materi
        </a>

        <a href="{{ route('laporan.index') }}">
            📊 Laporan Materi
        </a>

        <a href="{{ route('profile.edit') }}">
            👤 Profile
        </a>
    </nav>

    <div class="sidebar-footer">
        🌸 SIPENA Learning Space
        <br>
        Semangat Belajar dan Raih Prestasi!
    </div>

</aside>

<main class="main">

    <div class="top-heading">
        <h1>📚 Tambah Mata Pelajaran</h1>
        <p class="muted">
            Tambahkan data mata pelajaran baru ke dalam SIPENA.
        </p>
    </div>

    <div class="user-info">
        👤 Pengguna:
        <strong>{{ auth()->user()->name }}</strong>
        &nbsp; | &nbsp;
        Role:
        <strong>{{ ucfirst(auth()->user()->role) }}</strong>
    </div>

    <div class="banner">
        <div>
            <h2>🌸 Tambahkan Pelajaran Baru!</h2>
            <p>
                Kelola daftar mata pelajaran untuk mendukung kegiatan belajar.
            </p>
        </div>

        <div class="banner-art">🏫📖</div>
    </div>

    <section class="panel">

        <div class="panel-heading">
            <h3>📝 Formulir Mata Pelajaran</h3>
            <p>Silakan lengkapi informasi mata pelajaran berikut.</p>
        </div>

        @if($errors->any())
            <div class="error-box">
                <strong>⚠️ Ada data yang perlu diperbaiki:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="tip">
            💡 <strong>Tips:</strong> Gunakan kode mata pelajaran yang unik
            agar setiap mata pelajaran mudah dikenali.
        </div>

        <form action="{{ route('mata-pelajaran.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>
                    🔖 Kode Mata Pelajaran <span class="required">*</span>
                </label>

                <input type="text"
                       name="kode"
                       value="{{ old('kode') }}"
                       placeholder="Contoh: MTK001"
                       required>

                @error('kode')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>
                    📚 Nama Mata Pelajaran <span class="required">*</span>
                </label>

                <input type="text"
                       name="nama"
                       value="{{ old('nama') }}"
                       placeholder="Contoh: Matematika"
                       required>

                @error('nama')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>📝 Deskripsi Mata Pelajaran</label>

                <textarea name="deskripsi"
                          placeholder="Masukkan deskripsi mata pelajaran...">{{ old('deskripsi') }}</textarea>

                @error('deskripsi')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">

                <button type="submit" class="btn primary">
                    💾 Simpan Data
                </button>

                <a href="{{ route('mata-pelajaran.index') }}" class="btn back">
                    ← Kembali
                </a>

            </div>
        </form>

    </section>

    <div class="footer">
        © {{ date('Y') }} SIPENA - Sistem Informasi Pengelolaan Materi Pembelajaran
        <br>
        🌷 Semangat Belajar dan Raih Prestasi! 🌷
    </div>

</main>

</body>
</html>
