<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — SewaSobi</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --dark: #0f172a;
            --slate: #1e293b;
            --light: #f8fafc;
            --white: #ffffff;
            --accent: #f59e0b;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--dark);
            min-height: 100vh;
            display: flex;
            overflow: hidden;
        }

        /* ===== LEFT PANEL (HERO) ===== */
        .panel-visual {
            flex: 1.2;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 4rem;
            overflow: hidden;
            min-height: 100vh;
        }

        /* Background Image - Mewakili berbagai hobi */
        .panel-bg {
            position: absolute;
            inset: 0;
            background: linear-gradient(to right, rgba(15, 23, 42, 0.9), rgba(15, 23, 42, 0.2)), 
                        url('https://images.unsplash.com/photo-1522869635100-9f4c5e86aa37?q=80&w=2070&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            transition: transform 10s ease-in-out;
        }

        .panel-visual:hover .panel-bg {
            transform: scale(1.1);
        }

        /* Panel text */
        .panel-content {
            position: relative;
            z-index: 10;
        }

        .panel-logo {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            position: absolute;
            top: 3rem; left: 3rem;
        }

        .logo-mark {
            width: 40px; height: 40px;
            background: var(--primary);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }

        .logo-name {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 1.5rem;
            color: var(--white);
            letter-spacing: -0.02em;
        }
        .logo-name span { color: var(--accent); }

        .panel-tagline {
            font-family: 'Syne', sans-serif;
            font-size: 3.5rem;
            font-weight: 800;
            color: var(--white);
            line-height: 1;
            letter-spacing: -0.04em;
            margin-bottom: 1.5rem;
        }
        .panel-tagline em {
            font-style: normal;
            color: var(--accent);
        }
        .panel-desc {
            font-size: 1.1rem;
            color: #cbd5e1;
            font-weight: 400;
            line-height: 1.6;
            max-width: 450px;
        }

        .panel-badges {
            display: flex;
            gap: 0.75rem;
            margin-top: 2rem;
        }
        .badge-item {
            padding: 0.5rem 1rem;
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 100px;
            color: white;
            font-size: 0.85rem;
            font-weight: 500;
        }

        /* ===== RIGHT PANEL (FORM) ===== */
        .panel-form {
            width: 500px;
            background: var(--white);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 4rem;
            position: relative;
        }

        .form-header { margin-bottom: 2.5rem; }
        .form-eyebrow {
            color: var(--primary);
            text-transform: uppercase;
            font-weight: 700;
            font-size: 0.75rem;
            letter-spacing: 0.1em;
            margin-bottom: 0.5rem;
            display: block;
        }
        .form-title {
            font-family: 'Syne', sans-serif;
            font-size: 2.2rem;
            font-weight: 800;
            color: var(--dark);
            letter-spacing: -0.02em;
        }

        .alert-err {
            background: #fee2e2;
            color: #b91c1c;
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .field-group { margin-bottom: 1.5rem; }
        .field-label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--slate);
            margin-bottom: 0.5rem;
        }
        .field-input {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.2s;
        }
        .field-input:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }

        .btn-submit {
            width: 100%;
            padding: 1rem;
            background: var(--dark);
            color: white;
            border: none;
            border-radius: 12px;
            font-family: 'Syne', sans-serif;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-submit:hover {
            background: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.4);
        }

        .register-link {
            text-align: center;
            margin-top: 2rem;
            font-size: 0.9rem;
            color: #64748b;
        }
        .register-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }

        @media (max-width: 1024px) {
            .panel-visual { display: none; }
            .panel-form { width: 100%; }
        }
    </style>
</head>
<body>

    <div class="panel-visual">
        <div class="panel-bg"></div>
        
        <div class="panel-logo">
            <div class="logo-mark">
                <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5">
                    <path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/>
                </svg>
            </div>
            <span class="logo-name">Sewa<span>Sobi</span></span>
        </div>

        <div class="panel-content">
            <h2 class="panel-tagline">Penuhi <em>Hobi</em><br>Tanpa Harus<br>Beli Baru.</h2>
            <p class="panel-desc">Platform sewa hobi terlengkap. Dari Kamera, Gadget, Fashion, hingga alat Musik dalam satu genggaman.</p>
            
            <div class="panel-badges">
                <div class="badge-item">✨ 500+ Items</div>
                <div class="badge-item">🛡️ Terpercaya</div>
                <div class="badge-item">🚚 Cepat</div>
            </div>
        </div>
    </div>

    <div class="panel-form">
        <div class="form-header">
            <span class="form-eyebrow">Akses Akun</span>
            <h1 class="form-title">Selamat Datang<br>Kembali!</h1>
        </div>

        @if(session('error'))
            <div class="alert-err">{{ session('error') }}</div>
        @endif

        <form action="/login" method="POST">
            @csrf
            <div class="field-group">
                <label class="field-label">Email</label>
                <input type="email" name="email" class="field-input" placeholder="contoh@mail.com" required>
            </div>

            <div class="field-group">
                <label class="field-label">Kata Sandi</label>
                <input type="password" name="password" class="field-input" placeholder="Masukkan sandi" required>
            </div>

            <button type="submit" class="btn-submit">Masuk Sekarang</button>
        </form>

        <p class="register-link">
            Belum punya akun? <a href="/register">Daftar Sekarang</a>
        </p>
    </div>

</body>
</html>