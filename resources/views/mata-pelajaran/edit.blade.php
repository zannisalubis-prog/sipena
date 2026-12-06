
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mata Pelajaran - SIPENA</title>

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

        .panel {
            background: white;
            padding: 28px;
            border-radius: 16px;
            max-width: 800px;
            box-shadow: 0 4px 18px #eee4f0;
        }

        .panel h3 {
            color: #713486;
            margin-top: 0;
            margin-bottom: 8px;
        }

        .panel-info {
            color: #999;
            font-size: 13px;
            margin-bottom: 22px;
        }

        label {
            display: block;
            margin: 18px 0 8px;
            font-weight: 600;
            font-size: 14px;
            color: #563b63;
        }

        input,
        textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #eaddec;
            border-radius: 9px;
            outline: none;
            font-size: 14px;
            background: #fff;
            color: #392c43;
        }

        input:focus,
        textarea:focus {
            border-color: #c084fc;
            box-shadow: 0 0 0 3px #f3e8ff;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 5px;
        }

        .alert {
            background: #fee2e2;
            color: #b91c1c;
            padding: 12px 15px;
            border-radius: 9px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 25px;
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
        }

        .primary {
            background: linear-gradient(100deg, #9d4edd, #d94691);
            color: white;
        }

        .primary:hover {
            opacity: .9;
        }

        .back {
            background: #f3e8ff;
            color: #7e22ce;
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
        <a href="{{ route('mata-pelajaran.index') }}" class="active">📚 Mata Pelajaran</a>
        <a href="{{ route('kategori.index') }}">📁 Kategori Materi</a>
        <a href="{{ route('materi.index') }}">📖 Data Materi</a>
        <a href="{{ route('laporan.index') }}">📊 Laporan Materi</a>
        <a href="{{ route('profile.edit') }}">👤 Profil</a>
    </nav>
</aside>

<main class="main">

    <section class="welcome">
        <div>
            <h2>✏️ Edit Mata Pelajaran</h2>
            <p class="muted">
                Perbarui informasi mata pelajaran agar data SIPENA tetap terkelola dengan baik.
            </p>
        </div>

        <div class="welcome-icon">📚📝</div>
    </section>

    <section class="panel">

        <h3>Formulir Edit Mata Pelajaran</h3>
        <p class="panel-info">
            Silakan periksa dan ubah informasi mata pelajaran di bawah ini.
        </p>

        @if ($errors->any())
            <div class="alert">
                Terdapat kesalahan pada formulir. Silakan periksa kembali data yang dimasukkan.
            </div>
        @endif

        <form action="{{ route('mata-pelajaran.update', $mataPelajaran->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <label for="kode">Kode Mata Pelajaran</label>
            <input
                type="text"
                id="kode"
                name="kode"
                value="{{ old('kode', $mataPelajaran->kode) }}"
                placeholder="Contoh: MTK001"
                required
            >

            @error('kode')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="nama">Nama Mata Pelajaran</label>
            <input
                type="text"
                id="nama"
                name="nama"
                value="{{ old('nama', $mataPelajaran->nama) }}"
                placeholder="Masukkan nama mata pelajaran"
                required
            >

            @error('nama')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="deskripsi">Deskripsi</label>
            <textarea
                id="deskripsi"
                name="deskripsi"
                placeholder="Tuliskan deskripsi mata pelajaran..."
            >{{ old('deskripsi', $mataPelajaran->deskripsi) }}</textarea>

            @error('deskripsi')
                <div class="error">{{ $message }}</div>
            @enderror

            <div class="actions">
                <button type="submit" class="btn primary">
                    💾 Simpan Perubahan
                </button>

                <a href="{{ route('mata-pelajaran.index') }}" class="btn back">
                    ← Kembali
                </a>
            </div>

        </form>
    </section>

</main>

</body>
</html>
