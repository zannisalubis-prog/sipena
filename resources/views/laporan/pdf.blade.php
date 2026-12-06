
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Laporan Materi SIPENA</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #493653;
            font-size: 11px;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #853d9a;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h1 {
            color: #853d9a;
            font-size: 23px;
            margin: 0 0 7px;
        }

        .header h3 {
            margin: 0;
            font-size: 13px;
            color: #bd65a8;
            font-weight: normal;
        }

        .header p {
            margin: 7px 0 0;
            color: #777;
            font-size: 10px;
        }

        .summary {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }

        .summary td {
            width: 33.33%;
            padding: 12px;
            text-align: center;
            background: #fdf2f8;
            border: 1px solid #ead5ed;
        }

        .summary strong {
            display: block;
            font-size: 20px;
            color: #853d9a;
            margin-top: 5px;
        }

        .section-title {
            color: #853d9a;
            font-size: 14px;
            margin-bottom: 10px;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        table.data th {
            background: #853d9a;
            color: white;
            padding: 10px 7px;
            text-align: center;
            border: 1px solid #853d9a;
        }

        table.data td {
            padding: 9px 7px;
            border: 1px solid #e5d7e8;
        }

        table.data tr:nth-child(even) {
            background: #fff7fc;
        }

        .center {
            text-align: center;
        }

        .aktif {
            color: #15803d;
            font-weight: bold;
        }

        .nonaktif {
            color: #b91c1c;
            font-weight: bold;
        }

        .empty {
            text-align: center;
            padding: 20px;
            color: #888;
        }

        .footer {
            margin-top: 25px;
            text-align: right;
            font-size: 10px;
            color: #888;
        }

        .signature {
            margin-top: 30px;
            width: 100%;
        }

        .signature td {
            text-align: right;
            padding-right: 25px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>SIPENA</h1>
        <h3>Sistem Informasi Pengelolaan Materi Pembelajaran</h3>
        <p>LAPORAN DATA MATERI PEMBELAJARAN</p>
        <p>
            Dicetak pada:
            {{ now()->translatedFormat('d F Y, H:i') }} WIB
        </p>
    </div>

    <!-- Ringkasan statistik -->
    <table class="summary">
        <tr>
            <td>
                Total Materi
                <strong>{{ $totalMateri }}</strong>
            </td>

            <td>
                Materi Aktif
                <strong>{{ $materiAktif }}</strong>
            </td>

            <td>
                Materi Nonaktif
                <strong>{{ $materiNonaktif }}</strong>
            </td>
        </tr>
    </table>

    <h3 class="section-title">Daftar Materi Pembelajaran</h3>

    <table class="data">
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="25%">Judul Materi</th>
                <th width="17%">Mata Pelajaran</th>
                <th width="15%">Kategori</th>
                <th width="15%">Pengunggah</th>
                <th width="10%">Status</th>
                <th width="14%">Tanggal</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($laporan as $index => $materi)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>

                    <td>{{ $materi->judul }}</td>

                    <td>
                        {{ $materi->mataPelajaran->nama ?? '-' }}
                    </td>

                    <td>
                        {{ $materi->kategori->nama ?? '-' }}
                    </td>

                    <td>
                        {{ $materi->user->name ?? '-' }}
                    </td>

                    <td class="center">
                        @if ($materi->status === 'aktif')
                            <span class="aktif">Aktif</span>
                        @else
                            <span class="nonaktif">Nonaktif</span>
                        @endif
                    </td>

                    <td class="center">
                        {{ $materi->created_at?->format('d-m-Y') ?? '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty">
                        Belum ada data materi untuk dilaporkan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="signature">
        <tr>
            <td>
                Admin SIPENA
                <br><br><br><br>
                ______________________
            </td>
        </tr>
    </table>

    <div class="footer">
        SIPENA - Sistem Informasi Pengelolaan Materi Pembelajaran
    </div>

</body>
</html>
