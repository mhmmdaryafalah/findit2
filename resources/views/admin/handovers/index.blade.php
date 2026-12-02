<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Riwayat Serah Terima | FindIt UNISNU</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background:
                radial-gradient(circle at 80% 10%, rgba(0,255,150,.10), transparent 28%),
                radial-gradient(circle at 10% 90%, rgba(0,180,120,.08), transparent 30%),
                #06120f;
            color: #ecfff5;
            font-family: 'Inter', sans-serif;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            padding: 32px 22px;
            background: rgba(8,30,23,.88);
            border-right: 1px solid rgba(130,255,190,.12);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        .brand {
            font-size: 23px;
            font-weight: 800;
            color: #8cffb5;
            letter-spacing: -1px;
        }

        .brand span {
            color: white;
        }

        .brand-sub {
            color: #789b89;
            font-size: 10px;
            letter-spacing: 3px;
            margin-top: 7px;
        }

        .nav-label {
            margin: 55px 0 15px;
            font-size: 10px;
            letter-spacing: 2px;
            color: #668675;
        }

        .nav-item {
            display: block;
            padding: 14px;
            margin-bottom: 10px;
            border-radius: 10px;
            color: #a9c7b6;
            font-size: 13px;
            background: rgba(140,255,181,.09);
            border: 1px solid rgba(140,255,181,.16);
            text-decoration: none;
            transition: .2s;
        }

        .nav-item:hover,
        .nav-item.active {
            background: rgba(140,255,181,.18);
            color: #8cffb5;
            border-color: rgba(140,255,181,.35);
        }

        .sidebar-bottom {
            margin-top: auto;
            color: #6d8d7c;
            font-size: 11px;
            line-height: 1.8;
        }

        .main {
            flex: 1;
            min-width: 0;
            padding: 38px 45px;
        }

        .eyebrow {
            color: #8cffb5;
            font-size: 10px;
            letter-spacing: 3px;
            font-weight: 700;
        }

        h1 {
            font-size: clamp(25px, 4vw, 35px);
            margin: 10px 0;
            letter-spacing: -1.5px;
        }

        .subtitle {
            color: #819d8d;
            font-size: 13px;
            line-height: 1.7;
        }

        .topbar {
            margin-bottom: 35px;
        }

        .summary {
            background: linear-gradient(145deg, rgba(22,65,47,.8), rgba(10,35,27,.8));
            border: 1px solid rgba(140,255,181,.14);
            border-radius: 16px;
            padding: 22px;
            margin-bottom: 30px;
        }

        .summary-label {
            color: #8da99a;
            font-size: 12px;
        }

        .summary-number {
            font-size: 30px;
            font-weight: 800;
            color: #8cffb5;
            margin-top: 10px;
        }

        .section-title {
            font-size: 19px;
            margin-bottom: 20px;
        }

        .record {
            background: linear-gradient(135deg, rgba(19,53,39,.9), rgba(10,30,23,.95));
            border: 1px solid rgba(140,255,181,.13);
            border-radius: 17px;
            padding: 25px;
            margin-bottom: 18px;
            transition: .2s;
        }

        .record:hover {
            border-color: rgba(140,255,181,.4);
            box-shadow: 0 10px 35px rgba(0,255,140,.07);
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            color: #8cffb5;
            background: rgba(140,255,181,.1);
            border: 1px solid rgba(140,255,181,.2);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .5px;
        }

        .record h2 {
            font-size: 20px;
            margin: 17px 0;
            overflow-wrap: anywhere;
        }

        .details {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
            margin-top: 22px;
        }

        .label {
            color: #819d8d;
            font-size: 11px;
            margin-bottom: 7px;
        }

        .value {
            color: #e7fff0;
            font-size: 13px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .notes {
            margin-top: 25px;
            padding: 17px;
            background: rgba(140,255,181,.05);
            border: 1px solid rgba(140,255,181,.12);
            border-radius: 12px;
        }

        .notes p {
            color: #a8c2b3;
            font-size: 12px;
            line-height: 1.8;
            margin-bottom: 0;
            overflow-wrap: anywhere;
        }

        .photo-info {
            margin-top: 20px;
            padding: 15px;
            border: 1px dashed rgba(140,255,181,.2);
            border-radius: 12px;
            color: #8da99a;
            font-size: 12px;
        }

        .action-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .photo-button,
        .pdf-button {
            display: inline-block;
            padding: 11px 16px;
            border-radius: 9px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            transition: .2s;
        }

        .photo-button {
            background: rgba(140,255,181,.13);
            border: 1px solid rgba(140,255,181,.3);
            color: #8cffb5;
        }

        .photo-button:hover {
            background: rgba(140,255,181,.23);
            border-color: #8cffb5;
        }

        .pdf-button {
            background: rgba(197,168,91,.13);
            border: 1px solid rgba(197,168,91,.4);
            color: #e6c879;
        }

        .pdf-button:hover {
            background: rgba(197,168,91,.23);
            border-color: #e6c879;
        }

        .empty {
            padding: 45px 20px;
            text-align: center;
            border: 1px dashed rgba(140,255,181,.2);
            border-radius: 15px;
            color: #91ad9d;
            background: rgba(140,255,181,.03);
        }

        .back {
            display: inline-block;
            margin-top: 25px;
            color: #c5a85b;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
        }

        footer {
            margin-top: 40px;
            color: #567465;
            font-size: 10px;
            text-align: center;
            letter-spacing: 1px;
        }

        @media (max-width: 850px) {
            .sidebar {
                display: none;
            }

            .main {
                padding: 25px 18px;
            }
        }

        @media (max-width: 550px) {
            .details {
                grid-template-columns: 1fr;
                gap: 17px;
            }

            .record {
                padding: 19px;
            }

            .action-buttons {
                flex-direction: column;
            }

            .photo-button,
            .pdf-button {
                text-align: center;
            }
        }
    </style>
</head>

<body>
<div class="layout">

    <aside class="sidebar">
        <div class="brand">FindIt<span>.</span></div>
        <div class="brand-sub">UNISNU JEPARA</div>

        <div class="nav-label">MENU UTAMA</div>

        <a href="/daftar-laporan" class="nav-item">
            ◈ &nbsp; Dashboard Laporan
        </a>

        <a href="/admin/daftar-klaim" class="nav-item">
            ◉ &nbsp; Pengajuan Klaim
        </a>

        <a href="/admin/riwayat-serah-terima" class="nav-item active">
            ◷ &nbsp; Riwayat Serah Terima
        </a>

        <div class="sidebar-bottom">
            FUTURISTIC EMERALD TECH<br>
            FindIt UNISNU © 2026
        </div>
    </aside>

    <main class="main">

        <div class="topbar">
            <div class="eyebrow">ADMIN CONTROL CENTER</div>

            <h1>Riwayat Serah Terima</h1>

            <div class="subtitle">
                Arsip penyerahan barang kepada pemilik yang klaimnya
                telah disetujui admin FindIt UNISNU.
            </div>
        </div>

        <div class="summary">
            <div class="summary-label">TOTAL BARANG DIKEMBALIKAN</div>
            <div class="summary-number">{{ $items->count() }}</div>
        </div>

        <h2 class="section-title">◈ Arsip Penyerahan Barang</h2>

        @forelse ($items as $item)

            <div class="record">

                <span class="status">✓ SUDAH DIKEMBALIKAN</span>

                <h2>{{ $item->title }}</h2>

                <div class="details">

                    <div>
                        <div class="label">Kategori</div>
                        <div class="value">{{ $item->category }}</div>
                    </div>

                    <div>
                        <div class="label">Lokasi Kejadian</div>
                        <div class="value">{{ $item->location }}</div>
                    </div>

                    <div>
                        <div class="label">Nama Penerima</div>
                        <div class="value">{{ $item->recipient_name ?? '-' }}</div>
                    </div>

                    <div>
                        <div class="label">NIM Penerima</div>
                        <div class="value">{{ $item->recipient_nim ?? '-' }}</div>
                    </div>

                    <div>
                        <div class="label">Petugas Penyerah</div>
                        <div class="value">{{ $item->handover_officer ?? '-' }}</div>
                    </div>

                    <div>
                        <div class="label">Tanggal dan Waktu Penyerahan</div>
                        <div class="value">
                            {{ $item->handover_date ? $item->handover_date->format('d-m-Y H:i') : '-' }}
                        </div>
                    </div>

                </div>

                <div class="notes">
                    <div class="label">CATATAN TAMBAHAN</div>
                    <p>{{ $item->handover_notes ?: 'Tidak ada catatan tambahan.' }}</p>
                </div>

                <div class="photo-info">

                    <div class="action-buttons">

                        @if ($item->handover_photo)
                            <a
                                href="{{ url('/admin/barang/' . $item->id . '/foto-serah-terima') }}"
                                target="_blank"
                                rel="noopener"
                                class="photo-button"
                            >
                                ◉ Lihat Foto Bukti Serah Terima
                            </a>
                        @else
                            <span>Belum ada foto bukti serah terima.</span>
                        @endif

                        <a
                            href="{{ url('/admin/barang/' . $item->id . '/bukti-pdf') }}"
                            class="pdf-button"
                        >
                            ↓ Unduh Bukti PDF
                        </a>

                    </div>

                </div>

            </div>

        @empty

            <div class="empty">
                <h3>Belum Ada Riwayat Serah Terima</h3>
                <p>Data penyerahan barang yang sudah selesai akan muncul di sini.</p>
            </div>

        @endforelse

        <a href="/daftar-laporan" class="back">
            ← KEMBALI KE DASHBOARD LAPORAN
        </a>

        <footer>
            FINDIT UNISNU — AMANAH DALAM MENJAGA, IKHTIAR DALAM MENGEMBALIKAN
        </footer>

    </main>
</div>
</body>
</html>
