
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Materi - SIPENA</title>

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
            max-width: 1100px;
            margin: auto;
        }

        .btn {
            display: inline-block;
            padding: 12px 19px;
            border: none;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: .2s;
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
            padding: 30px;
            border-radius: 20px;
            color: white;
            background: linear-gradient(110deg, #a855a5, #e879a9);
            box-shadow: 0 8px 20px #e8c9e8;
            margin-bottom: 22px;
        }

        .header h1 {
            margin: 0 0 10px;
            font-size: 27px;
        }

        .header p {
            margin: 0;
            font-size: 14px;
        }

        .header-art {
            font-size: 65px;
        }

        .welcome {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 22px;
            margin-bottom: 22px;
            border-radius: 16px;
            background: linear-gradient(110deg, #fce7f3, #f3e8ff);
        }

        .welcome h2 {
            color: #853d9a;
            margin: 0 0 8px;
            font-size: 20px;
        }

        .welcome p {
            color: #806b89;
            margin: 0;
            font-size: 13px;
        }

        .welcome-art {
            font-size: 45px;
        }

        .user-info {
            background: white;
            padding: 16px 20px;
            border-radius: 13px;
            margin-bottom: 22px;
            color: #713b82;
            box-shadow: 0 4px 15px #eee0f0;
        }

        .panel {
            background: white;
            border-radius: 18px;
            box-shadow: 0 5px 20px #eaddec;
            overflow: hidden;
            margin-bottom: 23px;
        }

        .panel-heading {
            padding: 22px 26px;
            background: linear-gradient(110deg, #fce7f3, #f3e8ff);
        }

        .panel-heading h2 {
            margin: 0 0 6px;
            color: #713b82;
            font-size: 21px;
        }

        .panel-heading p {
            margin: 0;
            color: #8b7193;
            font-size: 13px;
        }

        .panel-body {
            padding: 26px;
        }

        .title-box {
            padding: 23px;
            margin-bottom: 23px;
            border-radius: 15px;
            background: linear-gradient(110deg, #fff0f7, #f6edff);
            border: 1px solid #f1d9f0;
        }

        .title-box span {
            color: #a66ca9;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .title-box h2 {
            color: #853d9a;
            font-size: 25px;
            margin: 9px 0 0;
            overflow-wrap: anywhere;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }

        .info-card {
            padding: 18px;
            border-radius: 13px;
            background: #faf5ff;
            border: 1px solid #f0e1f5;
            min-width: 0;
        }

        .info-card:nth-child(even) {
            background: #fff4f9;
            border-color: #f8e1ed;
        }

        .info-card span {
            display: block;
            color: #9985a0;
            font-size: 12px;
            margin-bottom: 8px;
        }

        .info-card strong {
            display: block;
            color: #713b82;
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .status {
            display: inline-block;
            padding: 9px 17px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 700;
        }

        .active {
            background: #dcfce7;
            color: #15803d;
        }

        .inactive {
            background: #fee2e2;
            color: #b91c1c;
        }

        .description {
            margin-top: 23px;
        }

        .description h3 {
            color: #713b82;
            font-size: 16px;
            margin-bottom: 12px;
        }

        .description-content {
            padding: 19px;
            background: #fff5fa;
            border: 1px solid #f5e0eb;
            border-radius: 13px;
            color: #66536c;
            line-height: 1.8;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .download-area {
            margin-top: 22px;
        }

        .btn-download {
            color: white;
            background: linear-gradient(110deg, #a855a5, #d94691);
        }

        .preview-body {
            padding: 24px;
        }

        .pdf-frame {
            width: 100%;
            height: 650px;
            border: none;
            display: block;
            background: white;
        }

        .preview-image {
            max-width: 100%;
            max-height: 650px;
            display: block;
            margin: auto;
            border-radius: 13px;
            box-shadow: 0 5px 15px #e9d7ed;
        }

        .image-box {
            padding: 20px;
            text-align: center;
            background: #fff5fa;
            border-radius: 14px;
        }

        .no-preview {
            padding: 50px 20px;
            text-align: center;
            background: #faf5ff;
            border-radius: 15px;
            border: 1px solid #eee0f5;
        }

        .no-preview .icon {
            font-size: 58px;
            margin-bottom: 12px;
        }

        .no-preview h3 {
            color: #713b82;
            margin-bottom: 8px;
        }

        .no-preview p {
            color: #9985a0;
            font-size: 13px;
            line-height: 1.6;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 5px;
        }

        .btn-edit {
            color: white;
            background: linear-gradient(110deg, #d94691, #a855a5);
        }

        .btn-return {
            color: #713b82;
            background: #f3e8ff;
        }

        .footer {
            margin-top: 27px;
            text-align: center;
            color: #aa91b0;
            font-size: 12px;
        }

        @media(max-width:750px) {
            body {
                padding: 15px;
            }

            .info-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .header h1 {
                font-size: 22px;
            }

            .header-art {
                font-size: 43px;
            }

            .pdf-frame {
                height: 500px;
            }
        }

        @media(max-width:480px) {
            .info-grid {
                grid-template-columns: 1fr;
            }

            .panel-body {
                padding: 18px;
            }

            .title-box h2 {
                font-size: 21px;
            }

            .welcome-art {
                font-size: 32px;
            }

            .actions .btn {
                flex: 1;
                text-align: center;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <a href="{{ route('materi.index') }}" class="btn btn-back">
        ← Kembali ke Data Materi
    </a>

    <div class="header">
        <div>
            <h1>📖 Detail Materi Pembelajaran</h1>
            <p>Sistem Informasi Pengelolaan Materi Pembelajaran</p>
            <p style="margin-top:10px;">
                Ruang baca digital untuk belajar lebih mudah.
            </p>
        </div>

        <div class="header-art">🏫📚</div>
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
            <h2>🌸 Selamat Membaca!</h2>
            <p>Pelajari materi dan tingkatkan pengetahuanmu.</p>
        </div>

        <div class="welcome-art">📚✏️</div>
    </div>

    <div class="panel">

        <div class="panel-heading">
            <h2>📘 Informasi Materi</h2>
            <p>Data lengkap materi pembelajaran</p>
        </div>

        <div class="panel-body">

            <div class="title-box">
                <span>JUDUL MATERI</span>
                <h2>{{ $materi->judul }}</h2>
            </div>

            <div class="info-grid">

                <div class="info-card">
                    <span>📚 Mata Pelajaran</span>
                    <strong>{{ $materi->mataPelajaran->nama ?? '-' }}</strong>
                </div>

                <div class="info-card">
                    <span>📂 Kategori</span>
                    <strong>{{ $materi->kategori->nama ?? '-' }}</strong>
                </div>

                <div class="info-card">
                    <span>👤 Pengunggah</span>
                    <strong>{{ $materi->user->name ?? '-' }}</strong>
                </div>

                <div class="info-card">
                    <span>📄 Nama File</span>
                    <strong>{{ $materi->nama_file ?? '-' }}</strong>
                </div>

                <div class="info-card">
                    <span>📎 Tipe File</span>
                    <strong>{{ strtoupper($materi->tipe_file ?? '-') }}</strong>
                </div>

                <div class="info-card">
                    <span>💾 Ukuran File</span>
                    <strong>
                        {{ $materi->ukuran_file ? number_format($materi->ukuran_file / 1024, 2) . ' KB' : '-' }}
                    </strong>
                </div>

            </div>

            <div class="description">
                <h3>🌸 Status Materi</h3>

                @if($materi->status == 'aktif')
                    <span class="status active">● Aktif</span>
                @else
                    <span class="status inactive">● Nonaktif</span>
                @endif
            </div>

            <div class="description">
                <h3>📝 Deskripsi Materi</h3>

                <div class="description-content">
                    {{ $materi->deskripsi ?: 'Tidak ada deskripsi materi.' }}
                </div>
            </div>

            @if($materi->file_path)
                <div class="download-area">
                    <a href="{{ route('materi.download', $materi->id) }}"
                       class="btn btn-download">
                        ⬇ Download Materi
                    </a>
                </div>
            @endif

        </div>
    </div>

    <div class="panel">

        <div class="panel-heading">
            <h2>👁️ Preview Materi</h2>
            <p>Lihat isi file pembelajaran secara langsung</p>
        </div>

        <div class="preview-body">

            @if($materi->file_path && strtolower($materi->tipe_file ?? '') == 'pdf')

                <div style="border:2px solid #f3d9ee; border-radius:13px; overflow:hidden;">
                    <iframe
                        src="{{ asset('storage/' . $materi->file_path) }}"
                        class="pdf-frame"
                        title="Preview PDF Materi">
                    </iframe>
                </div>

            @elseif($materi->file_path && in_array(strtolower($materi->tipe_file ?? ''), ['jpg', 'jpeg', 'png']))

                <div class="image-box">
                    <img
                        src="{{ asset('storage/' . $materi->file_path) }}"
                        alt="Preview Materi"
                        class="preview-image">
                </div>

            @else

                <div class="no-preview">
                    <div class="icon">📄</div>

                    <h3>Preview Belum Tersedia</h3>

                    <p>
                        File ini belum mendukung tampilan langsung.
                        Silakan download materi untuk membukanya.
                    </p>
                </div>

            @endif

        </div>
    </div>

    <div class="actions">

        <a href="{{ route('materi.index') }}" class="btn btn-return">
            ← Kembali ke Data Materi
        </a>

        @if(auth()->user()->role === 'admin')
            <a href="{{ route('materi.edit', $materi->id) }}"
               class="btn btn-edit">
                ✏️ Edit Materi
            </a>
        @endif

    </div>

    <div class="footer">
        © {{ date('Y') }} SIPENA - Sistem Informasi Pengelolaan Materi Pembelajaran
        <br>
        🌷 Semangat Belajar dan Raih Prestasi! 🌷
    </div>

</div>

</body>
</html>
