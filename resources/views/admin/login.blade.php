<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Admin Login | FindIt UNISNU</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 22px;
            overflow: hidden;
            background:
                radial-gradient(circle at 20% 20%, rgba(0,255,140,.13), transparent 30%),
                radial-gradient(circle at 80% 80%, rgba(0,200,120,.12), transparent 30%),
                #06120f;
            color: #effff5;
            font-family: 'Inter', sans-serif;
        }

        .grid-bg {
            position: fixed;
            inset: 0;
            pointer-events: none;
            opacity: .12;
            background-image:
                linear-gradient(rgba(140,255,181,.15) 1px, transparent 1px),
                linear-gradient(90deg, rgba(140,255,181,.15) 1px, transparent 1px);
            background-size: 45px 45px;
            mask-image: linear-gradient(to bottom, black, transparent);
        }

        .login-box {
            position: relative;
            width: 100%;
            max-width: 430px;
            padding: 42px 35px;
            background: rgba(13, 39, 29, .88);
            border: 1px solid rgba(140,255,181,.25);
            border-radius: 22px;
            box-shadow:
                0 0 45px rgba(0,255,140,.09),
                0 25px 80px rgba(0,0,0,.4);
            backdrop-filter: blur(18px);
        }

        .logo {
            width: 58px;
            height: 58px;
            display: grid;
            place-items: center;
            border-radius: 17px;
            background: rgba(140,255,181,.12);
            border: 1px solid rgba(140,255,181,.35);
            color: #8cffb5;
            font-size: 29px;
            margin-bottom: 24px;
            box-shadow: 0 0 25px rgba(140,255,181,.12);
        }

        .brand {
            color: #8cffb5;
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -1px;
            margin: 0;
        }

        .brand span {
            color: white;
        }

        .eyebrow {
            color: #8cffb5;
            font-size: 9px;
            letter-spacing: 3px;
            font-weight: 700;
            margin-top: 8px;
        }

        .description {
            color: #94ad9e;
            font-size: 13px;
            line-height: 1.7;
            margin: 22px 0 30px;
        }

        label {
            display: block;
            color: #d5e9dc;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        input {
            width: 100%;
            padding: 15px;
            margin-bottom: 21px;
            border: 1px solid rgba(140,255,181,.2);
            border-radius: 11px;
            background: rgba(3,17,12,.75);
            color: white;
            outline: none;
            font-family: inherit;
            font-size: 13px;
            transition: .2s;
        }

        input:focus {
            border-color: #8cffb5;
            box-shadow: 0 0 18px rgba(140,255,181,.12);
        }

        input::placeholder {
            color: #587565;
        }

        button {
            width: 100%;
            padding: 15px;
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

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(80,255,150,.22);
        }

        .error {
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 9px;
            background: rgba(255,80,80,.09);
            border: 1px solid rgba(255,120,120,.2);
            color: #ffaaaa;
            font-size: 12px;
        }

        .security {
            display: flex;
            justify-content: center;
            gap: 8px;
            align-items: center;
            margin-top: 25px;
            color: #71917e;
            font-size: 10px;
        }

        .security-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #8cffb5;
            box-shadow: 0 0 10px #8cffb5;
        }

        .footer {
            text-align: center;
            margin-top: 27px;
            color: #597565;
            font-size: 9px;
            letter-spacing: 1px;
        }

        @media (max-width: 480px) {
            .login-box {
                padding: 32px 24px;
            }
        }
    </style>
</head>

<body>
    <div class="grid-bg"></div>

    <div class="login-box">
        <div class="logo">◈</div>

        <h1 class="brand">FindIt<span>.</span></h1>
        <div class="eyebrow">UNISNU JEPARA • ADMIN PORTAL</div>

        <p class="description">
            Selamat datang kembali, Administrator.
            Silakan masuk untuk mengelola laporan barang
            hilang dan ditemukan di lingkungan kampus.
        </p>

        @if ($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="/admin/login">
            @csrf

            <label for="email">EMAIL ADMIN</label>
            <input
                id="email"
                type="email"
                name="email"
                placeholder="Masukkan email admin"
                value="{{ old('email') }}"
                required
                autocomplete="username"
            >

            <label for="password">PASSWORD</label>
            <input
                id="password"
                type="password"
                name="password"
                placeholder="Masukkan password"
                required
                autocomplete="current-password"
            >

            <button type="submit">MASUK KE DASHBOARD ↗</button>
        </form>

        <div class="security">
            <span class="security-dot"></span>
            SECURE ADMIN ACCESS
        </div>

        <div class="footer">
            FINDIT UNISNU © 2026
        </div>
    </div>
</body>
</html>