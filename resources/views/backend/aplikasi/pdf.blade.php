<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Aplikasi Mobile</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 11px;
            color: #1e293b;
            margin: 15px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #1d4ed8;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .header h2 {
            margin: 0 0 4px;
            font-size: 16px;
            color: #0f172a;
        }
        .header p {
            margin: 2px 0;
            font-size: 10px;
            color: #475569;
        }
        .meta {
            margin-bottom: 12px;
            font-size: 10px;
        }
        .meta table {
            width: 100%;
            border-collapse: collapse;
        }
        .meta td {
            padding: 2px 0;
        }
        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }
        table.data th,
        table.data td {
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            vertical-align: top;
        }
        table.data th {
            background-color: #1e3a8a;
            color: #ffffff;
            text-align: left;
            font-size: 10px;
        }
        table.data tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .thumb {
            width: 38px;
            height: 38px;
            object-fit: cover;
            border-radius: 4px;
        }
        .footer {
            margin-top: 18px;
            text-align: right;
            font-size: 10px;
            color: #64748b;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN DATA APLIKASI MOBILE</h2>
        <p>Universitas Pamulang &bull; Fakultas Ilmu Komputer &bull; Program Studi Sistem Informasi S-1</p>
        <p>Ujian Akhir Semester (UAS) - Mata Kuliah Rekayasa Web</p>
    </div>

    <div class="meta">
        <table>
            <tr>
                <td width="15%"><strong>Nama</strong></td>
                <td width="35%">: Hodam Muhtarom</td>
                <td width="15%"><strong>Tanggal Cetak</strong></td>
                <td width="35%">: {{ now()->format('d/m/Y H:i') }}</td>
            </tr>
            <tr>
                <td><strong>NIM</strong></td>
                <td>: 251011700023</td>
                <td><strong>Total Data</strong></td>
                <td>: {{ $aplikasi->count() }} Aplikasi</td>
            </tr>
        </table>
    </div>

    <table class="data">
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="10%">ID Aplikasi</th>
                <th width="8%">Gambar</th>
                <th width="18%">Nama Aplikasi</th>
                <th width="16%">Developer</th>
                <th width="8%">Versi</th>
                <th width="36%">Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($aplikasi as $index => $item)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td><strong>{{ $item->id_aplikasi }}</strong></td>
                    <td style="text-align: center;">
                        @php
                            $imagePath = null;
                            if ($item->gambar) {
                                $candidates = [
                                    public_path('images/' . $item->gambar),
                                    public_path('storage/' . $item->gambar),
                                    storage_path('app/public/' . $item->gambar),
                                ];
                                foreach ($candidates as $candidate) {
                                    if (is_file($candidate)) {
                                        $imagePath = $candidate;
                                        break;
                                    }
                                }
                            }
                            $imageSrc = null;
                            if ($imagePath) {
                                $mime = mime_content_type($imagePath) ?: 'image/png';
                                $imageSrc = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($imagePath));
                            }
                        @endphp
                        @if ($imageSrc)
                            <img src="{{ $imageSrc }}" alt="{{ $item->nama_aplikasi }}" class="thumb">
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        <strong>{{ $item->nama_aplikasi }}</strong>
                        @if ($item->kategori)
                            <br><span style="color:#64748b; font-size:9px;">{{ $item->kategori }} ({{ $item->platform ?? '-' }})</span>
                        @endif
                    </td>
                    <td>{{ $item->developer }}</td>
                    <td>v{{ $item->versi }}</td>
                    <td>{{ $item->deskripsi }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center;">Belum ada data aplikasi mobile.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak oleh: Hodam Muhtarom (251011700023) &mdash; Sistem Informasi UNPAM
    </div>
</body>
</html>
