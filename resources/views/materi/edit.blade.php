
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Materi - SIPENA</title>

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
            max-width: 950px;
            margin: auto;
        }

        .btn {
            display: inline-block;
            padding: 12px 19px;
            border: none;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
            font-size: 14px;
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
            align-items: center;
            justify-content: space-between;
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
            font-size: 68px;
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
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 20px;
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
            font-size: 43px;
        }

        .panel {
            background: white;
            border-radius: 18px;
            box-shadow: 0 5px 20px #eaddec;
            overflow: hidden;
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

        .form-body {
            padding: 28px;
        }

        .form-group {
            margin-bottom: 23px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-size: 14px;
            font-weight: 700;
            color: #713b82;
        }

        .required {
            color: #e11d48;
        }

        input, select, textarea {
            display: block;
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #e8cce9;
            border-radius: 10px;
            outline: none;
            background: #fffaff;
            color: #493653;
            font-size: 14px;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #c084c7;
            box-shadow: 0 0 0 3px #f8e7fa;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .error {
            margin-top: 7px;
            color: #dc2626;
            font-size: 12px;
        }

        .error-box {
            padding: 15px 18px;
            margin-bottom: 22px;
            border: 1px solid #fecaca;
            border-radius: 12px;
            background: #fef2f2;
            color: #b91c1c;
        }

        .error-box ul {
            padding-left: 20px;
            margin-bottom: 0;
        }

        .current-file {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 18px;
            border-radius: 13px;
            border: 1px solid #e8d5f4;
            background: #faf5ff;
            overflow-wrap: anywhere;
        }

        .file-icon {
            font-size: 38px;
        }

        .current-file strong {
            color: #713b82;
        }

        .current-file p {
            color: #9985a0;
            font-size: 12px;
            margin: 5px 0 0;
        }

        .upload-box {
            padding: 25px;
            text-align: center;
            border: 2px dashed #d8a5dc;
            border-radius: 16px;
            background: #fff7fc;
        }

        .upload-icon {
            font-size: 48px;
            margin-bottom: 10px;
        }

        .upload-box strong {
            display: block;
            color: #713b82;
            margin-bottom: 7px;
        }

        .upload-box p {
            color: #9985a0;
            font-size: 12px;
            margin-bottom: 15px;
        }

        .form-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            padding-top: 22px;
            border-top: 1px solid #f1e5f3;
        }

        .btn-save {
            color: white;
            background: linear-gradient(110deg, #a855a5, #d94691);
        }

        .btn-cancel {
            color: #7e3a91;
            background: #f3e8ff;
        }

        .footer {
            margin-top: 25px;
            text-align: center;
            color: #aa91b0;
            font-size: 12px;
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

            .form-body {
                padding: 19px;
            }

            .welcome-art {
                font-size: 32px;
            }

            .form-actions .btn {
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
            <h1>✏️ Edit Materi Pembelajaran</h1>
            <p>Sistem Informasi Pengelolaan Materi Pembelajaran</p>
            <p style="margin-top:10px;">
                Perbarui informasi materi pembelajaran SIPENA.
            </p>
        </div>

        <div class="header-art">📚📝</div>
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
            <h2>🌸 Perbarui Materi Belajar!</h2>
            <p>
                Pastikan informasi dan file materi sudah sesuai.
            </p>
        </div>

        <div class="welcome-art">🏫✏️</div>
    </div>

    <div class="panel">

        <div class="panel-heading">
            <h2>📖 Form Edit Materi</h2>
            <p>Ubah bagian informasi yang ingin diperbarui.</p>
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

            <form action="{{ route('materi.update', $materi->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>
                        📘 Mata Pelajaran <span class="required">*</span>
                    </label>

                    <select name="mata_pelajaran_id" required>
                        @foreach($mataPelajaran as $mapel)
                            <option value="{{ $mapel->id }}"
                                {{ old('mata_pelajaran_id', $materi->mata_pelajaran_id) == $mapel->id ? 'selected' : '' }}>
                                {{ $mapel->nama }}
                            </option>
                        @endforeach
                    </select>

                    @error('mata_pelajaran_id')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>
                        📂 Kategori Materi <span class="required">*</span>
                    </label>

                    <select name="kategori_id" required>
                        @foreach($kategori as $kat)
                            <option value="{{ $kat->id }}"
                                {{ old('kategori_id', $materi->kategori_id) == $kat->id ? 'selected' : '' }}>
                                {{ $kat->nama }}
                            </option>
                        @endforeach
                    </select>

                    @error('kategori_id')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>
                        ✏️ Judul Materi <span class="required">*</span>
                    </label>

                    <input type="text"
                           name="judul"
                           value="{{ old('judul', $materi->judul) }}"
                           placeholder="Masukkan judul materi"
                           required>

                    @error('judul')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>📝 Deskripsi Materi</label>

                    <textarea name="deskripsi"
                              rows="4"
                              placeholder="Tuliskan deskripsi materi...">{{ old('deskripsi', $materi->deskripsi) }}</textarea>

                    @error('deskripsi')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>📁 File Materi Saat Ini</label>

                    <div class="current-file">
                        <div class="file-icon">📄</div>
                        <div>
                            <strong>
                                {{ $materi->nama_file ?? 'Nama file tidak tersedia' }}
                            </strong>
                            <p>File yang tersimpan saat ini</p>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>📎 Ganti File Materi (Opsional)</label>

                    <div class="upload-box">
                        <div class="upload-icon">📂</div>

                        <strong>Pilih File Pengganti</strong>

                        <p>
                            PDF, Word, PowerPoint, Excel, ZIP, atau gambar.
                            Maksimal 10 MB.
                        </p>

                        <input type="file"
                               name="file"
                               accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.zip,.jpg,.jpeg,.png">

                        <p style="margin-top:12px;">
                            Kosongkan jika tidak ingin mengganti file.
                        </p>
                    </div>

                    @error('file')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>
                        🌸 Status Materi <span class="required">*</span>
                    </label>

                    <select name="status" required>
                        <option value="aktif"
                            {{ old('status', $materi->status) == 'aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="nonaktif"
                            {{ old('status', $materi->status) == 'nonaktif' ? 'selected' : '' }}>
                            Nonaktif
                        </option>
                    </select>

                    @error('status')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-actions">

                    <button type="submit" class="btn btn-save">
                        💾 Update Materi
                    </button>

                    <a href="{{ route('materi.index') }}"
                       class="btn btn-cancel">
                        ← Kembali
                    </a>

                </div>

            </form>

        </div>
    </div>

    <div class="footer">
        © {{ date('Y') }} SIPENA - Sistem Informasi Pengelolaan Materi Pembelajaran
        <br>
        🌷 Semangat Belajar dan Raih Prestasi! 🌷
    </div>

</div>

</body>
</html>
