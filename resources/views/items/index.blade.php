<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | FindIt UNISNU</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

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

        .layout { display: flex; min-height: 100vh; }

        .sidebar {
            width: 250px;
            padding: 32px 22px;
            background: rgba(8, 30, 23, .88);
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

        .brand span { color: white; }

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

        .nav-item:hover {
            background: rgba(140,255,181,.18);
            color: #8cffb5;
        }

        .sidebar-bottom {
            margin-top: auto;
            color: #6d8d7c;
            font-size: 11px;
            line-height: 1.8;
        }

        .main {
            flex: 1;
            padding: 38px 45px;
            min-width: 0;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 42px;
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
        }

        .logout button {
            padding: 12px 19px;
            border: 1px solid rgba(255,130,130,.3);
            background: rgba(255,90,90,.08);
            color: #ffaaaa;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 700;
            font-size: 11px;
            letter-spacing: 1px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 38px;
        }

        .stat-card {
            background: linear-gradient(145deg, rgba(22,65,47,.8), rgba(10,35,27,.8));
            border: 1px solid rgba(140,255,181,.14);
            border-radius: 16px;
            padding: 23px;
            box-shadow: 0 10px 35px rgba(0,0,0,.15);
        }

        .stat-label { color: #8da99a; font-size: 12px; }

        .stat-number {
            font-size: 30px;
            font-weight: 800;
            color: #8cffb5;
            margin-top: 12px;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .section-heading h2 { font-size: 19px; margin: 0; }

        .search-form {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .search-form input {
            width: 290px;
            max-width: 100%;
            padding: 13px 16px;
            background: #0c241b;
            border: 1px solid rgba(140,255,181,.23);
            border-radius: 10px;
            color: white;
            outline: none;
            font-family: inherit;
        }

        .search-form button {
            padding: 13px 22px;
            background: #8cffb5;
            color: #062016;
            border: none;
            border-radius: 10px;
            font-weight: 800;
            cursor: pointer;
        }

        .item {
            background: linear-gradient(135deg, rgba(19,53,39,.9), rgba(10,30,23,.95));
            border: 1px solid rgba(140,255,181,.13);
            border-radius: 17px;
            padding: 24px;
            margin-bottom: 17px;
            display: grid;
            grid-template-columns: 1fr 220px;
            gap: 25px;
            transition: .25s;
        }

        .item:hover {
            border-color: rgba(140,255,181,.4);
            box-shadow: 0 10px 35px rgba(0,255,140,.07);
            transform: translateY(-2px);
        }

        .item h3 { margin: 0 0 15px; font-size: 19px; }

        .item p {
            color: #a8c2b3;
            font-size: 12px;
            line-height: 1.8;
            margin: 7px 0;
            overflow-wrap: anywhere;
        }

        .item strong { color: #e7fff0; }

        .status {
            display: inline-block;
            padding: 5px 11px;
            border-radius: 20px;
            color: #8cffb5;
            background: rgba(140,255,181,.1);
            border: 1px solid rgba(140,255,181,.2);
            font-size: 10px;
        }

        .item img {
            width: 100%;
            height: 170px;
            object-fit: cover;
            border-radius: 12px;
            border: 1px solid rgba(140,255,181,.2);
        }

        .no-image {
            height: 170px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: rgba(140,255,181,.05);
            border: 1px dashed rgba(140,255,181,.2);
            color: #779b87;
            font-size: 12px;
        }

        .action-button {
            display: inline-block;
            margin-top: 18px;
            padding: 11px 16px;
            background: #c5a85b;
            color: #071a14;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 800;
            text-decoration: none;
        }

        .message {
            padding: 14px 17px;
            margin-bottom: 22px;
            border-radius: 10px;
            background: rgba(140,255,181,.1);
            border: 1px solid rgba(140,255,181,.3);
            color: #aaffc5;
            font-size: 13px;
        }

        .empty {
            padding: 35px;
            text-align: center;
            border: 1px dashed rgba(140,255,181,.2);
            border-radius: 15px;
            color: #91ad9d;
        }

        footer {
            margin-top: 40px;
            color: #567465;
            font-size: 10px;
            text-align: center;
            letter-spacing: 1px;
        }

        @media (max-width: 850px) {
            .sidebar { display: none; }
            .main { padding: 25px 18px; }
        }

        @media (max-width: 600px) {
            .stats { grid-template-columns: 1fr; }
            .item { grid-template-columns: 1fr; }
            .item img, .no-image { height: 200px; }
            .search-form input { width: 100%; flex: 1; }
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

        <a href="/admin/riwayat-serah-terima" class="nav-item">
            ◷ &nbsp; Riwayat Serah Terima
        </a>

        <div class="sidebar-bottom">
            FUTURISTIC EMERALD TECH<br>
            FindIt UNISNU © 2026
        </div>
    </aside>

    <main class="main">

        <div class="topbar">
            <div>
                <div class="eyebrow">ADMIN CONTROL CENTER</div>
                <h1>Dashboard Laporan</h1>
                <div class="subtitle">Pantau dan kelola laporan barang kampus.</div>
            </div>

            <form class="logout" method="POST" action="/admin/logout">
                @csrf
                <button type="submit">↗ LOGOUT ADMIN</button>
            </form>
        </div>

        @if (session('success'))
            <div class="message">{{ session('success') }}</div>
        @endif

        <div class="stats">
            <div class="stat-card">
                <div class="stat-label">TOTAL LAPORAN</div>
                <div class="stat-number">{{ $items->count() }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">BARANG HILANG</div>
                <div class="stat-number">{{ $items->where('type', 'lost')->count() }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">BARANG DITEMUKAN</div>
                <div class="stat-number">{{ $items->where('type', 'found')->count() }}</div>
            </div>
        </div>

        <div class="section-heading">
            <h2>◈ Daftar Laporan Barang</h2>
        </div>

        <form class="search-form" method="GET" action="/daftar-laporan">
            <input
                type="text"
                name="search"
                placeholder="Cari nama atau kategori barang..."
                value="{{ request('search') }}"
            >
            <button type="submit">CARI ↗</button>
        </form>

        @forelse ($items as $item)
            <div class="item">
                <div>
                    <h3>{{ $item->title }}</h3>

                    <p>Jenis:
                        <strong>{{ $item->type == 'lost' ? 'Barang Hilang' : 'Barang Ditemukan' }}</strong>
                    </p>

                    <p>Kategori: <strong>{{ $item->category }}</strong></p>
                    <p>Lokasi: <strong>{{ $item->location }}</strong></p>
                    <p>Tanggal: <strong>{{ $item->incident_date->format('d-m-Y') }}</strong></p>
                    <p>Status: <span class="status">{{ $item->status }}</span></p>
                    <p>{{ $item->description }}</p>

                    @if ($item->status === 'pending')
                        <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:18px;">
                            <form method="POST" action="/admin/laporan/{{ $item->id }}/status">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="approved">
                                <button type="submit" style="padding:10px 16px; border:0; border-radius:8px; background:#8cffb5; color:#062016; font-weight:800; cursor:pointer;">
                                    ✓ SETUJUI
                                </button>
                            </form>

                            <form method="POST" action="/admin/laporan/{{ $item->id }}/status" onsubmit="return confirm('Yakin ingin menolak laporan ini?')">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="rejected">
                                <button type="submit" style="padding:10px 16px; border:1px solid #ffaaaa; border-radius:8px; background:rgba(255,90,90,.12); color:#ffaaaa; font-weight:800; cursor:pointer;">
                                    ✕ TOLAK
                                </button>
                            </form>
                        </div>
                    @endif

                    @if ($item->status !== 'returned' && $item->claims->contains('status', 'approved'))
                        <a href="/admin/barang/{{ $item->id }}/serah-terima" class="action-button">
                            ✓ PROSES SERAH TERIMA
                        </a>
                    @endif

                    @if ($item->status === 'returned')
                        <p style="color:#8cffb5; margin-top:18px;">
                            ✓ Barang sudah dikembalikan.
                        </p>
                    @endif
                </div>

                <div>
                    @if ($item->image)
                        <img src="{{ url('/admin/foto/' . basename($item->image)) }}" alt="Foto barang">
                    @else
                        <div class="no-image">BELUM ADA FOTO</div>
                    @endif
                </div>
            </div>
        @empty
            <div class="empty">
                Belum ada laporan yang cocok dengan pencarianmu.
            </div>
        @endforelse

        <footer>
            FINDIT UNISNU — AMANAH DALAM MENJAGA, IKHTIAR DALAM MENGEMBALIKAN
        </footer>

    </main>
</div>
</body>
</html>