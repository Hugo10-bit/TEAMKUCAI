<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — TEAMKUCAI</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/teamkucai-logo.svg') }}">
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@400;500;600;700&family=Russo+One&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/teamkucai.css') }}">
    <style>
        .auth-wrap {
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px 16px;
        }
        .auth-card {
            width: 100%;
            max-width: 420px;
            padding: 32px 28px;
        }
        .auth-head {
            text-align: center;
            margin-bottom: 24px;
        }
        .auth-head img {
            width: 64px;
            height: 64px;
            margin: 0 auto 12px;
            border-radius: 16px;
            border: 2px solid var(--ice-300);
        }
        .auth-head h1 {
            margin: 0;
            font-family: var(--font-display);
            font-size: 1.6rem;
            color: var(--ice-50);
        }
        .auth-head p {
            margin: 6px 0 0;
            color: var(--text-dim);
            font-size: 0.92rem;
        }
        .field { margin-bottom: 16px; }
        .field label {
            display: block;
            margin-bottom: 6px;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--ice-100);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .field input {
            width: 100%;
            height: 46px;
            padding: 0 14px;
            border-radius: 10px;
            border: 1.5px solid rgba(255, 205, 95, 0.35);
            background: rgba(34, 12, 0, 0.78);
            color: var(--ice-50);
            font: inherit;
        }
        .field input:focus {
            outline: none;
            border-color: var(--ice-200);
            box-shadow: 0 0 0 3px rgba(245, 130, 13, 0.35);
        }
        .err {
            margin-bottom: 16px;
            padding: 10px 14px;
            border-radius: 10px;
            background: rgba(255, 93, 115, 0.16);
            border: 1px solid rgba(255, 93, 115, 0.55);
            color: #ffd6dc;
            font-size: 0.9rem;
        }
        .auth-back {
            display: block;
            text-align: center;
            margin-top: 18px;
            font-size: 0.88rem;
            color: var(--text-dim);
        }
        .auth-back:hover { color: var(--ice-50); }
        @media (max-width: 480px) {
            .auth-card { padding: 24px 18px; }
            .field input { font-size: 16px; }
        }
    </style>
</head>

<body>
    <div class="sky" aria-hidden="true">
        <div class="stars s1"></div>
        <div class="beams"></div>
    </div>

    <main class="auth-wrap">
        <div class="panel auth-card">
            <div class="auth-head">
                <img src="{{ asset('images/teamkucai-logo.svg') }}" alt="TEAMKUCAI">
                <h1>ADMIN PANEL</h1>
                <p>Masuk untuk mengatur Live World & konten website</p>
            </div>

            @if(session('status'))
                <div style="margin-bottom:16px; padding:10px 14px; border-radius:10px; background:rgba(62,240,166,0.14); border:1px solid rgba(62,240,166,0.55); color:#c9ffe8; font-size:0.9rem;">
                    {{ session('status') }}
                </div>
            @endif

            @if($errors->any())
                <div class="err">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('admin.login.post') }}" autocomplete="off"
                  data-confirm-title="Konfirmasi Login Admin"
                  data-confirm="Masuk ke Dashboard Admin TEAMKUCAI sekarang?"
                  data-confirm-ok="Ya, Masuk">
                @csrf
                <div class="field">
                    <label for="email">Email atau Nomor WhatsApp Admin</label>
                    <input id="email" type="text" name="email" value="{{ old('email') }}" required autofocus placeholder="owner@teamkucai.com">
                </div>
                <div class="field">
                    <label for="password">Kata Sandi</label>
                    <input id="password" type="password" name="password" required placeholder="••••••••">
                </div>
                <button type="submit" class="btn btn-gold" style="width:100%;">Masuk Dashboard</button>
            </form>

            <a href="{{ route('home') }}" class="auth-back">← Kembali ke Website</a>
        </div>
    </main>

    @if(session('status') || $errors->any())
    <div class="toast show" id="admin-toast" role="status" aria-live="polite"
         style="{{ $errors->any() ? 'background: linear-gradient(180deg, #c92a2a, #7d1111); border-color: #ffa8a8;' : '' }}">
        <span class="ti" style="{{ $errors->any() ? 'background:#ff6b6b; color:#fff;' : '' }}">{{ $errors->any() ? '!' : '✓' }}</span>
        <span class="toast-msg">{{ session('status') ?? $errors->first() }}</span>
    </div>
    <script>
        setTimeout(() => {
            const t = document.getElementById('admin-toast');
            if (t) t.classList.remove('show');
        }, 3800);
    </script>
    @endif
    <script src="{{ asset('js/confirm-modal.js') }}" defer></script>
</body>

</html>
