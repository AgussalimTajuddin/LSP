<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Admin | LSP-P1 SMKN 2 Kolaka</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('favicon.jpeg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        :root{--navy:#0b2944;--teal:#176673;--mint:#e8f4f2;--ink:#172b3b;--muted:#758492;--line:#e4eaee;--bg:#f4f7f8}*{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--ink);font-family:"DM Sans",sans-serif}.shell{min-height:100vh;display:grid;grid-template-columns:250px minmax(0,1fr)}aside{display:flex;flex-direction:column;min-height:100vh;padding:25px 18px;background:linear-gradient(165deg,#081b30,#103b52 70%,#145b65);color:#fff}.brand{display:flex;align-items:center;gap:11px;padding:3px 8px 28px;border-bottom:1px solid rgba(255,255,255,.13)}.brand img{width:42px;height:42px;object-fit:cover;border-radius:50%;background:#fff}.brand strong,.brand small{display:block}.brand strong{font:800 11px Manrope,sans-serif}.brand small{margin-top:4px;color:#b8cbd5;font-size:9px}.nav-label{margin:25px 10px 10px;color:#91acba;font-size:9px;font-weight:800;letter-spacing:.14em;text-transform:uppercase}.nav-item{display:flex;align-items:center;gap:11px;padding:12px 13px;border-radius:10px;color:#d4e0e5;font-size:12px;font-weight:600;text-decoration:none}.nav-item.active,.nav-item:hover{background:rgba(255,255,255,.12);color:#fff}.nav-icon{width:19px;text-align:center;font-size:16px}.side-bottom{margin-top:auto;padding-top:20px;border-top:1px solid rgba(255,255,255,.13)}.side-bottom form{margin:0}.logout{width:100%;padding:11px 13px;border:0;border-radius:9px;background:rgba(255,255,255,.09);color:white;text-align:left;font:600 12px "DM Sans",sans-serif;cursor:pointer}.logout:hover{background:rgba(255,255,255,.16)}main{min-width:0}.topbar{height:76px;padding:0 clamp(20px,4vw,48px);display:flex;align-items:center;justify-content:space-between;background:#fff;border-bottom:1px solid var(--line)}.crumb{color:var(--muted);font-size:11px}.crumb strong{color:var(--ink)}.user-chip{display:flex;align-items:center;gap:10px;font-size:12px;font-weight:700}.avatar{display:grid;place-items:center;width:34px;height:34px;border-radius:50%;background:var(--mint);color:var(--teal);font-weight:800}.content{max-width:1450px;margin:auto;padding:36px clamp(20px,4vw,48px) 55px}.heading{display:flex;align-items:flex-end;justify-content:space-between;gap:20px;margin-bottom:25px}.eyebrow{color:var(--teal);font-size:10px;font-weight:800;letter-spacing:.14em;text-transform:uppercase}.heading h1{margin:7px 0 6px;font:800 clamp(24px,3vw,34px) Manrope,sans-serif}.heading p{margin:0;color:var(--muted);font-size:12px;line-height:1.6}.stat-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px;margin-bottom:24px}.stat{display:flex;align-items:center;gap:16px;padding:20px 22px;border:1px solid var(--line);border-radius:15px;background:#fff;box-shadow:0 7px 22px rgba(14,40,58,.04)}.stat-icon{display:grid;place-items:center;width:46px;height:46px;border-radius:13px;background:#e8f4f2;color:var(--teal);font-size:20px}.stat.pending .stat-icon{background:#fff5df;color:#a77110}.stat label{display:block;color:var(--muted);font-size:11px}.stat strong{display:block;margin-top:3px;font:800 24px Manrope,sans-serif}.notice{margin:0 0 18px;padding:13px 15px;border-radius:10px;background:#eaf7ed;color:#28663b;font-size:12px}.alert{margin:0 0 18px;padding:13px 15px;border-radius:10px;background:#fff0f0;color:#9e2832;font-size:12px}.panel{overflow:hidden;border:1px solid var(--line);border-radius:15px;background:#fff;box-shadow:0 7px 22px rgba(14,40,58,.04)}.panel-head{display:flex;align-items:center;justify-content:space-between;gap:16px;padding:20px 22px;border-bottom:1px solid var(--line)}.panel-head h2{margin:0;font:800 16px Manrope,sans-serif}.panel-head p{margin:5px 0 0;color:var(--muted);font-size:11px}.table-wrap{overflow-x:auto}table{width:100%;border-collapse:collapse;min-width:940px}th,td{padding:14px 16px;border-bottom:1px solid #edf1f3;text-align:left;vertical-align:middle}th{background:#fbfcfc;color:#778694;font-size:9px;font-weight:800;letter-spacing:.08em;text-transform:uppercase}td{font-size:11px}tbody tr:last-child td{border-bottom:0}.person{font-weight:700}.subtext{display:block;margin-top:4px;color:var(--muted);font-size:10px}.reg{font-weight:700;color:#245d68}.badge{display:inline-flex;padding:6px 9px;border-radius:999px;background:#eaf4f5;color:#22636c;font-size:9px;font-weight:800}.update-form{display:flex;align-items:center;gap:7px}.update-form select{min-width:155px;height:34px;padding:0 9px;border:1px solid #dce5e9;border-radius:7px;background:white;color:var(--ink);font:10px "DM Sans",sans-serif}.update-form button,.next-button{height:34px;padding:0 11px;border:0;border-radius:7px;background:var(--navy);color:white;font-size:10px;font-weight:700;white-space:nowrap;cursor:pointer}.update-form button:hover,.next-button:hover{background:var(--teal)}.empty{text-align:center;padding:45px 20px;color:var(--muted);font-size:12px}.pagination{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:16px 20px;border-top:1px solid var(--line);color:var(--muted);font-size:10px}.next-button{display:inline-flex;align-items:center;text-decoration:none}.footer-note{margin-top:18px;color:#8a97a2;font-size:10px}.mobile-brand{display:none}@media(max-width:850px){.shell{grid-template-columns:74px minmax(0,1fr)}aside{padding:20px 10px}.brand{justify-content:center;padding:2px 0 24px}.brand img{width:40px;height:40px}.brand>div,.nav-label,.nav-item span:last-child,.logout span{display:none}.nav-item{justify-content:center;padding:13px 8px}.nav-icon{font-size:18px}.logout{text-align:center;padding:12px 8px}.logout:before{content:"↪";font-size:16px}.content{padding-top:27px}}@media(max-width:600px){.shell{display:block}.shell>aside{display:none}.topbar{height:64px;padding:0 16px}.mobile-brand{display:flex;align-items:center;gap:8px;font:800 11px Manrope,sans-serif}.mobile-brand img{width:32px;height:32px;object-fit:cover;border-radius:50%}.crumb{display:none}.content{padding:24px 14px 35px}.heading{display:block}.heading p{max-width:340px}.stat-grid{gap:10px}.stat{gap:10px;padding:15px 12px}.stat-icon{width:38px;height:38px;font-size:17px}.stat strong{font-size:20px}.stat label{font-size:9px}.panel-head{align-items:flex-start;padding:17px 15px}.panel-head p{max-width:210px;line-height:1.5}.pagination{padding:13px 14px}.user-chip{font-size:10px}}@media(max-width:390px){.stat-grid{grid-template-columns:1fr}}
    </style>
</head>
<body>
<div class="shell">
    <aside>
        <a class="brand" href="{{ route('admin.dashboard') }}">
            <img src="{{ asset('lsp-p1-logo.jpeg') }}" alt="Logo LSP-P1">
            <div><strong>LSP-P1 SMKN 2 KOLAKA</strong><small>Admin sertifikasi</small></div>
        </a>
        <div class="nav-label">Menu utama</div>
        <a class="nav-item active" href="{{ route('admin.dashboard') }}"><span class="nav-icon">▦</span><span>Dashboard</span></a>
        <a class="nav-item" href="{{ route('certification.index') }}"><span class="nav-icon">↗</span><span>Lihat website</span></a>
        <div class="side-bottom">
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="logout" type="submit"><span>Keluar dari panel</span></button>
            </form>
        </div>
    </aside>
    <main>
        <header class="topbar">
            <div class="mobile-brand"><img src="{{ asset('lsp-p1-logo.jpeg') }}" alt=""><span>LSP-P1 Admin</span></div>
            <div class="crumb">Panel Admin <span aria-hidden="true">/</span> <strong>Dashboard</strong></div>
            <div class="user-chip"><span>{{ auth()->user()->name }}</span><span class="avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span></div>
        </header>
        <section class="content">
            <div class="heading">
                <div>
                    <div class="eyebrow">Ringkasan sertifikasi</div>
                    <h1>Dashboard pendaftar</h1>
                    <p>Pantau pendaftaran dan perbarui status asesmen dengan mudah.</p>
                </div>
            </div>

            @if (session('success'))
                <div class="notice" role="status">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert" role="alert">{{ $errors->first() }}</div>
            @endif

            <div class="stat-grid">
                <article class="stat">
                    <div class="stat-icon" aria-hidden="true">♙</div>
                    <div><label>Total pendaftar</label><strong>{{ number_format($totalApplicants, 0, ',', '.') }}</strong></div>
                </article>
                <article class="stat pending">
                    <div class="stat-icon" aria-hidden="true">◷</div>
                    <div><label>Perlu verifikasi</label><strong>{{ number_format($pendingApplicants, 0, ',', '.') }}</strong></div>
                </article>
            </div>

            <section class="panel" aria-labelledby="applicants-heading">
                <div class="panel-head">
                    <div><h2 id="applicants-heading">Data pendaftar</h2><p>Perbarui status untuk menampilkan informasi terbaru pada pelacakan asesi.</p></div>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                        <tr><th>Nomor registrasi</th><th>Asesi</th><th>Program &amp; kelas</th><th>Tanggal daftar</th><th>Status saat ini</th><th>Ubah status</th></tr>
                        </thead>
                        <tbody>
                        @forelse ($applicants as $applicant)
                            <tr>
                                <td><span class="reg">{{ $applicant['registration_number'] ?? '—' }}</span><span class="subtext">NISN {{ $applicant['nisn'] ?? '—' }}</span></td>
                                <td><span class="person">{{ $applicant['name'] ?? '—' }}</span><span class="subtext">{{ $applicant['email'] ?? '—' }}</span></td>
                                <td>{{ $applicant['scheme'] ?? '—' }}<span class="subtext">{{ $applicant['class'] ?? '—' }}</span></td>
                                <td>{{ isset($applicant['created_at']) ? \Illuminate\Support\Carbon::parse($applicant['created_at'])->format('d M Y') : '—' }}</td>
                                <td><span class="badge">{{ $applicant['status'] ?? 'Belum ada status' }}</span></td>
                                <td>
                                    <form class="update-form" method="POST" action="{{ route('admin.applicants.status', ['registrationNumber' => $applicant['registration_number'] ?? '']) }}">
                                        @csrf
                                        <select name="status" aria-label="Status baru untuk {{ $applicant['name'] ?? 'pendaftar' }}" required>
                                            <option value="" disabled selected>Pilih status</option>
                                            @foreach ($statuses as $status)
                                                <option value="{{ $status }}">{{ $status }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit">Simpan</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td class="empty" colspan="6">Belum ada data pendaftar.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($nextPageToken)
                    <div class="pagination">
                        <span>Menampilkan hingga {{ count($applicants) }} pendaftar pada halaman ini.</span>
                        <a class="next-button" href="{{ route('admin.dashboard', ['pageToken' => $nextPageToken]) }}">Muat berikutnya <span aria-hidden="true">&nbsp;→</span></a>
                    </div>
                @endif
            </section>
            <p class="footer-note">Perubahan status tersimpan di Firestore dan dapat dilihat oleh asesi melalui halaman pelacakan.</p>
        </section>
    </main>
</div>
</body>
</html>
