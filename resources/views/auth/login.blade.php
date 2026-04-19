<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SiPengaduan</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --p950:#1a0533; --p900:#2d0a5e; --p800:#4a1080; --p700:#6d1fa8;
            --p500:#9c3de8; --p400:#b96af0; --p300:#d4a1f7; --p100:#f3e8fd;
            --accent:#e040fb; --white:#fff;
            --gray100:#f3eeff; --gray200:#e8dffa;
            --text-dark:#1a0533; --text-muted:#7c6a99;
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family:'DM Sans',sans-serif;
            background:var(--p950); min-height:100vh;
            display:flex; align-items:center; justify-content:center;
            overflow:hidden; position:relative;
        }
        .orb { position:fixed; border-radius:50%; filter:blur(80px); opacity:0.4; pointer-events:none; animation:float 8s ease-in-out infinite; }
        .orb1 { width:500px; height:500px; background:var(--p700); top:-150px; left:-150px; }
        .orb2 { width:400px; height:400px; background:var(--accent); bottom:-100px; right:-100px; animation-delay:3s; }
        .orb3 { width:250px; height:250px; background:var(--p500); top:40%; left:60%; animation-delay:1.5s; }
        @keyframes float { 0%,100%{transform:translate(0,0) scale(1)} 50%{transform:translate(20px,-20px) scale(1.05)} }
        .grid-bg {
            position:fixed; inset:0; pointer-events:none;
            background-image:linear-gradient(rgba(156,61,232,0.07) 1px,transparent 1px),linear-gradient(90deg,rgba(156,61,232,0.07) 1px,transparent 1px);
            background-size:40px 40px;
        }
        .wrap {
            position:relative; z-index:10; display:flex;
            width:880px; max-width:95vw;
            background:rgba(255,255,255,0.03); border:1px solid rgba(156,61,232,0.2);
            border-radius:24px; backdrop-filter:blur(20px); overflow:hidden;
            box-shadow:0 40px 80px rgba(0,0,0,0.5),inset 0 1px 0 rgba(255,255,255,0.05);
            animation:slideUp 0.7s cubic-bezier(0.16,1,0.3,1) both;
        }
        @keyframes slideUp { from{opacity:0;transform:translateY(40px)} to{opacity:1;transform:none} }

        /* LEFT */
        .left {
            flex:1; padding:56px 48px;
            background:linear-gradient(145deg,var(--p800),var(--p950));
            display:flex; flex-direction:column; justify-content:space-between;
            position:relative; overflow:hidden;
        }
        .left::before { content:''; position:absolute; inset:0; background:radial-gradient(ellipse at 30% 60%,rgba(224,64,251,0.2),transparent 60%); }
        .brand { display:flex; align-items:center; gap:14px; position:relative; z-index:1; }
        .brand-icon { width:46px; height:46px; background:linear-gradient(135deg,var(--p400),var(--accent)); border-radius:14px; display:flex; align-items:center; justify-content:center; font-size:21px; box-shadow:0 8px 24px rgba(224,64,251,0.35); }
        .brand-name { font-family:'Syne',sans-serif; font-weight:800; font-size:15px; color:white; line-height:1.2; }
        .brand-name span { color:var(--p300); font-weight:400; font-size:12px; display:block; }
        .copy { position:relative; z-index:1; }
        .copy h1 { font-family:'Syne',sans-serif; font-weight:800; font-size:36px; line-height:1.1; color:white; margin-bottom:14px; }
        .copy h1 em { color:var(--p300); font-style:normal; }
        .copy p { color:rgba(255,255,255,0.5); font-size:14px; line-height:1.7; max-width:270px; }
        .stats { position:relative; z-index:1; display:flex; gap:28px; }
        .stat-num { font-family:'Syne',sans-serif; font-weight:700; font-size:24px; color:white; }
        .stat-lbl { font-size:11px; color:rgba(255,255,255,0.4); text-transform:uppercase; letter-spacing:1px; }

        /* RIGHT */
        .right { width:390px; padding:52px 44px; background:white; display:flex; flex-direction:column; justify-content:center; }
        .login-title { font-family:'Syne',sans-serif; font-weight:800; font-size:26px; color:var(--text-dark); margin-bottom:4px; }
        .login-sub { color:var(--text-muted); font-size:14px; margin-bottom:32px; }
        .alert-error { background:#fef2f2; border:1px solid #fecaca; color:#dc2626; border-radius:10px; padding:12px 14px; font-size:13px; margin-bottom:20px; }
        .form-group { margin-bottom:18px; }
        .form-label { display:block; font-size:11px; font-weight:500; text-transform:uppercase; letter-spacing:0.8px; color:var(--text-muted); margin-bottom:7px; }
        .form-input {
            width:100%; padding:12px 15px; border:1.5px solid var(--gray200); border-radius:11px;
            font-size:14px; font-family:'DM Sans',sans-serif; color:var(--text-dark); background:var(--gray100);
            outline:none; transition:all 0.2s;
        }
        .form-input:focus { border-color:var(--p500); background:white; box-shadow:0 0 0 4px rgba(156,61,232,0.1); }
        .btn-login {
            width:100%; padding:13px; border-radius:12px;
            background:linear-gradient(135deg,var(--p700),var(--accent));
            color:white; border:none; cursor:pointer;
            font-family:'Syne',sans-serif; font-weight:700; font-size:15px;
            box-shadow:0 8px 24px rgba(156,61,232,0.4); transition:all 0.25s; margin-top:6px;
        }
        .btn-login:hover { transform:translateY(-2px); box-shadow:0 12px 32px rgba(156,61,232,0.5); }
        .footer-note { text-align:center; margin-top:22px; font-size:12px; color:var(--text-muted); }

        @media(max-width:680px) { .left{display:none} .right{width:100%;padding:40px 28px} }
    </style>
</head>
<body>
<div class="orb orb1"></div>
<div class="orb orb2"></div>
<div class="orb orb3"></div>
<div class="grid-bg"></div>

<div class="wrap">
    <div class="left">
        <div class="brand">
            <div class="brand-icon">📣</div>
            <div class="brand-name">SiPengaduan <span>Sistem Pengaduan Siswa</span></div>
        </div>
        <div class="copy">
            <h1>Suara Siswa<br><em>Didengar</em></h1>
            <p>Platform pengaduan resmi sekolah. Sampaikan keluhan Anda dengan aman, cepat, dan terpercaya.</p>
        </div>
        <div class="stats">
            <div><div class="stat-num">248</div><div class="stat-lbl">Pengaduan</div></div>
            <div><div class="stat-num">96%</div><div class="stat-lbl">Ditangani</div></div>
            <div><div class="stat-num">3hr</div><div class="stat-lbl">Rata-rata</div></div>
        </div>
    </div>
    <div class="right">
        <div class="login-title">Masuk</div>
        <div class="login-sub">Gunakan akun sekolah Anda</div>
        @if(session('error'))
            <div class="alert-error">⚠️ {{ session('error') }}</div>
        @endif
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Username</label>
                <input class="form-input" type="text" name="username" required autofocus placeholder="Masukkan username" value="{{ old('username') }}">
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input class="form-input" type="password" name="password" required placeholder="Masukkan password">
            </div>
            <button type="submit" class="btn-login">Masuk →</button>
        </form>
        <div class="footer-note">Lupa password? Hubungi admin sekolah</div>
    </div>
</div>
</body>
</html>