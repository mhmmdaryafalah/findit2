<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporkan Barang | FindIt UNISNU</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            padding: 35px 18px;
            background:
                radial-gradient(circle at 15% 10%, rgba(0,255,140,.12), transparent 30%),
                radial-gradient(circle at 85% 90%, rgba(0,200,120,.10), transparent 30%),
                #06120f;
            color: #effff5;
            font-family: 'Inter', sans-serif;
        }

        .container { width: 100%; max-width: 760px; margin: auto; }

        .back {
            display: inline-block;
            margin-bottom: 22px;
            color: #8cffb5;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
        }

        .back:hover { color: white; }

        .form-box {
            padding: 38px;
            border-radius: 22px;
            background: rgba(13,39,29,.88);
            border: 1px solid rgba(140,255,181,.22);
            box-shadow: 0 20px 70px rgba(0,0,0,.3);
            backdrop-filter: blur(16px);
        }

        .eyebrow {
            color: #8cffb5;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 3px;
            margin-bottom: 13px;
        }

        h1 {
            margin: 0;
            font-size: clamp(25px, 5vw, 34px);
            letter-spacing: -1.2px;
        }

        .intro {
            color: #93ad9d;
            font-size: 13px;
            line-height: 1.8;
            margin: 14px 0 30px;
        }

        .form-section {
            padding-top: 22px;
            margin-top: 22px;
            border-top: 1px solid rgba(140,255,181,.12);
        }

        .section-title {
            color: #8cffb5;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin: 19px 0 9px;
            color: #d5e9dc;
            font-size: 12px;
            font-weight: 600;
        }

        input, textarea, select {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid rgba(140,255,181,.2);
            border-radius: 10px;
            background: #071b14;
            color: white;
            font-family: inherit;
            font-size: 13px;
            outline: none;
            transition: .2s;
        }

        input:focus, textarea:focus, select:focus {
            border-color: #8cffb5;
            box-shadow: 0 0 16px rgba(140,255,181,.10);
        }

        input::placeholder, textarea::placeholder { color: #587565; }

        select option { background: #071b14; color: white; }

        textarea {
            min-height: 120px;
            resize: vertical;
            line-height: 1.7;
        }

        input[type="file"] { padding: 12px; cursor: pointer; }

        input[type="file"]::file-selector-button {
            padding: 9px 13px;
            margin-right: 12px;
            border: 0;
            border-radius: 7px;
            background: #8cffb5;
            color: #062016;
            font-weight: 700;
            cursor: pointer;
        }

        .hint {
            margin-top: 9px;
            color: #789888;
            font-size: 11px;
            line-height: 1.7;
        }

        .alert {
            padding: 14px 16px;
            border-radius: 10px;
            margin: 18px 0;
            font-size: 12px;
            line-height: 1.7;
        }

        .success {
            background: rgba(50,220,120,.10);
            color: #8cffb5;
            border: 1px solid rgba(140,255,181,.25);
        }

        .error {
            background: rgba(255,80,80,.09);
            color: #ffb4b4;
            border: 1px solid rgba(255,120,120,.2);
        }

        .error ul { margin-bottom: 0; padding-left: 20px; }

        .storage-box {
            padding: 18px;
            margin-top: 18px;
            border: 1px solid rgba(140,255,181,.18);
            border-radius: 13px;
            background: rgba(140,255,181,.045);
        }

        .submit-btn {
            width: 100%;
            margin-top: 30px;
            padding: 16px;
            border: 0;
            border-radius: 11px;
            background: linear-gradient(100deg, #8cffb5, #51e995);
            color: #062016;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1.5px;
            cursor: pointer;
            transition: .25s;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(80,255,150,.2);
        }

        footer {
            text-align: center;
            margin-top: 25px;
            color: #597565;
            font-size: 9px;
            letter-spacing: 1px;
        }

        @media (max-width: 600px) {
            body { padding: 20px 12px; }
            .form-box { padding: 25px 19px; }
        }
    </style>
</head>

<body>
<div class="container">

    <a href="/" class="back">← KEMBALI KE BERANDA</a>

    <div class="form-box">

        <div class="eyebrow">FINDIT UNISNU • REPORT CENTER</div>

        <h1>Formulir Laporan Barang</h1>

        <p class="intro">
            Bantu kami menemukan dan mengembalikan barang
            kepada pemilik yang berhak. Isi informasi dengan
            benar dan jujur.
        </p>

        @if (session('success'))
            <div class="alert success">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert error">
                <strong>Ada kesalahan pada formulir:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="/laporkan-barang" enctype="multipart/form-data">
            @csrf

            <div class="form-section">
                <div class="section-title">01 — INFORMASI LAPORAN</div>

                <label for="type">Jenis Laporan</label>
                <select name="type" id="type" required>
                    <option value="">Pilih jenis laporan</option>
                    <option value="lost" {{ old('type', request('type')) == 'lost' ? 'selected' : '' }}>
                        Barang Hilang
                    </option>
                    <option value="found" {{ old('type', request('type')) == 'found' ? 'selected' : '' }}>
                        Barang Ditemukan
                    </option>
                </select>

                <label for="title">Nama Barang</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title') }}"
                    placeholder="Contoh: Dompet hitam"
                    required
                >

                <label for="category">Kategori Barang</label>
                <select name="category" id="category" required>
                    <option value="">Pilih kategori</option>
                    @foreach (['Elektronik', 'Dokumen', 'Aksesori', 'Pakaian', 'Lainnya'] as $category)
                        <option value="{{ $category }}" {{ old('category') == $category ? 'selected' : '' }}>
                            {{ $category }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-section">
                <div class="section-title">02 — DETAIL BARANG</div>

                <label for="description">Deskripsi Barang</label>
                <textarea
                    name="description"
                    id="description"
                    placeholder="Jelaskan ciri-ciri barang secara umum..."
                    required
                >{{ old('description') }}</textarea>

                <label for="location">Lokasi Kejadian</label>
                <input
                    type="text"
                    id="location"
                    name="location"
                    value="{{ old('location') }}"
                    placeholder="Contoh: Area perpustakaan"
                    required
                >

                <label for="incident_date">Tanggal Kejadian</label>
                <input
                    type="date"
                    id="incident_date"
                    name="incident_date"
                    value="{{ old('incident_date') }}"
                    required
                >
            </div>

            <div class="form-section" id="storageSection" style="display:none;">
                <div class="section-title">03 — KEBERADAAN BARANG</div>

                <p class="hint">
                    Informasikan di mana barang temuan berada sekarang,
                    agar pemilik mengetahui cara mengambilnya.
                </p>

                <label for="storage_status">Di mana barang saat ini berada?</label>
                <select name="storage_status" id="storage_status">
                    <option value="">Pilih keberadaan barang</option>
                    <option value="held_by_reporter" {{ old('storage_status') == 'held_by_reporter' ? 'selected' : '' }}>
                        Masih saya pegang
                    </option>
                    <option value="security_post" {{ old('storage_status') == 'security_post' ? 'selected' : '' }}>
                        Sudah dititipkan di Pos Satpam
                    </option>
                    <option value="student_affairs" {{ old('storage_status') == 'student_affairs' ? 'selected' : '' }}>
                        Sudah dititipkan di TU
                    </option>
                    <option value="other" {{ old('storage_status') == 'other' ? 'selected' : '' }}>
                        Disimpan di tempat lain
                    </option>
                </select>

                <div id="holderField" class="storage-box" style="display:none;">
                    <label for="holder_name">Nama orang yang memegang barang</label>
                    <input
                        type="text"
                        name="holder_name"
                        id="holder_name"
                        value="{{ old('holder_name') }}"
                        placeholder="Masukkan nama kamu"
                    >
                    <p class="hint">
                        Nama ini membantu pemilik mengetahui siapa yang
                        menyimpan barang. Kontak pribadi tidak ditampilkan
                        secara bebas kepada publik.
                    </p>
                </div>

                <div id="locationField" class="storage-box" style="display:none;">
                    <label for="storage_location">Keterangan lokasi penyimpanan</label>
                    <input
                        type="text"
                        name="storage_location"
                        id="storage_location"
                        value="{{ old('storage_location') }}"
                        placeholder="Contoh: Pos Satpam Depan"
                    >
                    <p class="hint">
                        Isi lokasi sesuai keadaan barang saat ini.
                    </p>
                </div>
            </div>

            <div class="form-section">
                <div class="section-title">04 — FOTO PENDUKUNG</div>

                <label for="image">Foto Barang (Opsional)</label>
                <input
                    type="file"
                    id="image"
                    name="image"
                    accept="image/jpeg,image/png,image/webp"
                >

                <p class="hint">
                    Format JPG, PNG, atau WEBP. Maksimal 2 MB.
                    Hindari mengunggah foto yang memperlihatkan
                    data pribadi atau isi barang berharga.
                </p>
            </div>

            <button type="submit" class="submit-btn">
                KIRIM LAPORAN ↗
            </button>
        </form>
    </div>

    <footer>
        FINDIT UNISNU © 2026 — AMANAH DALAM MENJAGA
    </footer>

</div>

<script>
    const typeSelect = document.getElementById('type');
    const storageSection = document.getElementById('storageSection');
    const storageStatus = document.getElementById('storage_status');
    const holderField = document.getElementById('holderField');
    const locationField = document.getElementById('locationField');
    const holderName = document.getElementById('holder_name');
    const storageLocation = document.getElementById('storage_location');

    function updateStorageFields() {
        const isFound = typeSelect.value === 'found';

        storageSection.style.display = isFound ? 'block' : 'none';
        storageStatus.required = isFound;

        if (!isFound) {
            holderField.style.display = 'none';
            locationField.style.display = 'none';
            holderName.required = false;
            storageLocation.required = false;
            return;
        }

        const status = storageStatus.value;

        const isHeld = status === 'held_by_reporter';
        const isLocation = [
            'security_post',
            'student_affairs',
            'other'
        ].includes(status);

        holderField.style.display = isHeld ? 'block' : 'none';
        locationField.style.display = isLocation ? 'block' : 'none';

        holderName.required = isHeld;
        storageLocation.required = isLocation;

        if (!isHeld) {
            holderName.value = '';
        }

        if (!isLocation) {
            storageLocation.value = '';
        }
    }

    typeSelect.addEventListener('change', updateStorageFields);
    storageStatus.addEventListener('change', updateStorageFields);

    updateStorageFields();
</script>

</body>
</html>