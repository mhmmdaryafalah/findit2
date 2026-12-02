<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Serah Terima Barang - FindIt UNISNU</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 25px 15px;
            font-family: Arial, sans-serif;
            background: #071a14;
            color: #f4f7f4;
        }

        .container {
            max-width: 750px;
            margin: 20px auto;
        }

        h1 { color: #d8bd70; }

        .subtitle {
            color: #b9cabe;
            line-height: 1.6;
        }

        .card {
            background: #10271f;
            border: 1px solid #28513e;
            border-radius: 15px;
            padding: 25px;
            margin-top: 22px;
        }

        label {
            display: block;
            margin: 18px 0 8px;
            color: #d8e8dc;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #416b54;
            border-radius: 8px;
            background: #071a14;
            color: white;
            font-size: 15px;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .item-info {
            padding: 15px;
            background: #19382b;
            border-radius: 10px;
            line-height: 1.7;
            margin-top: 15px;
        }

        .help {
            color: #a9c7b3;
            font-size: 12px;
            margin-top: 7px;
        }

        button {
            width: 100%;
            margin-top: 25px;
            padding: 14px;
            background: #c5a85b;
            color: #071a14;
            border: 0;
            border-radius: 9px;
            font-weight: bold;
            font-size: 16px;
            cursor: pointer;
        }

        .back {
            color: #b9d7c3;
            text-decoration: none;
        }

        .error {
            color: #ff9999;
            font-size: 13px;
            margin-top: 5px;
        }

        @media (max-width: 600px) {
            .card { padding: 18px; }
        }
    </style>
</head>

<body>
<main class="container">

    <a href="/daftar-laporan" class="back">
        ← Kembali ke dashboard
    </a>

    <h1>Serah Terima Barang</h1>

    <p class="subtitle">
        Catat proses penyerahan barang kepada pemilik yang klaimnya
        telah disetujui admin FindIt UNISNU.
    </p>

    <div class="item-info">
        <strong>Barang:</strong> {{ $item->title }}<br>
        <strong>Kategori:</strong> {{ $item->category }}<br>
        <strong>Lokasi:</strong> {{ $item->location }}
    </div>

    @if ($errors->any())
        <div class="error">
            Mohon periksa kembali data yang kamu masukkan.
        </div>
    @endif

    <form
        action="/admin/barang/{{ $item->id }}/serah-terima"
        method="POST"
        enctype="multipart/form-data"
        class="card"
    >
        @csrf

        <label for="claim_id">Pilih penerima barang</label>
        <select name="claim_id" id="claim_id" required>
            <option value="">-- Pilih pengajuan yang disetujui --</option>

            @foreach ($approvedClaims as $claim)
                <option
                    value="{{ $claim->id }}"
                    {{ old('claim_id') == $claim->id ? 'selected' : '' }}
                >
                    {{ $claim->name }} - {{ $claim->nim }}
                </option>
            @endforeach
        </select>

        @error('claim_id')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="handover_officer">Nama petugas yang menyerahkan</label>
        <input
            type="text"
            id="handover_officer"
            name="handover_officer"
            value="{{ old('handover_officer') }}"
            placeholder="Masukkan nama petugas"
            required
        >

        @error('handover_officer')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="handover_date">Tanggal dan waktu penyerahan</label>
        <input
            type="datetime-local"
            id="handover_date"
            name="handover_date"
            value="{{ old('handover_date') }}"
            required
        >

        @error('handover_date')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="handover_photo">Foto bukti serah terima</label>
        <input
            type="file"
            id="handover_photo"
            name="handover_photo"
            accept="image/jpeg,image/png,image/webp"
            required
        >

        <p class="help">
            Format JPG, PNG, WEBP. Maksimal 5 MB.
            Pastikan foto dokumentasi diambil dengan persetujuan pihak terkait.
        </p>

        @error('handover_photo')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="handover_notes">Catatan tambahan</label>
        <textarea
            id="handover_notes"
            name="handover_notes"
            placeholder="Contoh: Barang sudah diperiksa dan diterima pemilik."
        >{{ old('handover_notes') }}</textarea>

        @error('handover_notes')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit">
            Simpan Serah Terima
        </button>
    </form>

</main>
</body>
</html>
