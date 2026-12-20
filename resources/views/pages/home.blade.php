@extends('layouts.app')
@section('title','Beranda — LSP-P1 SMKN 2 Kolaka')
@section('styles')
<style>
:root{--section-curve:60px}
.hero{min-height:590px;background-image:linear-gradient(120deg,rgba(7,24,45,.96) 0%,rgba(7,38,67,.82) 48%,rgba(21,84,98,.60) 100%),url("{{ asset('bg-hero.jpeg') }}");background-size:cover;background-position:center;color:white;border-radius:0 0 42px 0;overflow:hidden}.hero-grid{min-height:590px;display:grid;grid-template-columns:1.05fr .95fr;align-items:center;gap:45px}.hero h1{font-family:"Manrope",sans-serif;font-size:58px;line-height:1.02;margin:18px 0}.hero h1 span{color:#b6d1d4}.hero p{max-width:580px;color:#c9d6df;line-height:1.75}.hero-actions{display:flex;gap:10px;margin-top:24px}.hero-panel{position:relative;border:1px solid rgba(184,231,238,.24);background:linear-gradient(145deg,rgba(174,220,225,.20),rgba(89,151,168,.11));border-radius:18px;padding:20px;backdrop-filter:blur(18px);-webkit-backdrop-filter:blur(18px);box-shadow:0 28px 70px rgba(2,14,28,.28),inset 0 1px 0 rgba(255,255,255,.12);overflow:hidden}.hero-panel:before{content:"";position:absolute;width:220px;height:220px;border-radius:50%;right:-120px;top:-130px;background:rgba(255,255,255,.07);filter:blur(2px)}
.cert-header{display:flex;align-items:center;justify-content:center;gap:12px;position:relative}.cert-icon{width:46px;height:46px;border-radius:12px;background:#d9b94d;color:#263a49;display:grid;place-items:center;flex:none}.cert-title{text-align:right}.cert-title strong{display:block;font-family:"Manrope",sans-serif;font-size:16px;line-height:1.15}.cert-title span{display:block;color:#b9cfe0;font-size:9px;margin-top:5px}.scheme-badge{border:1px solid rgba(173,224,225,.22);background:rgba(111,179,181,.18);border-radius:10px;padding:9px 10px;color:#bfe7a7;font-family:"Manrope",sans-serif;font-size:11px;font-weight:800;text-align:center;flex:none}
.cert-benefits{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px;margin-top:16px}.benefit-row{display:flex;flex-direction:column;align-items:center;justify-content:flex-start;gap:8px;min-height:126px;padding:12px 10px;border:1px solid rgba(188,225,226,.14);border-radius:11px;background:rgba(7,36,69,.18);font-size:9px;line-height:1.45;text-align:center;color:#edf5f7;box-shadow:inset 0 1px 0 rgba(255,255,255,.035)}.benefit-row i{width:26px;height:26px;border:1px solid rgba(188,225,226,.28);border-radius:50%;color:#e1c760;display:grid;place-items:center;background:rgba(255,255,255,.04);flex:none}.cert-status{margin-top:14px;padding:12px;border:1px solid rgba(188,225,226,.14);border-radius:11px;background:rgba(7,36,69,.18);display:flex;align-items:center;justify-content:space-between;gap:12px}.cert-status-copy{max-width:130px;color:#b5c4d0;font-family:"Manrope",sans-serif;font-size:9px;line-height:1.45;text-align:left}.track-button{min-height:40px;border:0;border-radius:8px;padding:9px 14px;background:#2468ce;color:white;font-size:10px;font-weight:800;display:inline-flex;align-items:center;gap:6px}
.stats-intro{padding-top:44px;padding-bottom:14px;text-align:center}.stats-intro .kicker{justify-content:center}.stats-intro h2{font-family:"Manrope",sans-serif;font-size:28px;margin:8px 0 6px}.stats-intro p{color:var(--muted);font-size:11px;margin:0}.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin-top:0;margin-bottom:0;position:relative;z-index:10}.stat{position:relative;background:white;border:1px solid var(--line);border-radius:14px;padding:18px 16px 16px 68px;min-height:82px;overflow:hidden;box-shadow:0 18px 44px rgba(21,48,89,.10)}.stat-header{position:absolute;left:0;top:0;bottom:0;width:52px;display:grid;place-items:center;color:white}.stat-header.navy{background:#102b5c}.stat-header.teal{background:#1d6a76}.stat-header.mint{background:#78b1b3}.stat-header.gold{background:#d6b15b}.stat strong{display:block}.stat span{font-size:9px;color:var(--muted)}.stats+.section{padding:96px 0 112px}.feature-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;margin:0}.feature{position:relative;min-height:170px;border:1px solid var(--line);border-radius:12px;padding:16px 14px;background:white}.feature h3{font-family:"Manrope",sans-serif;font-size:12px;line-height:1.25;margin:14px 0 7px}.feature p{color:var(--muted);font-size:8px;line-height:1.55;margin:0}.feature-icon{width:38px;height:38px;border-radius:9px;background:#edf6f5;color:var(--teal);display:grid;place-items:center}.feature-arrow{position:absolute;left:14px;bottom:12px;color:var(--navy)}
.profile-section{background:linear-gradient(120deg,#0b1f44,#153a70 68%,#1d5da6);color:white;padding:72px 0}.profile-section .kicker{display:flex;margin:auto;color:#f3cb68}.profile-section-head{text-align:center;max-width:720px;margin:0 auto 28px}.profile-section-head h2{font-family:"Manrope",sans-serif;font-size:34px;line-height:1.15;margin:10px 0}.profile-section-head p{font-size:11px;line-height:1.7;color:#d1deeb}.profile-columns{display:grid;grid-template-columns:1.08fr .92fr;gap:16px}.scope-card,.organization-card{background:white;color:var(--ink);border-radius:14px;padding:22px}.scope-card h3,.organization-card h3{font-family:"Manrope",sans-serif;text-align:center;font-size:17px;margin:0 0 16px}.scope-grid{display:grid;grid-template-columns:1fr 1fr;gap:9px}.scope-item{border:1px solid #edf1f5;border-radius:10px;padding:11px;text-align:center}.scope-item i{color:#2367d1}.scope-item strong{display:block;font-size:9px;margin:7px 0 4px}.scope-item p{color:var(--muted);font-size:8px;line-height:1.5;margin:0}.scope-actions{display:flex;justify-content:space-between;gap:8px;margin-top:12px}.scope-actions div{flex:1;text-align:center;border:1px solid #edf1f5;border-radius:8px;padding:9px;font-size:8px;color:var(--muted)}.organization-card{padding:18px}.org-head{background:#102b5c;color:white;text-align:center;border-radius:10px;padding:10px;font-size:9px}.org-head strong{display:block;font-size:11px;margin-top:4px}.org-branch{margin:10px auto 0;max-width:88%;border:1px solid #edf1f5;border-radius:10px;padding:10px;text-align:center;font-size:9px}.org-branch strong{display:block;font-size:10px}.org-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:8px;margin-top:10px}.org-grid div{border:1px solid #edf1f5;border-radius:8px;padding:9px;font-size:8px;text-align:center}.org-grid strong{display:block;font-size:8px}.vision-box{margin-top:16px;border:1px solid #edf1f5;border-radius:10px;padding:12px;text-align:center}.vision-box .kicker{justify-content:center}.vision-box strong{display:block;font-size:12px;margin:7px 0}.vision-box p{color:var(--muted);font-size:8px;line-height:1.6}.quality-list{display:grid;gap:7px;margin-top:10px}.quality-list div{display:flex;gap:7px;border:1px solid #edf1f5;border-radius:8px;padding:8px;font-size:8px}.quality-list i{color:#2367d1;flex:none}
@media(max-width:980px){.hero-grid{grid-template-columns:1fr}.hero-panel{display:none}.hero h1{font-size:48px}.stats{grid-template-columns:repeat(2,1fr)}.feature-grid{grid-template-columns:repeat(3,minmax(0,1fr))}}
@media(max-width:640px){.hero-grid{min-height:520px}.hero h1{font-size:38px}.hero-actions{flex-direction:column}.hero-actions .btn{width:100%}.stats{grid-template-columns:repeat(2,1fr)}.feature-grid{grid-template-columns:1fr}}
.hero{border-radius:0 0 var(--section-curve) var(--section-curve)}.stats{position:relative;z-index:1;margin-bottom:16px}.profile-section{position:relative;margin-top:-80px;border-radius:0;overflow:hidden;padding-top:calc(72px + var(--section-curve))}.profile-section:before{content:"";position:absolute;top:0;left:0;width:100%;height:calc(var(--section-curve) + var(--section-curve));background:#fff;border-radius:0 0 var(--section-curve) var(--section-curve);pointer-events:none;z-index:0}.profile-section>.container{position:relative;z-index:1}
.profile-section-head{max-width:900px;margin-bottom:34px}.profile-section-head h2{font-size:clamp(34px,2.8vw,40px)}.profile-section-head p{font-size:15px;text-align:justify}.profile-columns{grid-template-columns:repeat(2,minmax(0,1fr));gap:20px;align-items:stretch}.scope-card,.organization-card{border-radius:16px;padding:24px}.scope-card{display:flex;flex-direction:column}.scope-card h3,.organization-card h3{font-size:22px;margin-bottom:20px}.scope-grid{margin-top:auto;margin-bottom:auto;gap:14px}.scope-item{padding:18px 16px}.scope-item strong{font-size:14px;margin:9px 0 6px}.scope-item p{font-size:12px;line-height:1.55}.scope-actions{gap:10px;margin-top:16px}.scope-actions div{padding:12px 10px;font-size:11px}.organization-card{padding:24px}.org-head{padding:14px;font-size:12px}.org-head strong{font-size:15px}.org-branch{margin-top:12px;padding:12px;font-size:12px}.org-branch strong{font-size:14px}.org-grid{gap:10px;margin-top:12px}.org-grid div{padding:12px;font-size:11px}.org-grid strong{font-size:12px}.vision-box{padding:14px}.vision-box strong{font-size:15px}.vision-box p{font-size:11px}.quality-list{gap:8px;margin-top:12px}.quality-list div{gap:8px;padding:10px;font-size:11px}
@media(max-width:1100px){.profile-columns{grid-template-columns:1fr}}
.hero-grid.container{width:min(1320px,calc(100% - 8px))}.hero h1{font-size:68px}.hero p{font-size:18px}.hero-grid>.kicker{font-size:11px}.hero-actions .btn{min-height:48px;padding:12px 18px;font-size:12px}
@media(max-width:980px){.hero h1{font-size:56px}.hero p{font-size:17px}}
@media(max-width:640px){.hero h1{font-size:42px}.hero p{font-size:15px}}
@media(max-width:640px){.profile-section-head h2{font-size:28px}.profile-section-head p{font-size:13px}.scope-card h3,.organization-card h3{font-size:20px}.scope-item strong{font-size:13px}.scope-item p,.org-head,.org-branch,.org-grid div,.vision-box p,.quality-list div{font-size:11px}}
.profile-section-head{padding-top:18px;text-align:center}.profile-section-head .kicker{font-size:11px;justify-content:center}.profile-section-head h2{font-size:clamp(36px,3vw,44px)}.profile-section-head p{font-size:16px;text-align:center}
@media(max-width:640px){.profile-section-head h2{font-size:32px}.profile-section-head p{font-size:15px}}
.hero-panel{padding:22px}.cert-icon{width:52px;height:52px}.cert-title strong{font-size:19px}.cert-title span{font-size:11px}.scheme-badge{padding:10px 12px;font-size:13px}.cert-benefits{gap:10px;margin-top:18px}.benefit-row{min-height:146px;padding:14px 12px;gap:10px;font-size:12px;line-height:1.5}.benefit-row i{width:30px;height:30px}.benefit-row i svg{width:16px;height:16px}.cert-status{margin-top:16px;padding:14px;gap:14px}.cert-status-copy{max-width:200px;font-size:12px;line-height:1.5}.track-button{min-height:44px;padding:11px 16px;font-size:12px;gap:8px}.track-button i{width:16px;height:16px}
.section .section-head .kicker{font-size:11px}.section .section-head h2{font-size:40px;line-height:1.2}.section .section-head p{font-size:15px;line-height:1.65}.section .section-head .section-link{font-size:15px;white-space:nowrap}.section .feature{min-height:190px;padding:20px}.section .feature-icon{width:44px;height:44px}.section .feature-icon svg{width:22px;height:22px}.section .feature h3{font-size:16px;line-height:1.3;margin:14px 0 8px}.section .feature p{font-size:12px;line-height:1.6}.section .feature-arrow{width:18px;height:18px;left:18px;bottom:16px}
@media(max-width:980px){.section .section-head h2{font-size:36px}}
@media(max-width:640px){.section .section-head h2{font-size:32px}.section .section-head p{font-size:14px}.section .section-head>div:last-child{display:grid!important;gap:12px!important}.section .feature{min-height:184px}.section .feature h3{font-size:16px}.section .feature p{font-size:13px}}
.hero-grid.container{width:min(1320px,calc(100% - 48px))}
 .institution-info-card{margin-top:28px;border:1px solid #dfe7ef;border-radius:18px;background:white;color:var(--ink);overflow:hidden;box-shadow:0 18px 44px rgba(6,24,46,.16)}
 .institution-info-tabs{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px;padding:8px;background:#f4f7fa;border-bottom:1px solid #dfe7ef}
 .institution-info-tab{min-height:56px;padding:12px 16px;border:0;border-radius:12px;background:transparent;color:#34465b;font-family:"Manrope",sans-serif;font-size:15px;font-weight:800;line-height:1.35;cursor:pointer;transition:background .2s,color .2s}
 .institution-info-tab:hover{background:#e8eef5}.institution-info-tab.is-active{background:#102b5c;color:white;box-shadow:0 4px 12px rgba(16,43,92,.18)}.institution-info-tab:focus-visible{outline:3px solid #d9b94d;outline-offset:2px}
 .institution-info-content{padding:30px clamp(18px,4vw,48px) 36px}.institution-info-panel{max-width:940px;margin:0 auto;text-align:center}.institution-info-panel[hidden]{display:none}
 .vision-statement{padding:20px 24px;border:2px solid #d9e8fc;border-radius:16px;background:#f2f7ff}.vision-statement strong{color:#245ac4;font-size:14px;letter-spacing:.04em}.vision-statement p{margin:8px 0 0;font-family:"Manrope",sans-serif;font-size:22px;font-weight:700;line-height:1.45}
 .mission-content{margin-top:20px} .mission-content h3{margin:0 0 12px;color:#526174;font-size:15px;letter-spacing:.04em}.mission-content ul{display:grid;gap:12px;max-width:850px;margin:0 auto;padding:0;list-style:none}.mission-content li{display:flex;align-items:flex-start;gap:14px;text-align:left;font-size:17px;line-height:1.55}.mission-content li svg{width:20px;height:20px;margin-top:3px;color:#d99400;flex:none}
 .institution-info-title{display:flex;align-items:center;justify-content:center;gap:12px;margin:0 0 16px;font-family:"Manrope",sans-serif;font-size:21px;line-height:1.35}.institution-info-title svg{width:24px;height:24px;color:#0a9b70;flex:none}.institution-info-panel>p{max-width:900px;margin:14px auto;color:#26384d;font-size:18px;line-height:1.7}.impartiality-title svg{color:#d99400}.conflict-notice{max-width:880px;margin:20px auto 0;padding:18px 22px;border:2px solid #ffdc72;border-radius:15px;background:#fffbeb;color:#75420c;font-size:16px;line-height:1.6}
 @media(max-width:640px){.institution-info-card{margin-top:20px;border-radius:15px}.institution-info-tabs{gap:4px;padding:6px}.institution-info-tab{min-height:52px;padding:10px 6px;font-size:13px}.institution-info-content{padding:20px 16px 24px}.vision-statement{padding:18px 14px}.vision-statement strong{font-size:12px}.vision-statement p{font-size:18px}.mission-content{margin-top:18px}.mission-content li{gap:10px;font-size:15px}.institution-info-title{gap:8px;font-size:18px}.institution-info-panel>p{font-size:16px}.conflict-notice{padding:15px;font-size:14px}}
 @media(max-width:380px){.institution-info-tab{font-size:12px}}
 @media(max-width:640px){:root{--section-curve:16px}}
 @media(max-width:640px){.stat{min-height:76px;padding:12px 12px 12px 56px}.stat-header{width:44px}.stat strong{font-size:16px;line-height:1.2}.stat span{font-size:10px;line-height:1.35}.stats{gap:8px;margin-bottom:16px}.profile-section{margin-top:-16px}}
  .hero h1{font-size:clamp(32px,2.5vw,36px);line-height:1.08;max-width:740px}
  @media(max-width:980px){.hero h1{font-size:clamp(32px,3.5vw,36px)}}
  @media(max-width:640px){.hero h1{font-size:clamp(19.2px,5.36vw,20.8px);line-height:1.12}.hero p{font-size:11.2px;line-height:1.65}}
</style>
@endsection
@section('content')
<section class="hero">
  <div class="container hero-grid">
    <div>
      <div class="kicker">Lembaga Sertifikasi Profesi Pihak Pertama</div>
      <h1>Mencetak Lulusan Kompeten &amp; <span>Berdaya Saing Global</span> Bersama LSP-P1 SMKN 2 Kolaka</h1>
      <p>LSP-P1 SMKN 2 Kolaka membantu peserta didik membuktikan kompetensi Teknik Sepeda Motor melalui proses asesmen objektif, transparan, dan berstandar nasional.</p>
      <div class="hero-actions">
        <a class="btn btn-light" href="{{ route('layanan') }}#pendaftaran">Daftar Uji Kompetensi <i data-lucide="arrow-right" width="15"></i></a>
        <a class="btn btn-outline-light" href="{{ route('skema') }}">Lihat Skema</a>
      </div>
    </div>
    <aside class="hero-panel" aria-label="Ringkasan Sertifikasi Kompetensi">
      <div class="cert-header">
        <div class="cert-icon"><i data-lucide="shield" width="24"></i></div>
        <div class="cert-title"><strong>Sertifikasi<br>Kompetensi</strong><span>Pengakuan<br>kompetensi kerja</span></div>
        <div class="scheme-badge">Skema<br>TSM</div>
      </div>
      <div class="cert-benefits">
        <div class="benefit-row"><i data-lucide="badge-check" width="14"></i><span>Mendukung pengakuan kompetensi peserta didik pada bidang Teknik Sepeda Motor.</span></div>
        <div class="benefit-row"><i data-lucide="circle-check" width="14"></i><span>Mendorong kesiapan lulusan memasuki dunia kerja bidang otomotif.</span></div>
        <div class="benefit-row"><i data-lucide="circle-check" width="14"></i><span>Diases langsung oleh Asesor skema Teknik Sepeda Motor di TUK Bengkel Teknik Sepeda Motor SMKN 2 Kolaka.</span></div>
      </div>
      <div class="cert-status">
        <div class="cert-status-copy">Sudah mendaftar UJK? Pantau status berkas &amp; jadwal Anda</div>
        <a class="track-button" href="{{ route('layanan') }}#cek-status">Lacak Status <i data-lucide="arrow-right" width="14"></i></a>
      </div>
    </aside>
  </div>
</section>
<div class="container stats-intro"><div class="kicker">Layanan Sertifikasi</div><h2>Kompetensi yang terukur dan diakui.</h2><p>Temukan ringkasan skema, asesor, lokasi uji, dan pengakuan sertifikasi secara ringkas.</p></div>
<div class="container stats"><div class="stat"><div class="stat-header navy"><i data-lucide="layers-3" width="20"></i></div><strong>1 Skema</strong><span>Teknik Sepeda Motor</span></div><div class="stat"><div class="stat-header teal"><i data-lucide="user-check" width="20"></i></div><strong>1 Asesor</strong><span>Skema TSM</span></div><div class="stat"><div class="stat-header mint"><i data-lucide="warehouse" width="20"></i></div><strong>1 TUK</strong><span>Bengkel TSM</span></div><div class="stat"><div class="stat-header gold"><i data-lucide="badge-check" width="20"></i></div><strong>BNSP</strong><span>Sertifikat Kompetensi</span></div></div>
<section class="profile-section">
  <div class="container">
    <div class="profile-section-head">
      <div class="kicker">LEMBAGA SERTIFIKASI PROFESI</div>
      <h2>Profil, Kebijakan Mutu & Struktur Organisasi</h2>
      <p>LSP-P1 SMKN 2 Kolaka didirikan oleh satuan pendidikan untuk menyelenggarakan uji kompetensi dan menerbitkan sertifikat kompetensi bagi peserta didik.</p>
    </div>
    <div class="profile-columns">
      <div class="scope-card">
        <h3>Tugas, Wewenang & Ruang Lingkup LSP-P1</h3>
        <div class="scope-grid">
          <div class="scope-item"><i data-lucide="clipboard-check" width="17"></i><strong>Pelaksana Uji Kompetensi</strong><p>Menyusun MUK dan melaksanakan asesmen secara objektif.</p></div>
          <div class="scope-item"><i data-lucide="warehouse" width="17"></i><strong>Verifikasi Tempat Uji</strong><p>Memverifikasi dan menetapkan laboratorium/bengkel sebagai TUK.</p></div>
          <div class="scope-item"><i data-lucide="users" width="17"></i><strong>Pengelolaan Asesor</strong><p>Menugaskan asesor kompetensi sesuai skema dan ketidakberpihakan.</p></div>
          <div class="scope-item"><i data-lucide="award" width="17"></i><strong>Penerbitan Sertifikat</strong><p>Menerbitkan sertifikat kompetensi berlogo Garuda BNSP.</p></div>
        </div>
      </div>
      <div class="organization-card">
        <h3>Struktur Organisasi</h3>
        <div class="org-head">Ketua Dewan Pengarah<strong>Mustari Muhammad, S.Pd., MM</strong></div>
        <div class="org-branch"><strong>Ketua LSP-P1</strong><span>Sufah Koduku, S.Pd.</span></div>
        <div class="org-grid">
          <div><strong>Manager Mutu</strong><br>Muh. Awal, S.Pd.</div>
          <div><strong>Manager Sertifikasi</strong><br>Darius Barung Galugu, S.Pd.</div>
          <div><strong>Manager Administrasi</strong><br>Kabul Rachmad, S.Pd.</div>
          <div><strong>Komite Skema</strong><br>Tim TSM</div>
        </div>
      </div>
    </div>
    <div class="institution-info-card" data-profile-tabs>
      <div class="institution-info-tabs" role="tablist" aria-label="Informasi profil dan kebijakan lembaga">
        <button class="institution-info-tab is-active" id="tab-vision" type="button" role="tab" aria-selected="true" aria-controls="panel-vision" tabindex="0">Visi & Misi</button>
        <button class="institution-info-tab" id="tab-quality" type="button" role="tab" aria-selected="false" aria-controls="panel-quality" tabindex="-1">Kebijakan Mutu</button>
        <button class="institution-info-tab" id="tab-impartiality" type="button" role="tab" aria-selected="false" aria-controls="panel-impartiality" tabindex="-1">Ketidak&shy;berpihakan</button>
      </div>
      <div class="institution-info-content">
        <section class="institution-info-panel" id="panel-vision" role="tabpanel" aria-labelledby="tab-vision" tabindex="0">
          <div class="vision-statement">
            <strong>VISI LSP-P1 SMKN 2 KOLAKA</strong>
            <p>“Menjadikan Lembaga Sertifikasi Profesi sebagai lembaga independen yang terpercaya, kompeten, berdaya saing global dan siap kerja.”</p>
          </div>
          <div class="mission-content">
            <h3>MISI LEMBAGA</h3>
            <ul>
              <li><i data-lucide="circle-check"></i><span>Mendukung pengembangan dan pembangunan profesi yang kompeten dan profesional.</span></li>
              <li><i data-lucide="circle-check"></i><span>Mendukung pengembangan profesi sebagai satu pilar dalam membangun sumber daya manusia Indonesia.</span></li>
              <li><i data-lucide="circle-check"></i><span>Mengembangkan jaringan dan kerja sama yang sinergis dengan pemangku kepentingan.</span></li>
            </ul>
          </div>
        </section>
        <section class="institution-info-panel" id="panel-quality" role="tabpanel" aria-labelledby="tab-quality" tabindex="0" hidden>
          <h3 class="institution-info-title"><i data-lucide="shield-check"></i>Kebijakan Mutu LSP-P1 SMKN 2 Kolaka</h3>
          <p>Lembaga Sertifikasi Profesi bertekad menerapkan dan memelihara proses mutu sesuai dengan pedoman BNSP 201 dan ketentuan yang berlaku.</p>
          <p>Seluruh personel LSP-P1 SMKN 2 Kolaka berkomitmen untuk menyelenggarakan uji kompetensi secara profesional, objektif, transparan, dan berorientasi pada peningkatan mutu layanan sertifikasi.</p>
        </section>
        <section class="institution-info-panel" id="panel-impartiality" role="tabpanel" aria-labelledby="tab-impartiality" tabindex="0" hidden>
          <h3 class="institution-info-title impartiality-title"><i data-lucide="scale"></i><span>Pernyataan Ketidakberpihakan<br>(Impartiality)</span></h3>
          <p>LSP-P1 SMKN 2 Kolaka menjamin bahwa keputusan sertifikasi didasarkan semata-mata pada bukti objektif kompetensi yang ditunjukkan asesi selama proses asesmen.</p>
          <div class="conflict-notice"><strong>Aturan Konflik Kepentingan:</strong> Guru mata pelajaran produktif yang mengajar langsung peserta didik di kelas tertentu dilarang menguji asesi yang sama tanpa mekanisme silang asesor / pengendalian ketidakberpihakan yang ditetapkan Komite Skema.</div>
        </section>
      </div>
    </div>
  </div>
</section>
<section class="section">
  <div class="container">
    <div class="section-head" style="align-items:center">
      <div>
        <div class="kicker" style="color:#2c7a80">Our services</div>
        <h2 style="max-width:520px">Panduan Sertifikasi untuk Setiap Tahap Anda.</h2>
      </div>
      <div style="display:flex;align-items:center;gap:36px">
        <p style="max-width:360px;margin:0">Temukan layanan mulai dari persiapan berkas, pemilihan skema, pelaksanaan asesmen, hingga pelacakan sertifikat kompetensi.</p>
        <a class="section-link" href="{{ route('layanan') }}">Lihat semua layanan <i data-lucide="arrow-right" width="13"></i></a>
      </div>
    </div>
    <div class="feature-grid">
      <a class="feature" href="{{ route('skema') }}"><div class="feature-icon"><i data-lucide="clipboard-list" width="20"></i></div><h3>Skema &<br>TUK</h3><p>Skema TSM, unit kompetensi, dan lokasi uji.</p><i class="feature-arrow" data-lucide="arrow-right" width="14"></i></a>
      <a class="feature" href="{{ route('alur') }}"><div class="feature-icon"><i data-lucide="shield-check" width="20"></i></div><h3>Persyaratan<br>Asesmen</h3><p>Berkas wajib dan proses asesmen objektif.</p><i class="feature-arrow" data-lucide="arrow-right" width="14"></i></a>
      <a class="feature" href="{{ route('layanan') }}#pendaftaran"><div class="feature-icon"><i data-lucide="file-plus-2" width="20"></i></div><h3>Pendaftaran<br>UJK</h3><p>Ajukan permohonan sertifikasi secara digital.</p><i class="feature-arrow" data-lucide="arrow-right" width="14"></i></a>
      <a class="feature" href="{{ route('layanan') }}#jadwal"><div class="feature-icon"><i data-lucide="calendar-days" width="20"></i></div><h3>Jadwal &<br>Unduhan</h3><p>Pantau jadwal dan unduh formulir resmi.</p><i class="feature-arrow" data-lucide="arrow-right" width="14"></i></a>
      <a class="feature" href="{{ route('layanan') }}#cek-status"><div class="feature-icon"><i data-lucide="search-check" width="20"></i></div><h3>Cek Status<br>Asesi</h3><p>Lacak berkas, hasil, dan sertifikat kompetensi.</p><i class="feature-arrow" data-lucide="arrow-right" width="14"></i></a>
    </div>
  </div>
</section>
@endsection
@section('scripts')
<script>
document.querySelectorAll('[data-profile-tabs]').forEach((tabCard) => {
    const tabs = Array.from(tabCard.querySelectorAll('[role="tab"]'));
    const panels = tabs.map((tab) => tabCard.querySelector(`#${tab.getAttribute('aria-controls')}`));

    const activateTab = (activeIndex, moveFocus) => {
        tabs.forEach((tab, index) => {
            const isActive = index === activeIndex;
            tab.setAttribute('aria-selected', String(isActive));
            tab.tabIndex = isActive ? 0 : -1;
            tab.classList.toggle('is-active', isActive);
            panels[index].hidden = !isActive;
        });

        if (moveFocus) {
            tabs[activeIndex].focus();
        }
    };

    tabs.forEach((tab, index) => {
        tab.addEventListener('click', () => activateTab(index, false));
        tab.addEventListener('keydown', (event) => {
            let nextIndex = index;

            if (event.key === 'ArrowRight') {
                nextIndex = (index + 1) % tabs.length;
            } else if (event.key === 'ArrowLeft') {
                nextIndex = (index - 1 + tabs.length) % tabs.length;
            } else if (event.key === 'Home') {
                nextIndex = 0;
            } else if (event.key === 'End') {
                nextIndex = tabs.length - 1;
            } else {
                return;
            }

            event.preventDefault();
            activateTab(nextIndex, true);
        });
    });
});
</script>
@endsection
