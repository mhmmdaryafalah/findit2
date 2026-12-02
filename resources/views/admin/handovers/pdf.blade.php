<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Serah Terima Barang</title>

    <style>
        @page {
            margin: 35px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #24352d;
            line-height: 1.6;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #14532d;
            padding-bottom: 14px;
            margin-bottom: 22px;
        }

        .brand {
            color: #14532d;
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .subtitle {
            color: #777;
            font-size: 10px;
        }

        h2 {
            text-align: center;
            color: #14532d;
            font-size: 16px;
            margin: 20px 0;
        }

        .section-title {
            background: #e8f1eb;
            color: #14532d;
            font-weight: bold;
            padding: 7px;
            margin-top: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 7px;
            border-bottom: 1px solid #ddd;
            vertical-align: top;
        }

        td:first-child {
            width: 32%;
            font-weight: bold;
        }

        .photo {
            text-align: center;
            margin-top: 12px;
        }

        .photo img {
            max-width: 300px;
            max-height: 220px;
        }

        .signatures {
            width: 100%;
            margin-top: 55px;
        }

        .signatures td {
            width: 50%;
            text-align: center;
            border: none;
        }

        .signature-space {
            height: 65px;
        }

        .footer {
            text-align: center;
            color: #888;
            font-size: 9px;
            margin-top: 35px;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>

<body>

    <div class="header">
        <div class="brand">FindIt UNISNU</div>
        <div class="subtitle">
            Dokumentasi Serah Terima Barang — Prototipe Mahasiswa
        </div>
    </div>

    <h2>BUKTI SERAH TERIMA BARANG</h2>

    <p>
        Dokumen ini mencatat proses pengembalian barang yang dilaporkan
        melalui aplikasi FindIt UNISNU.
    </p>

    <div class="section-title">INFORMASI BARANG</div>

    <table>
        <tr>
            <td>Nama Barang</td>
            <td>{{ $item->title }}</td>
        </tr>
        <tr>
            <td>Kategori</td>
            <td>{{ $item->category }}</td>
        </tr>
        <tr>
            <td>Lokasi Laporan</td>
            <td>{{ $item->location }}</td>
        </tr>
        <tr>
            <td>Tanggal Laporan</td>
            <td>
                {{ $item->incident_date
                    ? $item->incident_date->format('d-m-Y')
                    : '-' }}
            </td>
        </tr>
    </table>

    <div class="section-title">INFORMASI PENERIMAAN</div>

    <table>
        <tr>
            <td>Nama Penerima</td>
            <td>{{ $item->recipient_name ?? '-' }}</td>
        </tr>
        <tr>
            <td>NIM Penerima</td>
            <td>{{ $item->recipient_nim ?? '-' }}</td>
        </tr>
        <tr>
            <td>Petugas Penyerah</td>
            <td>{{ $item->handover_officer ?? '-' }}</td>
        </tr>
        <tr>
            <td>Tanggal Serah Terima</td>
            <td>
                {{ $item->handover_date
                    ? $item->handover_date->format('d-m-Y H:i')
                    : '-' }}
            </td>
        </tr>
        <tr>
            <td>Status</td>
            <td>Sudah Dikembalikan</td>
        </tr>
        <tr>
            <td>Catatan</td>
            <td>{{ $item->handover_notes ?? '-' }}</td>
        </tr>
    </table>

    @if ($photoData)
        <div class="section-title">FOTO BUKTI SERAH TERIMA</div>

        <div class="photo">
            <img src="{{ $photoData }}" alt="Foto bukti serah terima">
        </div>
    @endif

    <table class="signatures">
        <tr>
            <td>
                Penerima Barang
                <div class="signature-space"></div>
                <strong>{{ $item->recipient_name ?? '(........................)' }}</strong>
            </td>
            <td>
                Petugas Penyerah
                <div class="signature-space"></div>
                <strong>{{ $item->handover_officer ?? '(........................)' }}</strong>
            </td>
        </tr>
    </table>

    <div class="footer">
        Dokumen internal aplikasi FindIt UNISNU.
        Simpan sebagai arsip dokumentasi serah terima barang.
    </div>

</body>
</html>
