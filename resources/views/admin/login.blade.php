<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk Admin | LSP-P1 SMKN 2 Kolaka</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('favicon.jpeg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;padding:24px;background:linear-gradient(135deg,#07182d,#123c55 62%,#1d6a76);font-family:"DM Sans",sans-serif;color:#10233a}.login-card{width:min(100%,440px);padding:38px;border:1px solid rgba(255,255,255,.55);border-radius:24px;background:rgba(255,255,255,.96);box-shadow:0 28px 80px rgba(0,0,0,.24)}.brand{display:flex;align-items:center;gap:12px;margin-bottom:32px}.brand img{width:50px;height:50px;object-fit:cover;border-radius:50%;border:1px solid #dfe7ea}.brand strong,.brand small{display:block}.brand strong{font:800 13px Manrope,sans-serif;letter-spacing:.02em}.brand small{margin-top:4px;color:#718091;font-size:11px}.eyebrow{color:#267b7b;font-size:10px;font-weight:800;letter-spacing:.15em;text-transform:uppercase}.login-card h1{margin:8px 0;font:800 30px Manrope,sans-serif}.intro{margin:0 0 25px;color:#718091;font-size:13px;line-height:1.6}.field{margin:16px 0}.field label{display:block;margin-bottom:7px;font-size:12px;font-weight:700}.field input{width:100%;height:46px;padding:0 13px;border:1px solid #d9e2e8;border-radius:10px;background:#fff;color:#10233a;font:inherit}.field input:focus{outline:3px solid rgba(39,125,133,.14);border-color:#267b7b}.remember{display:flex;align-items:center;gap:8px;margin:17px 0;color:#586878;font-size:12px}.remember input{accent-color:#176673}.submit{width:100%;height:48px;margin-top:8px;border:0;border-radius:11px;background:#0d3551;color:white;font:700 13px "DM Sans",sans-serif;cursor:pointer}.submit:hover{background:#14556a}.error{margin-top:7px;color:#a52e38;font-size:11px}.alert{margin-bottom:18px;padding:12px;border-radius:10px;background:#fff0f0;color:#9e2832;font-size:12px}.back{display:block;margin-top:20px;text-align:center;color:#516575;font-size:12px;text-decoration:none}.back:hover{color:#176673}@media(max-width:480px){.login-card{padding:28px 22px}}
    </style>
</head>
<body>
    <main class="login-card">
        <div class="brand">
            <img src="{{ asset('lsp-p1-logo.jpeg') }}" alt="Logo LSP-P1 SMKN 2 Kolaka">
            <div><strong>LSP-P1 SMKN 2 KOLAKA</strong><small>Panel pengelolaan sertifikasi</small></div>
        </div>
        <div class="eyebrow">Area Administrator</div>
        <h1>Selamat datang</h1>
        <p class="intro">Masuk untuk mengelola pendaftar dan memperbarui status sertifikasi kompetensi.</p>

        @if ($errors->any())
            <div class="alert" role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login.store') }}">
            @csrf
            <div class="field">
                <label for="email">Email administrator</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
                @error('email')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label for="password">Kata sandi</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required>
                @error('password')<div class="error">{{ $message }}</div>@enderror
            </div>
            <label class="remember"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
            <button class="submit" type="submit">Masuk ke Dashboard</button>
        </form>
        <a class="back" href="{{ route('certification.index') }}">Kembali ke website</a>
    </main>
</body>
</html>
