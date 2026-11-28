<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Barang - FindIt UNISNU</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px 16px;
            font-family: Arial, sans-serif;
            background: #071a14;
            color: #f4f7f4;
        }

        .container {
            max-width: 760px;
            margin: 40px auto;
            padding: 32px;
            background: #10271f;
            border: 1px solid #28513e;
            border-radius: 18px;
        }

        .back {
            color: #b9d7c3;
            text-decoration: none;
        }

        h1 {
            color: #d8bd70;
            margin-top: 28px;
        }

        .info {
            margin: 22px 0;
            padding: 16px;
            background: #18372b;
            border-radius: 12px;
        }

        .label {
            color: #a9c7b3;
            font-size: 13px;
            margin-bottom: 6px;
        }

        .value {
            font-size: 16px;
        }

        .button {
            display: inline-block;
            margin-top: 20px;
            padding: 13px 20px;
            border-radius: 9px;
            background: #d8bd70;
            color: #10271f;
            text-decoration: none;
            font-weight: bold;
        }

        @media (max-width: 600px) {
            .container {
                padding: 22px;
                margin-top: 15px;
            }
        }
    </style>
</head>

<body>
    <main class="container">
        <a href="/cari-barang" class="back">← Kembali ke pencarian</a>

        <h1>{{ $item->title }}</h1>

        @if (session('success'))
            <p role="status" style="padding:12px; border:1px solid currentColor; border-radius:8px;">
                {{ session('success') }}
            </p>
        @endif

        <div class="info">
            <div class="label">Jenis laporan</div>
            <div class="value">
                {{ $item->type === 'lost' ? 'Barang Hilang' : 'Barang Ditemukan' }}
            </div>
        </div>

        <div class="info">
            <div class="label">Kategori</div>
            <div class="value">{{ $item->category }}</div>
        </div>

        <div class="info">
            <div class="label">Lokasi</div>
            <div class="value">{{ $item->location }}</div>
        </div>

        <div class="info">
            <div class="label">Tanggal kejadian</div>
            <div class="value">
                {{ $item->incident_date?->format('d-m-Y') }}
            </div>
        </div>

        <div class="info">
            <div class="label">Status</div>
            <div class="value">
                {{ $item->status === 'returned' ? 'Sudah dikembalikan' : 'Terverifikasi' }}
            </div>
        </div>
        @if ($item->status === 'approved')
            <a href="/barang/{{ $item->id }}/klaim" class="button">
                AJUKAN KLAIM BARANG
            </a>
        @endif
        <a href="/cari-barang" class="button">Kembali mencari barang</a>
    </main>
</body>
</html>