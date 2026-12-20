<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Klaim - FindIt UNISNU</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 30px 16px;
            font-family: Arial, sans-serif;
            background: #071a14;
            color: #f4f7f4;
        }

        .container {
            max-width: 1100px;
            margin: 20px auto;
        }

        h1 { color: #d8bd70; }

        .subtitle {
            color: #b9cabe;
            margin-bottom: 28px;
        }

        .claim-card {
            background: #10271f;
            border: 1px solid #28513e;
            border-radius: 15px;
            padding: 24px;
            margin-bottom: 18px;
        }

        .claim-card h2 {
            color: #e6d49c;
            font-size: 20px;
        }

        .info {
            margin: 12px 0;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .label {
            color: #a9c7b3;
            font-size: 13px;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            background: #514321;
            color: #ffe29a;
            font-size: 13px;
        }

        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 22px;
        }

        .actions form { margin: 0; }

        .btn {
            border: 0;
            border-radius: 8px;
            padding: 11px 16px;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .approve { background: #18794e; }
        .reject { background: #a83232; }

        .message {
            background: #16452f;
            border: 1px solid #28734b;
            color: #d5f5df;
            padding: 13px;
            border-radius: 9px;
            margin-bottom: 20px;
        }

        .empty {
            background: #10271f;
            border: 1px solid #28513e;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            color: #b9cabe;
        }

        .back {
            display: inline-block;
            margin-bottom: 25px;
            color: #b9d7c3;
            text-decoration: none;
        }

        @media (max-width: 600px) {
            .claim-card { padding: 18px; }
            .btn { width: 100%; }
            .actions form { width: 100%; }
        }
    </style>
</head>

<body>
    <main class="container">
        <a href="/daftar-laporan" class="back">← Kembali ke dashboard laporan</a>

        <h1>Pengajuan Klaim Barang</h1>
        <p class="subtitle">
            Daftar pengajuan klaim yang perlu diperiksa oleh admin FindIt UNISNU.
        </p>

        @if (session('success'))
            <div class="message">
                {{ session('success') }}
            </div>
        @endif

        @forelse ($claims as $claim)
            <article class="claim-card">
                <h2>{{ $claim->item?->title ?? 'Barang tidak tersedia' }}</h2>

                <div class="info">
                    <div class="label">Nama pengaju</div>
                    {{ $claim->name }}
                </div>

                <div class="info">
                    <div class="label">NIM</div>
                    {{ $claim->nim }}
                </div>

                <div class="info">
                    <div class="label">WhatsApp</div>
                    {{ $claim->whatsapp }}
                </div>

                <div class="info">
                    <div class="label">Alasan dan ciri-ciri barang</div>
                    {{ $claim->reason }}
                </div>

                <div class="info">
                    <div class="label">Status pengajuan</div>
                    <span class="status">
                        {{ ucfirst($claim->status) }}
                    </span>
                </div>

                <div class="info">
                    <div class="label">Tanggal pengajuan</div>
                    {{ $claim->created_at->format('d-m-Y H:i') }}
                </div>

                @if ($claim->status === 'pending')
                    <div class="actions">
                        <form action="/admin/klaim/{{ $claim->id }}/status" method="POST">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="approved">
                            <button type="submit" class="btn approve">
                                Setujui Klaim
                            </button>
                        </form>

                        <form action="/admin/klaim/{{ $claim->id }}/status" method="POST">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="rejected">
                            <button type="submit" class="btn reject">
                                Tolak Klaim
                            </button>
                        </form>
                    </div>
                @endif
            </article>
        @empty
            <div class="empty">
                Belum ada pengajuan klaim barang.
            </div>
        @endforelse
    </main>
</body>
</html>