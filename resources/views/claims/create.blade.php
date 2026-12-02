<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Klaim - FindIt UNISNU</title>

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
            max-width: 650px;
            margin: 35px auto;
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

        .subtitle {
            color: #b9cabe;
            line-height: 1.6;
        }

        .item-name {
            margin: 22px 0;
            padding: 16px;
            background: #18372b;
            border-radius: 12px;
            color: #e6d49c;
        }

        label {
            display: block;
            margin: 18px 0 8px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #426653;
            border-radius: 9px;
            background: #091e16;
            color: white;
            font-size: 15px;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        input:focus, textarea:focus {
            outline: 2px solid #d8bd70;
        }

        .note {
            margin-top: 8px;
            color: #a9c7b3;
            font-size: 13px;
            line-height: 1.5;
        }

        .error {
            color: #ff9999;
            font-size: 13px;
            margin-top: 6px;
        }

        .alert {
            padding: 13px;
            border-radius: 9px;
            margin: 18px 0;
            background: #4b2525;
            color: #ffdada;
        }

        button {
            width: 100%;
            margin-top: 25px;
            padding: 15px;
            border: none;
            border-radius: 9px;
            background: #d8bd70;
            color: #10271f;
            font-weight: bold;
            font-size: 15px;
            cursor: pointer;
        }

        button:hover {
            background: #ead18a;
        }

        @media (max-width: 600px) {
            .container {
                padding: 22px;
                margin-top: 10px;
            }
        }
    </style>
</head>

<body>
    <main class="container">
        <a href="/barang/{{ $item->id }}" class="back">
            ← Kembali ke detail barang
        </a>

        <h1>Pengajuan Klaim Barang</h1>

        <p class="subtitle">
            Isi formulir berikut jika kamu merasa sebagai pemilik barang ini.
            Admin akan memeriksa pengajuan sebelum proses pengembalian.
        </p>

        <div class="item-name">
            Barang yang diklaim: <strong>{{ $item->title }}</strong>
        </div>

        @if ($errors->any())
            <div class="alert">
                Ada data yang belum benar. Silakan periksa kembali formulir.
            </div>
        @endif

        <form method="POST" action="/barang/{{ $item->id }}/klaim">
            @csrf

            <label for="name">Nama lengkap</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                maxlength="255"
                required
            >
            @error('name')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="nim">NIM</label>
            <input
                type="text"
                id="nim"
                name="nim"
                value="{{ old('nim') }}"
                maxlength="50"
                required
            >
            @error('nim')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="whatsapp">Nomor WhatsApp</label>
            <input
                type="tel"
                id="whatsapp"
                name="whatsapp"
                value="{{ old('whatsapp') }}"
                maxlength="30"
                required
            >
            @error('whatsapp')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="reason">Alasan dan ciri-ciri barang</label>
            <textarea
                id="reason"
                name="reason"
                maxlength="2000"
                required
                placeholder="Jelaskan ciri khusus barang yang dapat membuktikan bahwa barang tersebut milikmu..."
            >{{ old('reason') }}</textarea>

            <p class="note">
                Informasi ini bersifat pribadi dan digunakan admin untuk
                memeriksa kepemilikan barang. Jangan menuliskan kata sandi
                atau data rahasia lainnya.
            </p>

            @error('reason')
                <div class="error">{{ $message }}</div>
            @enderror

            <button type="submit">KIRIM PENGAJUAN KLAIM</button>
        </form>
    </main>
</body>
</html>
