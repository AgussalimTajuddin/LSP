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
  .profile-section{background:radial-gradient(ellipse at 8% 30%,rgba(29,106,118,.34),transparent 36%),radial-gradient(ellipse at 92% 78%,rgba(223,185,93,.13),transparent 30%),linear-gradient(135deg,#07182d 0%,#0b2947 56%,#124c5a 100%);padding-bottom:96px}
  .profile-section-head{max-width:760px;margin:0 auto 38px}
  .profile-section-head .kicker{width:fit-content;display:inline-flex;padding:8px 13px;border:1px solid rgba(223,185,93,.34);border-radius:999px;background:rgba(255,255,255,.07);color:#f0d47a;font-size:10px;letter-spacing:.14em}
  .profile-section-head h2{margin:16px 0 12px;color:#fff;font-size:clamp(32px,3vw,42px);letter-spacing:-.035em;line-height:1.12}
  .profile-section-head p{max-width:650px;margin:0 auto;color:#c4d5de;font-size:15px;line-height:1.75;text-align:center}
  .profile-columns{gap:22px}
  .scope-card,.organization-card{min-width:0;padding:28px;border:1px solid rgba(255,255,255,.72);border-radius:22px;background:linear-gradient(145deg,#fff 0%,#f8fbfc 100%);box-shadow:0 22px 55px rgba(2,15,34,.22);color:var(--ink)}
  .profile-card-heading{display:flex;align-items:center;gap:14px;margin-bottom:22px}
  .profile-card-icon{display:grid;place-items:center;width:50px;height:50px;flex:none;border:1px solid #d5e9e7;border-radius:16px;background:linear-gradient(145deg,#e9f5f3,#f7fbfa);color:var(--teal)}
  .profile-card-kicker{display:block;margin-bottom:5px;color:var(--teal);font-size:9px;font-weight:800;letter-spacing:.15em}
  .profile-card-heading h3{margin:0;color:var(--navy);font:800 21px/1.2 "Manrope",sans-serif;text-align:left}
  .scope-grid{margin:0;gap:12px}
  .scope-item{display:grid;grid-template-columns:40px minmax(0,1fr);grid-template-rows:auto auto;align-content:start;column-gap:12px;row-gap:4px;min-width:0;padding:15px;border:1px solid #e5edef;border-radius:15px;background:linear-gradient(145deg,#fff,#f8fbfb);text-align:left;transition:transform .2s ease,border-color .2s ease,box-shadow .2s ease}
  .scope-item:hover{transform:translateY(-3px);border-color:#b9d8d5;box-shadow:0 10px 24px rgba(17,67,78,.08)}
  .scope-item i{grid-column:1;grid-row:1/3;display:grid;place-items:center;width:40px;height:40px;margin:0;border:1px solid #d7eae7;border-radius:12px;background:#edf7f5;color:var(--teal)}
  .scope-item strong{grid-column:2;grid-row:1;align-self:end;margin:0;color:var(--navy);font-size:12px;line-height:1.35}
  .scope-item p{grid-column:2;grid-row:2;margin:0;color:#6b7b88;font-size:11px;line-height:1.5}
  .organization-card{padding:28px}
  .org-head{padding:18px 20px;border:1px solid rgba(255,255,255,.12);border-radius:16px;background:linear-gradient(120deg,#0b2947,#15596a);text-align:left}
  .org-role{display:block;color:#6b7c8a;font-size:10px;font-weight:700;letter-spacing:.03em}
  .org-head .org-role{color:#c8dce2}
  .org-head strong{margin-top:7px;color:white;font:700 16px/1.35 "Manrope",sans-serif}
  .org-branch{max-width:none;margin:12px 0 0;padding:15px 18px;border:1px solid #dcebe9;border-radius:14px;background:#f0f7f6;text-align:left}
  .org-branch strong{display:block;margin-top:4px;color:var(--navy);font:800 14px/1.4 "Manrope",sans-serif}
  .org-grid{gap:10px;margin-top:10px}
  .org-grid div{padding:13px 14px;border:1px solid #e6edef;border-radius:13px;background:#fff;text-align:left}
  .org-grid strong{margin-bottom:5px;color:var(--navy);font-size:11px;line-height:1.4}
  .org-grid span{display:block;color:#6b7b88;font-size:10px;line-height:1.45}
  .institution-info-card{margin-top:22px;border:1px solid rgba(255,255,255,.76);border-radius:22px;background:#fff;box-shadow:0 24px 60px rgba(2,15,34,.2)}
  .institution-info-tabs{gap:6px;padding:9px;border-bottom:1px solid #e3ebed;background:#f2f6f7}
  .institution-info-tab{display:flex;align-items:center;justify-content:center;min-height:54px;border-radius:13px;color:#536879;font-size:14px;transition:background .2s ease,color .2s ease,box-shadow .2s ease}
  .institution-info-tab:hover{background:#e5efef;color:var(--navy)}
  .institution-info-tab.is-active{background:linear-gradient(120deg,#0b2947,#15596a);color:#fff;box-shadow:0 7px 18px rgba(11,41,71,.18)}
  .institution-info-content{padding:30px clamp(18px,4vw,42px) 36px}
  .vision-statement{position:relative;overflow:hidden;padding:28px 32px;border:1px solid #d8e9e7;border-radius:18px;background:linear-gradient(130deg,#f1f8f7,#f4f7fc);text-align:left}
  .vision-statement:after{position:absolute;right:18px;bottom:-50px;color:rgba(29,106,118,.08);content:"“";font:800 190px/1 "Manrope",sans-serif;pointer-events:none}
  .vision-statement strong{position:relative;z-index:1;color:var(--teal);font-size:10px;letter-spacing:.13em}
  .vision-statement p{position:relative;z-index:1;max-width:840px;margin:12px 0 0;color:var(--navy);font-size:clamp(20px,2.3vw,27px);line-height:1.45}
  .mission-content{margin-top:26px}
  .mission-content h3{margin:0 0 13px;color:var(--navy);font:800 13px/1.4 "Manrope",sans-serif;letter-spacing:.1em}
  .mission-content ul{grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;max-width:none}
  .mission-content li{display:flex;flex-direction:column;align-items:flex-start;gap:14px;min-width:0;padding:18px;border:1px solid #e3ebed;border-radius:15px;background:#fff;box-shadow:0 8px 22px rgba(14,48,68,.05);font-size:13px;line-height:1.6}
  .mission-content li svg{width:34px;height:34px;margin:0;padding:7px;border-radius:11px;background:#edf7f5;color:var(--teal)}
  .institution-info-title{color:var(--navy)}
  .institution-info-title svg{color:var(--teal)}
  .conflict-notice{border-color:#f0d98f;background:#fff9e9}
  .services-section{padding:86px 0 100px;background:linear-gradient(180deg,#fff 0%,#f5f8f9 100%)}
  .services-section .services-head{align-items:flex-end;gap:36px;margin-bottom:30px}
  .services-head .kicker{color:var(--teal);font-size:10px;letter-spacing:.14em}
  .services-section .services-head h2{max-width:600px;margin:10px 0 0;color:var(--navy);font-size:clamp(30px,3.2vw,42px);letter-spacing:-.035em;line-height:1.12}
  .services-intro{display:flex;align-items:center;justify-content:flex-end;gap:22px;max-width:500px}
  .services-intro p{max-width:310px;margin:0;color:#6c7d89;font-size:13px;line-height:1.65}
  .services-section .section-head .section-link{display:inline-flex;align-items:center;gap:7px;color:var(--teal);font-size:12px;font-weight:800}
  .services-section .section-head .section-link:hover{color:var(--navy)}
  .services-section .feature-grid{grid-template-columns:repeat(6,minmax(0,1fr));gap:16px}
  .services-section .feature{grid-column:span 2;display:flex;flex-direction:column;align-items:flex-start;min-width:0;min-height:220px;padding:24px;border:1px solid #e3ebed;border-radius:20px;background:linear-gradient(150deg,#fff 0%,#f9fbfc 100%);box-shadow:0 12px 30px rgba(14,48,68,.06);overflow:hidden;transition:transform .22s ease,border-color .22s ease,box-shadow .22s ease}
  .services-section .feature:before{position:absolute;top:0;left:24px;width:42px;height:3px;border-radius:0 0 4px 4px;background:linear-gradient(90deg,var(--teal),var(--gold));content:""}
  .services-section .feature:after{position:absolute;top:-50px;right:-55px;width:130px;height:130px;border-radius:50%;background:radial-gradient(circle,rgba(142,203,203,.16),transparent 70%);content:"";pointer-events:none}
  .services-section .feature:hover{transform:translateY(-5px);border-color:#b8d7d4;box-shadow:0 20px 38px rgba(14,48,68,.12)}
  .services-section .feature:focus-visible{outline:3px solid rgba(29,106,118,.35);outline-offset:3px}
  .feature-index{position:absolute;top:20px;right:20px;padding:5px 9px;border:1px solid #e7eeee;border-radius:999px;background:#f6faf9;color:#81919c;font-size:10px;font-weight:800;letter-spacing:.08em}
  .services-section .feature-icon{position:relative;z-index:1;display:grid;place-items:center;width:50px;height:50px;margin-bottom:23px;border:1px solid #d9eae8;border-radius:15px;background:#edf7f5;color:var(--teal)}
  .services-section .feature h3{margin:0 30px 9px 0;color:var(--navy);font:800 17px/1.3 "Manrope",sans-serif}
  .services-section .feature p{max-width:34ch;margin:0;color:#6c7d89;font-size:12px;line-height:1.65}
  .services-section .feature-arrow{right:20px;bottom:20px;left:auto;display:grid;place-items:center;width:34px;height:34px;border-radius:50%;background:#edf4f5;color:var(--navy);transition:transform .2s ease,background .2s ease,color .2s ease}
  .services-section .feature:hover .feature-arrow{transform:translateX(3px);background:var(--navy);color:#fff}
  @media(max-width:980px){
    .mission-content ul{grid-template-columns:repeat(2,minmax(0,1fr))}
    .mission-content li:last-child{grid-column:1/-1}
    .services-section .services-head{align-items:flex-start;gap:18px}
    .services-intro{align-items:flex-start;flex-direction:column;gap:12px}
    .services-section .feature-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
    .services-section .feature{grid-column:auto}
  }
  @media(max-width:640px){
    .profile-section{padding-bottom:68px}
    .profile-section-head{margin-bottom:26px}
    .profile-section-head h2{font-size:clamp(28px,7vw,34px)}
    .profile-section-head p{font-size:13px}
    .profile-columns{gap:14px}
    .scope-card,.organization-card{padding:20px;border-radius:18px}
    .profile-card-heading{gap:11px;margin-bottom:17px}
    .profile-card-icon{width:44px;height:44px;border-radius:14px}
    .profile-card-heading h3{font-size:18px}
    .scope-grid{grid-template-columns:1fr;gap:9px}
    .scope-item{padding:13px}
    .org-head{padding:16px}
    .org-head strong{font-size:14px}
    .institution-info-card{margin-top:15px;border-radius:18px}
    .institution-info-tabs{gap:3px;padding:6px}
    .institution-info-tab{min-height:48px;padding:8px 5px;font-size:11px}
    .institution-info-content{padding:18px 14px 22px}
    .vision-statement{padding:21px 19px}
    .vision-statement p{font-size:20px}
    .vision-statement:after{right:2px;font-size:150px}
    .mission-content{margin-top:20px}
    .mission-content ul{grid-template-columns:1fr;gap:9px}
    .mission-content li{flex-direction:row;align-items:flex-start;padding:14px;font-size:12px}
    .mission-content li:last-child{grid-column:auto}
    .mission-content li svg{width:30px;height:30px;flex:none}
    .services-section{padding:62px 0 72px}
    .services-section .services-head{display:grid;gap:14px;margin-bottom:22px}
    .services-section .services-head h2{font-size:clamp(27px,7vw,34px)}
    .services-intro{gap:10px}
    .services-intro p{font-size:12px}
    .services-section .feature-grid{grid-template-columns:1fr;gap:11px}
    .services-section .feature{min-height:190px;padding:21px;border-radius:17px}
    .services-section .feature-icon{width:46px;height:46px;margin-bottom:18px}
  }
  @media(max-width:420px){
    .org-grid{grid-template-columns:1fr}
    .institution-info-tab{font-size:10px}
  }
  @media(prefers-reduced-motion:reduce){
    .scope-item,.services-section .feature,.services-section .feature-arrow{transition:none}
  }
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
      <div class="kicker">PROFIL LEMBAGA</div>
      <h2>Mengenal LSP-P1 SMKN 2 Kolaka</h2>
      <p>Ruang lingkup, struktur, visi-misi, dan komitmen mutu lembaga sertifikasi kami.</p>
    </div>
    <div class="profile-columns">
      <div class="scope-card">
        <div class="profile-card-heading">
          <div class="profile-card-icon"><i data-lucide="shield-check" width="21"></i></div>
          <div><span class="profile-card-kicker">RUANG LINGKUP</span><h3>Tugas & Wewenang</h3></div>
        </div>
        <div class="scope-grid">
          <div class="scope-item"><i data-lucide="clipboard-check" width="17"></i><strong>Pelaksana Uji Kompetensi</strong><p>Menyusun MUK dan melaksanakan asesmen secara objektif.</p></div>
          <div class="scope-item"><i data-lucide="warehouse" width="17"></i><strong>Verifikasi Tempat Uji</strong><p>Memverifikasi dan menetapkan laboratorium/bengkel sebagai TUK.</p></div>
          <div class="scope-item"><i data-lucide="users" width="17"></i><strong>Pengelolaan Asesor</strong><p>Menugaskan asesor kompetensi sesuai skema dan ketidakberpihakan.</p></div>
          <div class="scope-item"><i data-lucide="award" width="17"></i><strong>Penerbitan Sertifikat</strong><p>Menerbitkan sertifikat kompetensi berlogo Garuda BNSP.</p></div>
        </div>
      </div>
      <div class="organization-card">
        <div class="profile-card-heading">
          <div class="profile-card-icon"><i data-lucide="network" width="21"></i></div>
          <div><span class="profile-card-kicker">TATA KELOLA</span><h3>Struktur Organisasi</h3></div>
        </div>
        <div class="org-head"><span class="org-role">Ketua Dewan Pengarah</span><strong>Mustari Muhammad, S.Pd., MM</strong></div>
        <div class="org-branch"><span class="org-role">Ketua LSP-P1</span><strong>Sufah Koduku, S.Pd.</strong></div>
        <div class="org-grid">
          <div><strong>Manager Mutu</strong><span>Muh. Awal, S.Pd.</span></div>
          <div><strong>Manager Sertifikasi</strong><span>Darius Barung Galugu, S.Pd.</span></div>
          <div><strong>Manager Administrasi</strong><span>Kabul Rachmad, S.Pd.</span></div>
          <div><strong>Komite Skema</strong><span>Tim TSM</span></div>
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
<section class="section services-section" aria-labelledby="services-title">
  <div class="container">
    <div class="section-head services-head">
      <div>
        <div class="kicker">LAYANAN SERTIFIKASI</div>
        <h2 id="services-title">Panduan kompetensi dari persiapan hingga sertifikasi.</h2>
      </div>
      <div class="services-intro">
        <p>Temukan informasi skema, persyaratan, asesmen, dan layanan sertifikasi LSP-P1.</p>
        <a class="section-link" href="{{ route('layanan') }}">Jelajahi layanan <i data-lucide="arrow-right" width="15"></i></a>
      </div>
    </div>
    <div class="feature-grid">
      <a class="feature" href="{{ route('skema') }}"><span class="feature-index" aria-hidden="true">01</span><div class="feature-icon"><i data-lucide="clipboard-list" width="22"></i></div><h3>Skema & TUK</h3><p>Kenali skema Teknik Sepeda Motor, unit kompetensi, dan lokasi uji.</p><i class="feature-arrow" data-lucide="arrow-right" width="16"></i></a>
      <a class="feature" href="{{ route('alur') }}"><span class="feature-index" aria-hidden="true">02</span><div class="feature-icon"><i data-lucide="shield-check" width="22"></i></div><h3>Persyaratan Asesmen</h3><p>Siapkan berkas dan pahami tahapan asesmen secara transparan.</p><i class="feature-arrow" data-lucide="arrow-right" width="16"></i></a>
      <a class="feature" href="{{ route('layanan') }}#pendaftaran"><span class="feature-index" aria-hidden="true">03</span><div class="feature-icon"><i data-lucide="file-plus-2" width="22"></i></div><h3>Pendaftaran UJK</h3><p>Ajukan permohonan sertifikasi kompetensi sesuai skema pilihan.</p><i class="feature-arrow" data-lucide="arrow-right" width="16"></i></a>
      <a class="feature" href="{{ route('layanan') }}#jadwal"><span class="feature-index" aria-hidden="true">04</span><div class="feature-icon"><i data-lucide="calendar-days" width="22"></i></div><h3>Jadwal & Unduhan</h3><p>Temukan informasi jadwal asesmen dan dokumen pendukung.</p><i class="feature-arrow" data-lucide="arrow-right" width="16"></i></a>
      <a class="feature" href="{{ route('layanan') }}#cek-status"><span class="feature-index" aria-hidden="true">05</span><div class="feature-icon"><i data-lucide="search-check" width="22"></i></div><h3>Pelacakan Sertifikasi</h3><p>Pantau perkembangan berkas dan hasil sertifikasi Anda.</p><i class="feature-arrow" data-lucide="arrow-right" width="16"></i></a>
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
