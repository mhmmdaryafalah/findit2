<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cari Barang - FindIt UNISNU</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #061510;
            color: #effff5;
            min-height: 100vh;
        }

        header {
            padding: 22px 8%;
            border-bottom: 1px solid #ffffff15;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .logo {
            color: #8cf5b0;
            font-size: 21px;
            font-weight: 800;
            text-decoration: none;
        }

        header a.back {
            color: #c5d8cc;
            text-decoration: none;
            font-size: 13px;
        }

        main {
            width: 90%;
            max-width: 1050px;
            margin: 65px auto;
        }

        .intro {
            text-align: center;
            margin-bottom: 35px;
        }

        .intro small {
            color: #70e99b;
            letter-spacing: 3px;
            font-weight: 700;
        }

        h1 {
            font-size: clamp(28px, 5vw, 43px);
            margin: 14px 0;
        }

        .intro p {
            color: #9bb4a5;
            line-height: 1.7;
        }

        .search-box {
            display: flex;
            gap: 10px;
            max-width: 700px;
            margin: 30px auto 45px;
        }

        .search-box input {
            flex: 1;
            min-width: 0;
            padding: 16px;
            border-radius: 12px;
            border: 1px solid #285b41;
            background: #10271c;
            color: white;
            outline: none;
        }

        .search-box input:focus {
            border-color: #79ed9e;
        }

        .search-box button {
            border: 0;
            border-radius: 12px;
            padding: 0 25px;
            background: #79ed9e;
            color: #062013;
            font-weight: 800;
            cursor: pointer;
        }

        .results-title {
            margin-bottom: 20px;
            font-size: 20px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 18px;
        }

        .item {
            background: #10251b;
            border: 1px solid #28533c;
            border-radius: 17px;
            padding: 22px;
            transition: .2s;
        }

        .item:hover {
            border-color: #79ed9e;
            transform: translateY(-3px);
            box-shadow: 0 10px 30px #00000030;
        }

        .tag {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 20px;
            background: #1b4930;
            color: #91f5b1;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .item h3 {
            font-size: 19px;
            margin-bottom: 12px;
        }

        .item p {
            color: #a9c0b1;
            font-size: 13px;
            line-height: 1.8;
            margin-top: 5px;
        }

        .storage-info {
            margin-top: 16px;
            padding: 13px;
            border-radius: 11px;
            border: 1px solid #376349;
            background: #0a1d14;
        }

        .storage-label {
            color: #79ed9e;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 7px;
        }

        .storage-status {
            color: #e4ffed;
            font-size: 13px;
            font-weight: 700;
            line-height: 1.6;
        }

        .storage-location {
            color: #a9c0b1;
            font-size: 12px;
            margin-top: 5px;
            line-height: 1.6;
        }

        .detail-button {
            display: inline-block;
            margin-top: 20px;
            padding: 11px 15px;
            border-radius: 9px;
            background: #79ed9e;
            color: #062013;
            text-decoration: none;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .5px;
            transition: .2s;
        }

        .detail-button:hover {
            background: #a2ffc0;
            transform: translateY(-2px);
        }

        .empty {
            text-align: center;
            padding: 45px 20px;
            border: 1px dashed #376349;
            border-radius: 16px;
            color: #a9c0b1;
            line-height: 1.8;
        }

        footer {
            margin-top: 55px;
            padding: 25px;
            text-align: center;
            color: #648574;
            font-size: 10px;
            letter-spacing: 1px;
        }

        @media(max-width: 520px) {
            header {
                padding: 18px 5%;
            }

            .logo {
                font-size: 17px;
            }

            header a.back {
                font-size: 11px;
            }

            main {
                margin: 45px auto;
            }

            .search-box button {
                padding: 0 16px;
            }

            .grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<header>
    <a href="/" class="logo">FindIt UNISNU</a>
    <a href="/" class="back">← Kembali ke Beranda</a>
</header>

<main>
    <section class="intro">
        <small>FIND YOUR BELONGINGS</small>
        <h1>Cari Barangmu</h1>
        <p>
            Temukan informasi barang hilang dan barang yang telah ditemukan
            di lingkungan kampus.
        </p>
    </section>

    <form action="/cari-barang" method="GET" class="search-box">
        <input
            type="text"
            name="search"
            value="{{ $search }}"
            placeholder="Cari nama, kategori, atau lokasi barang..."
        >
        <button type="submit">Cari</button>
    </form>

    <h2 class="results-title">Informasi Barang</h2>

    @if ($items->count() > 0)
        <div class="grid">
            @foreach ($items as $item)
                <article class="item">
                    <span class="tag">
                        {{ $item->type === 'lost' ? 'Barang Hilang' : 'Barang Ditemukan' }}
                    </span>

                    <h3>{{ $item->title }}</h3>

                    <p>Kategori: {{ $item->category }}</p>
                    <p>Lokasi kejadian: {{ $item->location }}</p>
                    <p>Tanggal: {{ $item->incident_date->format('d/m/Y') }}</p>

                    @if ($item->type === 'found')
                        <div class="storage-info">
                            <div class="storage-label">KEBERADAAN BARANG</div>

                            <div class="storage-status">
                                @switch($item->storage_status)
                                    @case('held_by_reporter')
                                        Masih dipegang pelapor
                                        @break

                                    @case('security_post')
                                        Dititipkan di Pos Satpam
                                        @break

                                    @case('student_affairs')
                                        Dititipkan di TU
                                        @break

                                    @case('other')
                                        Disimpan di tempat lain
                                        @break

                                    @default
                                        Informasi penyimpanan belum tersedia
                                @endswitch
                            </div>

                            @if ($item->storage_location)
                                <div class="storage-location">
                                    Lokasi: {{ $item->storage_location }}
                                </div>
                            @endif
                        </div>
                    @endif

                    <a href="/barang/{{ $item->id }}" class="detail-button">
                        LIHAT DETAIL ↗
                    </a>
                </article>
            @endforeach
        </div>
    @else
        <div class="empty">
            <h3>Belum ada barang yang tersedia</h3>
            <p>
                @if ($search)
                    Tidak ditemukan barang yang cocok dengan pencarian
                    "{{ $search }}".
                @else
                    Informasi barang yang telah disetujui akan muncul di sini.
                @endif
            </p>
        </div>
    @endif
</main>

<footer>
    FINDIT UNISNU — AMANAH DALAM MENJAGA, IKHTIAR DALAM MENGEMBALIKAN
</footer>

</body>
</html>