<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FindIt UNISNU | Digital Lost & Found</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }

        body {
            font-family: 'Inter', sans-serif;
            background: #06120f;
            color: #effff5;
            overflow-x: hidden;
        }

        a { text-decoration: none; }

        header {
            position: sticky;
            top: 0;
            z-index: 100;
            padding: 19px 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            background: rgba(6,18,15,.92);
            border-bottom: 1px solid rgba(140,255,181,.13);
            backdrop-filter: blur(18px);
        }

        .logo {
            color: #8cffb5;
            font-size: 25px;
            font-weight: 900;
            letter-spacing: -1.5px;
        }

        .logo span { color: white; }

        nav {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        nav a {
            color: #a9c4b4;
            font-size: 12px;
            font-weight: 600;
            transition: .2s;
        }

        nav a:hover { color: #8cffb5; }

        .nav-button {
            padding: 11px 17px;
            border: 1px solid rgba(140,255,181,.35);
            border-radius: 9px;
            color: #8cffb5;
        }

        .nav-button:hover { background: rgba(140,255,181,.1); }

        .hero {
            min-height: 670px;
            padding: 95px 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 50px;
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(ellipse at 80% 45%, rgba(0,255,140,.17), transparent 40%),
                linear-gradient(125deg,#06120f,#0b2c20 55%,#06120f);
        }

        .hero::before {
            content: "";
            position: absolute;
            inset: 0;
            opacity: .12;
            pointer-events: none;
            background-image:
                linear-gradient(rgba(140,255,181,.15) 1px,transparent 1px),
                linear-gradient(90deg,rgba(140,255,181,.15) 1px,transparent 1px);
            background-size: 55px 55px;
            mask-image: linear-gradient(to bottom,black,transparent);
        }

        .hero-content {
            max-width: 610px;
            position: relative;
            z-index: 2;
        }

        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 11px 16px;
            border: 1px solid rgba(140,255,181,.3);
            border-radius: 30px;
            color: #8cffb5;
            background: rgba(140,255,181,.07);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 2px;
            margin-bottom: 27px;
        }

        .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #8cffb5;
            box-shadow: 0 0 12px #8cffb5;
            animation: pulse 1.8s infinite;
        }

        @keyframes pulse {
            50% { opacity: .4; transform: scale(.7); }
        }

        .hero h1 {
            font-size: clamp(42px,5.5vw,70px);
            line-height: 1.1;
            font-weight: 900;
            letter-spacing: -3px;
            margin-bottom: 25px;
        }

        .hero h1 span {
            color: #8cffb5;
            text-shadow: 0 0 35px rgba(140,255,181,.25);
        }

        .hero-description {
            color: #a9c4b4;
            font-size: 14px;
            line-height: 1.9;
            max-width: 520px;
            margin-bottom: 32px;
        }

        .hero-actions {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }

        .primary-button, .secondary-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 16px 22px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 800;
            transition: .25s;
        }

        .primary-button {
            background: #8cffb5;
            color: #062016;
            box-shadow: 0 0 25px rgba(140,255,181,.18);
        }

        .primary-button:hover {
            transform: translateY(-4px);
            box-shadow: 0 0 35px rgba(140,255,181,.4);
        }

        .secondary-button {
            color: #d7f2e1;
            border: 1px solid rgba(140,255,181,.3);
            background: rgba(140,255,181,.05);
        }

        .secondary-button:hover {
            background: rgba(140,255,181,.12);
        }

        .hero-note {
            margin-top: 30px;
            color: #789989;
            font-size: 11px;
        }

        .hero-note span { color: #8cffb5; }

        .hero-visual {
            width: 390px;
            height: 390px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .orbit {
            position: absolute;
            border: 1px solid rgba(140,255,181,.18);
            border-radius: 50%;
        }

        .orbit-one {
            width: 350px;
            height: 350px;
            animation: rotate 25s linear infinite;
        }

        .orbit-two {
            width: 270px;
            height: 270px;
            border-style: dashed;
            animation: rotate 35s linear infinite reverse;
        }

        @keyframes rotate {
            to { transform: rotate(360deg); }
        }

        .visual-card {
            width: 270px;
            padding: 30px;
            border-radius: 22px;
            background: linear-gradient(145deg,rgba(24,65,46,.95),rgba(9,31,22,.96));
            border: 1px solid rgba(140,255,181,.3);
            box-shadow: 0 0 60px rgba(39,233,138,.13);
            backdrop-filter: blur(20px);
            position: relative;
            z-index: 2;
            animation: float 4s ease-in-out infinite;
        }

        @keyframes float {
            50% { transform: translateY(-12px); }
        }

        .visual-icon {
            width: 65px;
            height: 65px;
            border-radius: 17px;
            background: rgba(140,255,181,.13);
            border: 1px solid rgba(140,255,181,.3);
            color: #8cffb5;
            font-size: 38px;
            display: grid;
            place-items: center;
            margin-bottom: 23px;
        }

        .visual-caption {
            color: #8cffb5;
            font-size: 9px;
            letter-spacing: 2px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .visual-title {
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 9px;
        }

        .visual-subtitle {
            color: #a9beb1;
            font-size: 11px;
        }

        .visual-status {
            display: flex;
            align-items: center;
            gap: 9px;
            padding-top: 19px;
            margin-top: 22px;
            border-top: 1px solid rgba(140,255,181,.15);
            color: #8cffb5;
            font-size: 9px;
            letter-spacing: 1px;
            font-weight: 800;
        }

        .floating-tag {
            position: absolute;
            z-index: 3;
            background: rgba(17,48,33,.96);
            border: 1px solid rgba(140,255,181,.25);
            padding: 13px 16px;
            border-radius: 11px;
            color: #dffff0;
            font-size: 10px;
            font-weight: 700;
        }

        .floating-tag span {
            color: #8cffb5;
            margin-right: 6px;
        }

        .tag-top { top: 42px; right: -8px; }
        .tag-bottom { bottom: 45px; left: -12px; }

        .section {
            padding: 90px 8%;
            background: #091a13;
            text-align: center;
        }

        .section-label {
            color: #8cffb5;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 3px;
            margin-bottom: 16px;
        }

        .section h2 {
            font-size: clamp(27px,4vw,38px);
            font-weight: 800;
            margin-bottom: 15px;
        }

        .section-desc {
            color: #91a99a;
            font-size: 13px;
            line-height: 1.9;
            margin-bottom: 45px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3,1fr);
            gap: 20px;
        }

        .card {
            display: block;
            padding: 30px 25px;
            text-align: left;
            border-radius: 17px;
            background: linear-gradient(145deg,#10291d,#0b1d14);
            border: 1px solid rgba(140,255,181,.14);
            transition: .25s;
            color: #effff5;
            cursor: pointer;
        }

        .card:hover {
            transform: translateY(-7px);
            border-color: rgba(140,255,181,.5);
            box-shadow: 0 15px 35px rgba(0,0,0,.2);
            background: linear-gradient(145deg,#153b29,#0b2418);
        }

        .card:focus-visible {
            outline: 2px solid #8cffb5;
            outline-offset: 4px;
        }

        .card-icon {
            width: 55px;
            height: 55px;
            display: grid;
            place-items: center;
            border-radius: 14px;
            background: rgba(140,255,181,.1);
            color: #8cffb5;
            font-size: 25px;
            margin-bottom: 22px;
        }

        .card h3 {
            font-size: 16px;
            margin-bottom: 12px;
        }

        .card p {
            color: #91a99a;
            line-height: 1.8;
            font-size: 12px;
            min-height: 65px;
        }

        .card-link {
            display: inline-block;
            margin-top: 20px;
            color: #8cffb5;
            font-size: 11px;
            font-weight: 800;
        }

        .steps {
            padding: 90px 8%;
            background: #06120f;
            text-align: center;
        }

        .step-grid {
            display: grid;
            grid-template-columns: repeat(3,1fr);
            gap: 22px;
            margin-top: 42px;
        }

        .step {
            padding: 28px;
            border-radius: 15px;
            background: rgba(140,255,181,.035);
            border: 1px solid rgba(140,255,181,.12);
            text-align: left;
        }

        .step-number {
            color: #8cffb5;
            font-size: 27px;
            font-weight: 900;
            margin-bottom: 18px;
        }

        .step h3 {
            font-size: 15px;
            margin-bottom: 11px;
        }

        .step p {
            color: #91a99a;
            font-size: 12px;
            line-height: 1.8;
        }

        .about {
            padding: 85px 8%;
            text-align: center;
            background: radial-gradient(ellipse at center,rgba(39,233,138,.1),transparent 60%),#091a13;
        }

        .about h2 {
            font-size: clamp(25px,4vw,34px);
            margin-bottom: 18px;
        }

        .about p {
            color: #a9beb1;
            line-height: 1.9;
            max-width: 680px;
            margin: auto;
            font-size: 13px;
        }

        .value-tags {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 30px;
        }

        .value-tags span {
            padding: 10px 17px;
            border: 1px solid rgba(140,255,181,.22);
            border-radius: 30px;
            color: #8cffb5;
            background: rgba(140,255,181,.06);
            font-size: 11px;
            font-weight: 700;
        }

        footer {
            padding: 35px 8%;
            background: #040d09;
            border-top: 1px solid rgba(140,255,181,.1);
            text-align: center;
            color: #789384;
            font-size: 11px;
            line-height: 2;
        }

        footer strong { color: #8cffb5; }

        footer a {
            display: inline-block;
            margin-top: 12px;
            color: #8cffb5;
            font-weight: 600;
        }

        @media(max-width: 950px) {
            .hero {
                flex-direction: column;
                align-items: flex-start;
                padding-top: 75px;
            }

            .hero-visual { align-self: center; }
        }

        @media(max-width: 650px) {
            header {
                padding: 17px 6%;
                flex-direction: column;
            }

            nav {
                gap: 19px;
                flex-wrap: wrap;
                justify-content: center;
            }

            .hero { padding: 65px 7%; }

            .hero h1 { letter-spacing: -2px; }

            .hero-visual {
                width: 100%;
                height: 340px;
                transform: scale(.88);
                transform-origin: center;
            }

            .orbit-one {
                width: 300px;
                height: 300px;
            }

            .orbit-two {
                width: 245px;
                height: 245px;
            }

            .cards, .step-grid { grid-template-columns: 1fr; }

            .section, .steps { padding: 70px 7%; }

            .card p { min-height: auto; }
        }

        @media(prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important;
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>

<header>
    <a href="/" class="logo">FindIt <span>UNISNU.</span></a>

    <nav>
        <a href="#beranda">Beranda</a>
        <a href="#layanan">Layanan</a>
        <a href="#cara-kerja">Cara Kerja</a>
        <a href="#tentang">Tentang</a>
        <a href="/admin/login" class="nav-button">Admin ↗</a>
    </nav>
</header>

<section class="hero" id="beranda">
    <div class="hero-content">

        <div class="hero-label">
            <span class="dot"></span>
            DIGITAL LOST & FOUND PLATFORM
        </div>

        <h1>
            Barang Hilang?<br>
            <span>Temukan Kembali.</span>
        </h1>

        <p class="hero-description">
            Satu platform digital untuk membantu keluarga besar
            UNISNU Jepara melaporkan barang hilang, menemukan
            barang temuan, dan mengupayakan pengembalian
            kepada pemilik yang berhak.
        </p>

        <div class="hero-actions">
            <a href="/laporkan-barang" class="primary-button">
                Laporkan Barang <span>→</span>
            </a>

            <a href="#layanan" class="secondary-button">
                Jelajahi Layanan
            </a>
        </div>

        <div class="hero-note">
            <span>✦</span>
            Amanah dalam Menjaga, Ikhtiar dalam Mengembalikan
        </div>
    </div>

    <div class="hero-visual">
        <div class="orbit orbit-one"></div>
        <div class="orbit orbit-two"></div>

        <div class="visual-card">
            <div class="visual-icon">⌕</div>
            <div class="visual-caption">ITEM DISCOVERY</div>
            <div class="visual-title">Lost something?</div>
            <div class="visual-subtitle">Your search starts here.</div>

            <div class="visual-status">
                <span class="dot"></span>
                FINDIT REPORT CENTER
            </div>
        </div>

        <div class="floating-tag tag-top">
            <span>✦</span> Smart Reporting
        </div>

        <div class="floating-tag tag-bottom">
            <span>✓</span> Amanah & Terpercaya
        </div>
    </div>
</section>

<section class="section" id="layanan">
    <div class="section-label">OUR SERVICES</div>

    <h2>Layanan FindIt</h2>

    <p class="section-desc">
        Satu langkah kecil untuk membantu sesama.<br>
        Laporkan, temukan, dan kembalikan dengan amanah.
    </p>

    <div class="cards">

        <a href="/laporkan-barang?type=lost" class="card">
            <div class="card-icon">⌕</div>
            <h3>Laporkan Barang Hilang</h3>

            <p>
                Kehilangan barang di lingkungan kampus?
                Buat laporan agar informasi kehilangan
                dapat ditindaklanjuti.
            </p>

            <span class="card-link">BUAT LAPORAN ↗</span>
        </a>

        <a href="/laporkan-barang?type=found" class="card">
            <div class="card-icon">◇</div>
            <h3>Laporkan Barang Temuan</h3>

            <p>
                Menemukan barang milik orang lain?
                Laporkan temuan agar dapat diupayakan
                pengembaliannya.
            </p>

            <span class="card-link">LAPORKAN TEMUAN ↗</span>
        </a>

        <a href="/cari-barang" class="card">
            <div class="card-icon">◎</div>
            <h3>Cari Barang</h3>

            <p>
                Cari informasi barang hilang atau ditemukan
                berdasarkan nama, kategori, dan lokasi
                di lingkungan kampus.
            </p>

            <span class="card-link">CARI BARANG SEKARANG ↗</span>
        </a>

    </div>
</section>

<section class="steps" id="cara-kerja">
    <div class="section-label">HOW IT WORKS</div>

    <h2>Bagaimana FindIt Bekerja?</h2>

    <p class="section-desc">
        Proses sederhana untuk membantu barang kembali
        kepada pemilik yang berhak.
    </p>

    <div class="step-grid">

        <div class="step">
            <div class="step-number">01</div>
            <h3>Buat Laporan</h3>
            <p>
                Isi formulir barang hilang atau barang ditemukan
                dengan informasi yang benar.
            </p>
        </div>

        <div class="step">
            <div class="step-number">02</div>
            <h3>Verifikasi Informasi</h3>
            <p>
                Laporan ditinjau oleh administrator untuk
                membantu proses pencocokan barang.
            </p>
        </div>

        <div class="step">
            <div class="step-number">03</div>
            <h3>Pengembalian Barang</h3>
            <p>
                Kepemilikan diverifikasi sebelum barang
                diserahkan kepada orang yang berhak.
            </p>
        </div>

    </div>
</section>

<section class="about" id="tentang">
    <div class="section-label">OUR VALUES</div>

    <h2>Teknologi dengan Nilai Amanah</h2>

    <p>
        FindIt UNISNU merupakan prototipe platform
        lost and found yang dikembangkan sebagai ikhtiar
        digital untuk menumbuhkan kepedulian,
        kejujuran, dan tanggung jawab di lingkungan kampus.
        Kami mengangkat nilai amanah dan ta'awun
        atau saling menolong dalam kebaikan.
    </p>

    <div class="value-tags">
        <span>✦ Amanah</span>
        <span>✦ Kejujuran</span>
        <span>✦ Ta'awun</span>
        <span>✦ Kepedulian</span>
    </div>
</section>

<footer>
    <p>
        <strong>FindIt UNISNU</strong> — Proyek Prototipe Mahasiswa
    </p>

    <p>
        Amanah dalam Menjaga, Ikhtiar dalam Mengembalikan.
    </p>

    <a href="/admin/login">Administrator Login ↗</a>

    <p style="margin-top:15px;">
        © 2026 FindIt UNISNU. All rights reserved.
    </p>
</footer>

</body>
</html>