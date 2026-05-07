python3 << 'PYEOF'
with open('/tmp/img_b64.txt', 'r') as f:
    b64 = f.read().strip()

img_src = f"data:image/jpeg;base64,{b64}"

with open('/tmp/login.blade.php', 'w') as f:
    f.write('''<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Ambaturead</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Playfair+Display:wght@700;900&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --ink: #0f0f0f;
            --paper: #f5f0e8;
            --cream: #faf7f2;
            --accent: #c0392b;
            --muted: #6b6560;
            --border: #e0d9ce;
        }

        body {
            font-family: \'DM Sans\', sans-serif;
            background: var(--cream);
            min-height: 100vh;
            display: flex;
            align-items: stretch;
        }

        /* LEFT PANEL */
        .left-panel {
            width: 420px;
            background: var(--ink);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 48px 44px;
            position: relative;
            overflow: hidden;
        }
        .left-panel::before {
            content: \'\';
            position: absolute;
            top: -80px; right: -80px;
            width: 300px; height: 300px;
            background: var(--accent);
            border-radius: 50%;
            opacity: 0.12;
        }
        .left-panel::after {
            content: \'\';
            position: absolute;
            bottom: -60px; left: -60px;
            width: 250px; height: 250px;
            background: var(--accent);
            border-radius: 50%;
            opacity: 0.08;
        }
        .brand {
            position: relative;
            z-index: 1;
        }
        .brand-logo {
            width: 100%;
            border-radius: 12px;
            display: block;
            margin-bottom: 20px;
        }
        .brand-title {
            font-family: \'Playfair Display\', serif;
            font-size: 2rem;
            color: #fff;
            line-height: 1.1;
            margin-bottom: 8px;
        }
        .brand-sub {
            font-size: 0.78rem;
            color: rgba(255,255,255,0.4);
            text-transform: uppercase;
            letter-spacing: 0.14em;
        }
        .left-bottom {
            position: relative;
            z-index: 1;
        }
        .left-quote {
            font-family: \'Playfair Display\', serif;
            font-size: 1.5rem;
            color: rgba(255,255,255,0.85);
            line-height: 1.4;
            margin-bottom: 16px;
        }
        .left-quote-attr {
            font-size: 0.78rem;
            color: rgba(255,255,255,0.35);
            letter-spacing: 0.06em;
        }

        /* RIGHT PANEL */
        .right-panel {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }
        .login-box {
            width: 100%;
            max-width: 400px;
        }
        .login-title {
            font-family: \'Playfair Display\', serif;
            font-size: 1.75rem;
            color: var(--ink);
            margin-bottom: 6px;
        }
        .login-sub {
            font-size: 0.85rem;
            color: var(--muted);
            margin-bottom: 32px;
        }

        /* ROLE TABS */
        .role-tabs {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 6px;
            margin-bottom: 28px;
            background: var(--paper);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 5px;
        }
        .role-tab {
            padding: 8px;
            text-align: center;
            border-radius: 5px;
            font-size: 0.8rem;
            font-weight: 500;
            cursor: pointer;
            border: none;
            background: transparent;
            color: var(--muted);
            font-family: \'DM Sans\', sans-serif;
            transition: all 0.15s;
        }
        .role-tab.active {
            background: var(--ink);
            color: #fff;
        }

        /* FORM */
        .form-group { margin-bottom: 18px; }
        .form-label {
            display: block;
            font-size: 0.8rem;
            font-weight: 500;
            margin-bottom: 6px;
            color: var(--ink);
        }
        .form-control {
            width: 100%;
            padding: 11px 14px;
            border: 1px solid var(--border);
            border-radius: 7px;
            font-size: 0.875rem;
            font-family: \'DM Sans\', sans-serif;
            background: #fff;
            color: var(--ink);
            transition: border-color 0.15s;
        }
        .form-control:focus {
            outline: none;
            border-color: var(--ink);
        }
        .form-hint {
            font-size: 0.75rem;
            color: var(--muted);
            margin-top: 4px;
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            background: var(--ink);
            color: #fff;
            border: none;
            border-radius: 7px;
            font-size: 0.9rem;
            font-weight: 500;
            font-family: \'DM Sans\', sans-serif;
            cursor: pointer;
            transition: background 0.15s;
            margin-top: 8px;
        }
        .btn-login:hover { background: #2d2d2d; }

        .alert-error {
            background: #fff0f0;
            border: 1px solid #ffd0cc;
            color: var(--accent);
            padding: 11px 14px;
            border-radius: 7px;
            font-size: 0.82rem;
            margin-bottom: 20px;
        }

        /* DUMMY CREDENTIALS BOX */
        .dummy-box {
            margin-top: 28px;
            background: var(--paper);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 14px 16px;
        }
        .dummy-title {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--muted);
            margin-bottom: 10px;
            font-weight: 600;
        }
        .dummy-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 6px 0;
            border-bottom: 1px solid var(--border);
            font-size: 0.78rem;
        }
        .dummy-row:last-child { border-bottom: none; }
        .dummy-role {
            font-weight: 600;
            color: var(--ink);
            min-width: 70px;
        }
        .dummy-cred { color: var(--muted); }
        .dummy-fill {
            background: none;
            border: none;
            color: var(--accent);
            font-size: 0.72rem;
            cursor: pointer;
            font-family: \'DM Sans\', sans-serif;
            text-decoration: underline;
            padding: 0;
        }
        .dummy-fill:hover { opacity: 0.7; }
    </style>
</head>
<body>

<div class="left-panel">
    <div class="brand">
        <img class="brand-logo" src="''' + img_src + '''" alt="Ambaturead Logo">
        <div class="brand-title">Ambaturead<br>Perpustakaan</div>
        <div class="brand-sub">Management System</div>
    </div>

    <div class="left-bottom">
        <div class="left-quote">"I\'m about to buzz."</div>
        <div class="left-quote-attr">— Dreamybull</div>
    </div>
</div>

<div class="right-panel">
    <div class="login-box">
        <div class="login-title">Selamat Datang</div>
        <div class="login-sub">Masuk sesuai peran kamu.</div>

        @if($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route(\'login.post\') }}" id="loginForm">
            @csrf
            <input type="hidden" name="role" id="roleInput" value="{{ old(\'role\', \'admin\') }}">

            <div class="role-tabs">
                <button type="button" class="role-tab {{ old(\'role\', \'admin\') === \'admin\' ? \'active\' : \'\' }}" onclick="setRole(\'admin\')">Admin</button>
                <button type="button" class="role-tab {{ old(\'role\') === \'petugas\' ? \'active\' : \'\' }}" onclick="setRole(\'petugas\')">Petugas</button>
                <button type="button" class="role-tab {{ old(\'role\') === \'siswa\' ? \'active\' : \'\' }}" onclick="setRole(\'siswa\')">Siswa</button>
            </div>

            <div class="form-group">
                <label class="form-label" id="loginLabel">Email</label>
                <input type="text" name="login" id="loginInput" class="form-control"
                    value="{{ old(\'login\') }}"
                    placeholder="Email address" autocomplete="off">
                <div class="form-hint" id="loginHint">Masukkan email untuk login.</div>
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••">
            </div>

            <button type="submit" class="btn-login">Masuk →</button>
        </form>

        <div class="dummy-box">
            <div class="dummy-title">Dummy Credentials</div>
            <div class="dummy-row">
                <span class="dummy-role">Admin</span>
                <span class="dummy-cred">admin@perpus.com / password</span>
                <button class="dummy-fill" onclick="fillDummy(\'admin\',\'admin@perpus.com\',\'password\')">Isi</button>
            </div>
            <div class="dummy-row">
                <span class="dummy-role">Petugas</span>
                <span class="dummy-cred">petugas@perpus.com / password</span>
                <button class="dummy-fill" onclick="fillDummy(\'petugas\',\'petugas@perpus.com\',\'password\')">Isi</button>
            </div>
            <div class="dummy-row">
                <span class="dummy-role">Siswa</span>
                <span class="dummy-cred">NIS: 10001 / password</span>
                <button class="dummy-fill" onclick="fillDummy(\'siswa\',\'10001\',\'password\')">Isi</button>
            </div>
        </div>
    </div>
</div>

<script>
function setRole(role) {
    document.getElementById(\'roleInput\').value = role;
    document.querySelectorAll(\'.role-tab\').forEach(t => t.classList.remove(\'active\'));
    event.target.classList.add(\'active\');

    const label = document.getElementById(\'loginLabel\');
    const input = document.getElementById(\'loginInput\');
    const hint  = document.getElementById(\'loginHint\');

    if (role === \'siswa\') {
        label.textContent = \'NIS\';
        input.placeholder = \'Nomor Induk Siswa\';
        hint.textContent  = \'Masukkan NIS untuk login sebagai siswa.\';
    } else {
        label.textContent = \'Email\';
        input.placeholder = \'Email address\';
        hint.textContent  = \'Masukkan email untuk login.\';
    }
}

function fillDummy(role, login, password) {
    document.getElementById(\'roleInput\').value = role;
    document.querySelectorAll(\'.role-tab\').forEach(t => {
        t.classList.toggle(\'active\', t.textContent.toLowerCase() === role);
    });

    const label = document.getElementById(\'loginLabel\');
    const hint  = document.getElementById(\'loginHint\');
    const input = document.getElementById(\'loginInput\');
    if (role === \'siswa\') {
        label.textContent = \'NIS\';
        input.placeholder = \'Nomor Induk Siswa\';
        hint.textContent  = \'Masukkan NIS untuk login sebagai siswa.\';
    } else {
        label.textContent = \'Email\';
        input.placeholder = \'Email address\';
        hint.textContent  = \'Masukkan email untuk login.\';
    }

    input.value = login;
    document.querySelector(\'input[name="password"]\').value = password;
}
</script>
</body>
</html>''')

print("login.blade.php written successfully")
PYEOF