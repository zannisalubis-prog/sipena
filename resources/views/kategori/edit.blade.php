
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori - SIPENA</title>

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

        .user-info {
            background: white;
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 22px;
            color: #713486;
            box-shadow: 0 4px 15px #eee4f0;
            font-size: 13px;
        }

        .panel {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 18px #eee4f0;
            overflow: hidden;
            max-width: 850px;
        }

        .panel-heading {
            padding: 23px 27px;
            background: linear-gradient(110deg, #fce7f3, #ede9fe);
        }

        .panel-heading h3 {
            color: #713486;
            margin: 0 0 7px;
        }

        .panel-heading p {
            color: #91869a;
            font-size: 13px;
            margin: 0;
        }

        .form-body {
            padding: 28px;
        }

        .tip {
            padding: 15px;
            margin-bottom: 23px;
            background: #fff5fa;
            border: 1px solid #f5e0eb;
            border-radius: 11px;
            color: #806b89;
            font-size: 13px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-size: 14px;
            font-weight: 600;
            color: #563b63;
        }

        .required {
            color: #e11d48;
        }

        input,
        textarea {
            display: block;
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #eaddec;
            border-radius: 9px;
            outline: none;
            background: #fffaff;
            color: #392c43;
            font-size: 14px;
        }

        input:focus,
        textarea:focus {
            border-color: #c084fc;
            box-shadow: 0 0 0 3px #f3e8ff;
        }

        textarea {
            min-height: 130px;
            resize: vertical;
        }

        .error {
            margin-top: 7px;
            color: #dc2626;
            font-size: 12px;
        }

        .error-box {
            padding: 14px 17px;
            margin-bottom: 20px;
            border: 1px solid #fecaca;
            border-radius: 10px;
            background: #fef2f2;
            color: #b91c1c;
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
            padding-top: 22px;
            border-top: 1px solid #f1e5f3;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            border: none;
            border-radius: 9px;
            text-decoration: none;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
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
            text-align: center;
            color: #a78bb2;
            font-size: 12px;
            margin-top: 28px;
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

            .welcome {
                padding: 20px;
            }

            .form-body {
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
            <h2>✏️ Edit Kategori Materi</h2>
            <p class="muted">
                Perbarui informasi kategori agar pengelolaan materi lebih terorganisir.
            </p>
        </div>

        <div class="welcome-icon">🏫📚✏️</div>
    </section>

    <div class="user-info">
        👤 Pengguna:
        <strong>{{ auth()->user()->name }}</strong>
        &nbsp; | &nbsp;
        Role:
        <strong>{{ ucfirst(auth()->user()->role) }}</strong>
    </div>

    <section class="panel">

        <div class="panel-heading">
            <h3>📝 Formulir Edit Kategori</h3>
            <p>Ubah informasi kategori materi yang ingin diperbarui.</p>
        </div>

        <div class="form-body">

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
                💡 <strong>Informasi:</strong> Data kategori saat ini sudah
                ditampilkan pada formulir. Kamu hanya perlu mengubah
                bagian yang ingin diperbarui.
            </div>

            <form action="{{ route('kategori.update', $kategori->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="nama">
                        📂 Nama Kategori <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="{{ old('nama', $kategori->nama) }}"
                        placeholder="Masukkan nama kategori"
                        required
                    >

                    @error('nama')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="deskripsi">📝 Deskripsi Kategori</label>

                    <textarea
                        id="deskripsi"
                        name="deskripsi"
                        placeholder="Masukkan deskripsi kategori..."
                    >{{ old('deskripsi', $kategori->deskripsi) }}</textarea>

                    @error('deskripsi')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-actions">

                    <button type="submit" class="btn primary">
                        💾 Update Kategori
                    </button>

                    <a href="{{ route('kategori.index') }}" class="btn back">
                        ← Kembali
                    </a>

                </div>

            </form>

        </div>
    </section>

    <div class="footer">
        © {{ date('Y') }} SIPENA - Sistem Informasi Pengelolaan Materi Pembelajaran
        <br>
        🌷 Semangat Belajar dan Raih Prestasi! 🌷
    </div>

</main>

</body>
</html>
