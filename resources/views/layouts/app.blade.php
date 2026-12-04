<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title','Om Megashree Pharmaceuticals')</title>
<meta name="description" content="@yield('meta_description', \App\Models\Setting::getValue('meta_description', 'Leading pharmaceutical manufacturer in Nepal producing quality medicines under cGMP standards.'))">
<meta name="keywords" content="@yield('meta_keywords', \App\Models\Setting::getValue('meta_keywords', 'pharmaceutical, Nepal, medicines, manufacturing, cGMP'))">
<meta property="og:title" content="@yield('og_title', \App\Models\Setting::getValue('meta_title', 'Om Megashree Pharmaceuticals'))">
<meta property="og:description" content="@yield('og_description', \App\Models\Setting::getValue('meta_description', 'Leading pharmaceutical manufacturer in Nepal producing quality medicines under cGMP standards.'))">
<meta property="og:image" content="@yield('og_image', \App\Models\Setting::getValue('og_image', '/images/og-default.jpg'))">
<meta property="og:type" content="website">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="@yield('og_title', \App\Models\Setting::getValue('meta_title', 'Om Megashree Pharmaceuticals'))">
<meta name="twitter:description" content="@yield('og_description', \App\Models\Setting::getValue('meta_description', 'Leading pharmaceutical manufacturer in Nepal producing quality medicines under cGMP standards.'))">
<meta name="twitter:image" content="@yield('og_image', \App\Models\Setting::getValue('og_image', '/images/og-default.jpg'))">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Sora:wght@600;700&family=Noto+Sans+Devanagari:wght@500&display=swap" rel="stylesheet">
@vite(['resources/css/app.css','resources/js/app.js'])
<style>
  a{text-decoration:none}
  a:hover{text-decoration:none}
  .dropdown:hover .dropdown-menu{display:block}
  .dropdown-menu{display:none}
  .card-hover{transition:transform .2s,box-shadow .2s,border-color .2s}
  .card-hover:hover{transform:translateY(-4px);box-shadow:0 12px 28px rgba(0,0,0,.06);border-color:#B3305A}
  .btn-primary{background:#B3305A;color:#fff;padding:12px 28px;border-radius:999px;font-weight:600;font-size:14px;text-decoration:none;display:inline-block;border:none;cursor:pointer}
  .btn-outline{border:1.5px solid #B3305A;color:#B3305A;padding:11px 28px;border-radius:999px;font-weight:600;font-size:14px;text-decoration:none;display:inline-block;background:transparent}
  .btn-outline:hover{background:#B3305A;color:#fff}
  .form-input{width:100%;height:46px;border:1px solid #EBDDE1;border-radius:12px;padding:0 16px;font-size:14px;box-sizing:border-box;background:#FBF8F9;color:#5A4E50}
  .form-input:focus{border-color:#B3305A;outline:none}
  .form-label{font-size:13px;font-weight:600;display:block;margin-bottom:6px;color:#5A4E50}
  img{max-width:100%;height:auto;display:block}
  .container{width:100%;max-width:1440px;margin:0 auto;padding:0 20px;box-sizing:border-box}
  header .menu-toggle{display:none}
  .desktop-nav{display:flex}
@media (max-width:1024px){
  .container{padding:0 40px}
  header{padding:0 40px}
  [style*="padding:88px 80px"],[style*="padding:72px 80px"],[style*="padding:56px 80px"],[style*="padding:0 80px"]{padding-left:40px!important;padding-right:40px!important}
  [style*="margin:0 80px"],[style*="margin:0 80px 72px"],[style*="margin:0 80px 88px"]{margin-left:40px!important;margin-right:40px!important}
  h1{font-size:48px!important}
  h2{font-size:32px!important}
}
@media (max-width:768px){
  .container{padding:0 20px}
  header{padding:0 20px!important;height:auto!important}
  .menu-toggle{display:flex!important;margin-left:auto}
  .desktop-nav{display:none!important;position:absolute!important;top:80px;left:0;right:0;background:#fff;flex-direction:column;padding:20px;border-bottom:1px solid #EBDDE1;gap:0;z-index:60;width:100%}
  .desktop-nav.open{display:flex!important}
  .desktop-nav a,.desktop-nav .dropdown>a{padding:12px 0;border-bottom:1px solid #F3F3F5;font-size:16px;display:block;width:100%}
  .desktop-contact{display:none!important}
  .desktop-nav .dropdown-menu{position:static!important;box-shadow:none!important;border:none!important;padding:0!important;width:100%!important;min-width:auto!important;background:#FBF8F9}
  .desktop-nav .dropdown-menu a{padding:10px 20px!important;font-size:14px!important;color:#5A4E50}
  .desktop-nav .dropdown-menu.show{display:block}
  [style*="grid-template-columns:repeat(5,"],[style*="grid-template-columns:repeat(4,"],[style*="grid-template-columns:repeat(3,"],[style*="grid-template-columns:repeat(2,"]{grid-template-columns:1fr!important}
  [style*="padding:88px 80px"],[style*="padding:72px 80px"],[style*="padding:56px 80px"],[style*="padding:44px"],[style*="padding:36px"],[style*="padding:56px 80px 56px"],[style*="padding:40px 80px"],[style*="padding:0 80px 40px"],[style*="padding:0 80px 72px"],[style*="padding:0 80px 88px"],[style*="padding:0 80px"]{padding-left:20px!important;padding-right:20px!important}
  [style*="margin:0 80px"],[style*="margin:56px 80px"],[style*="margin:0 80px 72px"],[style*="margin:0 80px 88px"],[style*="margin:56px 80px 24px"],[style*="margin:72px 80px 24px"]{margin-left:0!important;margin-right:0!important}
  h1{font-size:34px!important;line-height:1.2!important}
  h2{font-size:26px!important;line-height:1.3!important}
  footer{padding:40px 20px!important;display:flex;flex-direction:column!important;gap:24px!important}
}
@media (max-width:480px){
  h1{font-size:28px!important}
  h2{font-size:22px!important}
  header{height:auto;padding:12px 20px}
  [style*="padding:88px 80px"],[style*="padding:72px 80px"],[style*="padding:56px 80px"],[style*="padding:44px"],[style*="padding:36px"],[style*="padding:56px 80px 56px"],[style*="padding:40px 80px"],[style*="padding:0 80px 40px"],[style*="padding:0 80px 72px"],[style*="padding:0 80px 88px"],[style*="padding:0 80px"]{padding-left:16px!important;padding-right:16px!important}
  [style*="margin:0 80px"],[style*="margin:56px 80px"],[style*="margin:0 80px 72px"],[style*="margin:0 80px 88px"],[style*="margin:56px 80px 24px"],[style*="margin:72px 80px 24px"]{margin-left:0!important;margin-right:0!important}
}
  @media (max-width:480px){
    h1{font-size:28px!important}
    h2{font-size:22px!important}
    header{height:auto;padding:12px 20px}
    .menu-toggle{margin-left:auto}
    [style*="padding:56px 80px"],[style*="padding:56px 80px 48px"],[style*="padding:0 80px"],[style*="padding:72px 80px"],[style*="padding:88px 80px"],[style*="padding:44px"],[style*="padding:36px"],[style*="padding:56px 80px 56px"],[style*="padding:40px 80px"],[style*="padding:0 80px 40px"],[style*="padding:0 80px 72px"],[style*="padding:0 80px 88px"]{padding-left:16px!important;padding-right:16px!important}
    [style*="margin:0 80px"],[style*="margin:56px 80px"],[style*="margin:0 80px 72px"],[style*="margin:0 80px 88px"],[style*="margin:56px 80px 24px"],[style*="margin:72px 80px 24px"]{margin-left:0!important;margin-right:0!important}
    [style*="grid-template-columns:repeat(3,"],[style*="grid-template-columns:repeat(4,"],[style*="grid-template-columns:repeat(2,"]{grid-template-columns:1fr!important}
    [style*="flex-direction:row"],[style*="gap:48px"],[style*="gap:64px"]{flex-direction:column!important}
    [style*="height:420px"],[style*="height:440px"],[style*="height:260px"],[style*="height:280px"],[style*="height:340px"],[style*="height:220px"],[style*="height:200px"]{height:auto!important;max-height:200px!important}
    [style*="position:sticky;top:24px"]{position:static!important}
  }
</style>
</head>
<body style="margin:0;font-family:Inter,system-ui,sans-serif;color:#2E2627;background:#FBF8F9">
<div style="background:#1E4D63;color:#fff;font-size:13px;padding:10px 20px;display:flex;flex-wrap:wrap;gap:16px;justify-content:space-between;align-items:center">
  <div style="display:flex;gap:28px;flex-wrap:wrap;color:#fff"><a href="tel:+977015244310" style="color:#fff">01-5244310</a><a href="mailto:info@ommegashree.com" style="color:#fff">info@ommegashree.com</a></div>
  <div style="display:flex;gap:24px;align-items:center;color:#fff"><a href="https://nepal.pharmasoftwares.com/" style="color:#fff">SFA Login</a><a href="#" style="color:#fff">EN / नेपाली</a></div>
</div>
<header style="background:#fff;padding:0 20px;height:80px;display:flex;align-items:center;justify-content:space-between;gap:24px;flex-wrap:wrap;border-bottom:1px solid #EBDDE1;position:sticky;top:0;z-index:40;position:relative">
  <a href="/" style="display:flex;align-items:center"><img src="/images/logo.png" alt="Om Megashree Pharmaceuticals" style="height:50px;width:auto;display:block"></a>
  <button class="menu-toggle" style="background:none;border:none;color:#2E2627;font-size:24px;cursor:pointer">☰</button>
  <nav class="desktop-nav" style="gap:28px;font-size:15px;font-weight:500;flex-wrap:wrap;color:#2E2627">
  <a href="/" style="color:#2E2627">Home</a>
  <div class="dropdown" style="position:relative">
    <a href="/about" style="color:#2E2627">About</a>
    <div class="dropdown-menu" style="position:absolute;top:100%;left:0;background:#fff;box-shadow:0 4px 12px rgba(0,0,0,.1);border-radius:8px;padding:8px 0;min-width:220px;z-index:50">
      <a href="/chairpersons-message" style="display:block;padding:8px 16px;color:#2E2627">Chairperson's Message</a>
      <a href="/our-vision-and-mission" style="display:block;padding:8px 16px;color:#2E2627">Our Vision and Mission</a>
      <a href="/board-of-directors" style="display:block;padding:8px 16px;color:#2E2627">Board of Directors</a>
      <a href="/who-we-are" style="display:block;padding:8px 16px;color:#2E2627">Who We Are</a>
      <a href="/our-expertise-and-services" style="display:block;padding:8px 16px;color:#2E2627">Our Expertise</a>
      <a href="/milestones-and-achievements" style="display:block;padding:8px 16px;color:#2E2627">Milestones</a>
      <a href="/commitment-to-quality-and-society" style="display:block;padding:8px 16px;color:#2E2627">Quality Policy</a>
    </div>
  </div>
  <div class="dropdown" style="position:relative">
    <a href="/departments" style="color:#2E2627">Departments</a>
    <div class="dropdown-menu" style="position:absolute;top:100%;left:0;background:#fff;box-shadow:0 4px 12px rgba(0,0,0,.1);border-radius:8px;padding:8px 0;min-width:220px;z-index:50">
      <a href="/research-development" style="display:block;padding:8px 16px;color:#2E2627">Research & Development</a>
      <a href="/quality-control" style="display:block;padding:8px 16px;color:#2E2627">Quality Control</a>
      <a href="/quality-assurance" style="display:block;padding:8px 16px;color:#2E2627">Quality Assurance</a>
      <a href="/production" style="display:block;padding:8px 16px;color:#2E2627">Production</a>
      <a href="/sales-marketing" style="display:block;padding:8px 16px;color:#2E2627">Sales & Marketing</a>
    </div>
  </div>
  <a href="/products" style="color:#2E2627">Products</a>
  <a href="/career" style="color:#2E2627">Career</a>
  <div class="dropdown" style="position:relative">
    <a href="/investment-relationship" style="color:#2E2627">Investment Relationship</a>
    <div class="dropdown-menu" style="position:absolute;top:100%;left:0;background:#fff;box-shadow:0 4px 12px rgba(0,0,0,.1);border-radius:8px;padding:8px 0;min-width:220px;z-index:50">
      <a href="/investment-relationship/blog" style="display:block;padding:8px 16px;color:#2E2627">Blog</a>
      <a href="/investment-relationship/news" style="display:block;padding:8px 16px;color:#2E2627">News</a>
      <a href="/investment-relationship/notice" style="display:block;padding:8px 16px;color:#2E2627">Notice</a>
      <a href="/investment-relationship/gallery" style="display:block;padding:8px 16px;color:#2E2627">Gallery</a>
      <a href="/investment-relationship/downloads" style="display:block;padding:8px 16px;color:#2E2627">Downloads</a>
    </div>
  </div>
  <a href="/contact" style="color:#2E2627">Contact</a>
</nav>
  <button class="close-menu" style="display:none;background:none;border:none;color:#2E2627;font-size:24px;cursor:pointer;position:absolute;top:12px;right:16px">✕</button>
  <div class="desktop-contact" style="display:flex;gap:12px;align-items:center"><a href="/contact" style="background:#B3305A;color:#fff;padding:13px 24px;border-radius:999px;font-weight:600;font-size:14px">Get in Touch</a></div>
</header>
<main>@yield('content')</main>
<!-- ===== NEWSLETTER + FOOTER (brand colors) ===== -->
<footer class="ft" id="contact" style="--fp:#B3305A;--fpl:#e0668c;--fs:#1E4D63;--fsl:#8cc3dc;--fbg:#1E4D63;position:relative;background:var(--fbg);color:#fff;font-size:.9rem;overflow:hidden;padding-bottom:env(safe-area-inset-bottom,0px);font-family:Inter,system-ui,sans-serif">
<style>
.ft a{transition:.25s}
.ft-in{max-width:1200px;margin:auto;padding:0 24px;position:relative;z-index:1}
.ft-trust{border-bottom:1px solid #ffffff14;padding:26px 0}
.ft-trust .ft-in{display:flex;gap:14px 34px;flex-wrap:wrap;justify-content:space-between}
.ft-trust span{display:flex;align-items:center;gap:10px;color:#fff;font-size:.72rem;letter-spacing:.16em;font-weight:600}
.ft-trust i{width:28px;height:28px;border-radius:50%;border:1px solid #fff;display:grid;place-items:center;color:#fff;font-style:normal;font-size:.75rem}
.ft-g{display:grid;grid-template-columns:1.5fr 1fr 1fr 1fr 1fr;gap:40px;padding:70px 0 50px}
@media(max-width:960px){.ft-g{grid-template-columns:1fr 1fr}.ft-brand{grid-column:1/-1}}
@media(max-width:520px){.ft-g{grid-template-columns:1fr}}
.ft-logo{display:flex;align-items:center;gap:10px;font-family:'Sora',Georgia,serif;font-size:1.45rem;color:#fff}
.ft-nep{font-family:'Sora',Georgia,serif;font-size:1.15rem;color:#fff;margin:18px 0 10px}
.ft-brand p{max-width:300px}
.soc{display:flex;gap:10px;margin-top:22px}
.soc a{width:40px;height:40px;border-radius:50%;border:1px solid #ffffff2a;display:grid;place-items:center;color:#fff;font-size:.78rem;font-weight:600}
.soc a:hover{background:var(--fpl);border-color:var(--fpl);transform:translateY(-4px)}
.ft h4{color:#fff;font-size:.72rem;letter-spacing:.24em;margin-bottom:18px;font-weight:600}
.ft ul{list-style:none;padding:0;margin:0}.ft li{margin-bottom:11px}
.ft li a{position:relative;display:inline-block;color:#fff}
.ft li a:before{content:"";position:absolute;left:0;top:50%;width:0;height:2px;background:var(--fpl);transition:.25s}
.ft li a:hover{color:#fff;padding-left:14px}.ft li a:hover:before{width:8px}
.ft-c{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;padding-bottom:60px}
@media(max-width:860px){.ft-c{grid-template-columns:1fr}}
.cc{border:1px solid #ffffff1a;border-radius:20px;padding:24px;background:#ffffff08;transition:.35s}
.cc:hover{border-color:var(--fpl);transform:translateY(-5px);background:#B3305A22}
.cc small{display:block;color:#fff;letter-spacing:.22em;font-weight:600;font-size:.68rem;margin-bottom:10px}
.cc b{color:#fff;font-weight:500;display:block}.cc a{color:#fff}.cc a:hover{color:var(--fpl)}
.ft-art{position:relative;height:190px;z-index=1}
.ecg{position:absolute;left:0;top:0;width:100%;height:50px}
.ecg path{fill:none;stroke:var(--fpl);stroke-width:2;stroke-linecap:round;stroke-dasharray:1000;stroke-dashoffset:1000;animation:ecg 6s linear infinite;filter:drop-shadow(0 0 6px var(--fpl))}
@keyframes ecg{70%{stroke-dashoffset:0;opacity:1}100%{stroke-dashoffset:0;opacity:0}}
.vials{position:absolute;left:0;right:0;bottom:0;display:flex;justify-content:center}
.vials svg{width:max(100%,1100px);height:auto;flex:none;display:block}
.ft-b{border-top:1px solid #ffffff14;background:#163a4c;padding:22px 0;position:relative;z-index:2}
.ft-b .ft-in{display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;font-size:.78rem}
.top{display:inline-flex;align-items:center;gap:8px;border:1px solid #ffffff33;border-radius:99px;padding:8px 16px;color:#fff;cursor:pointer;background:none;font:inherit;font-size:.78rem}
.top:hover{background:var(--fp);border-color:var(--fp)}
@media(prefers-reduced-motion:reduce){.ecg path,.scn *{animation:none!important}.ecg path{stroke-dashoffset:0}}
.ft-art{height:240px}
.ft-art:after{content:"";position:absolute;left:0;right:0;bottom:30px;height:1px;background:#ffffff30}
.vials svg{width:1200px;max-width:none}
.scn *{animation-duration:22s;animation-iteration-count:infinite;animation-timing-function:linear}
.scman{animation-name:kM}
@keyframes kM{0%,11%{transform:translate(150px,180px);opacity:1}29.5%,50%{transform:translate(322px,180px)}63.6%,72.7%{transform:translate(525px,180px)}88.6%,95%{transform:translate(1000px,180px);opacity:1}96%{transform:translate(1000px,180px);opacity:0}97%{transform:translate(150px,180px);opacity:0}98%,100%{transform:translate(150px,180px);opacity:1}}
.scwk{animation-name:kWk}.scst{animation-name:kSt}
@keyframes kWk{0%,11%{opacity:0}11.5%,29%{opacity:1}29.5%,50%{opacity:0}50.5%,63%{opacity:1}63.6%,72.7%{opacity:0}73%,88%{opacity:1}88.6%,100%{opacity:0}}
@keyframes kSt{0%,11%{opacity:1}11.5%,29%{opacity:0}29.5%,50%{opacity:1}50.5%,63%{opacity:0}63.6%,72.7%{opacity:1}73%,88%{opacity:0}88.6%,100%{opacity:1}}
.scla,.sclb{transform-origin:0 -26px;animation:kSw .55s ease-in-out infinite alternate}
.sclb{animation-direction:alternate-reverse}
@keyframes kSw{from{transform:rotate(26deg)}to{transform:rotate(-26deg)}}
.scsk{transform-origin:15px -48px;animation-name:kSk}
@keyframes kSk{0%,6.8%{opacity:0;transform:none}7.5%,29.5%{opacity:1;transform:none}33%{opacity:1;transform:rotate(75deg)}34%,100%{opacity:0;transform:none}}
.scpw{opacity:0;animation-name:kPw}
@keyframes kPw{0%,30%{opacity:0;transform:translate(0,0)}31%{opacity:1}35%{opacity:0;transform:translate(24px,18px)}100%{opacity:0}}
.scliq{transform-box:fill-box;transform-origin:50% 100%;transform:scaleY(0);animation-name:kLq}
@keyframes kLq{0%,33%{transform:scaleY(0)}41%,95%{transform:scaleY(1)}98%,100%{transform:scaleY(0)}}
.scbld{transform-box:fill-box;transform-origin:center;animation:kBl .5s linear infinite alternate}
@keyframes kBl{to{transform:scaleX(-1)}}
.scpipe{opacity:0;animation:kPp 22s linear infinite,kDash .6s linear infinite}
@keyframes kPp{0%,45%{opacity:0}46%,66%{opacity:1}68%,100%{opacity:0}}
@keyframes kDash{to{stroke-dashoffset:-14}}
.scph{animation-name:kPh}
@keyframes kPh{0%,66%{transform:translateY(0)}67.5%{transform:translateY(14px)}69%{transform:translateY(0)}70.5%{transform:translateY(14px)}72%{transform:translateY(0)}73.5%{transform:translateY(14px)}75%,100%{transform:translateY(0)}}
.sclamp{fill:#f5a524;animation-name:kLp}
@keyframes kLp{0%,63%{fill:#f5a524}64%,96%{fill:#3ddc97}97%,100%{fill:#f5a524}}
.scbelt{animation:kBelt 1s linear infinite}
@keyframes kBelt{to{stroke-dashoffset:-14}}
.sctb{opacity:0;animation-name:kTb}
@keyframes kTb{0%,69%{opacity:0;transform:translateX(0)}70%{opacity:1}84%{opacity:1;transform:translateX(272px)}85%,100%{opacity:0;transform:translateX(272px)}}
.scbx{transform-box:fill-box;transform-origin:50% 100%;animation-name:kBx}
@keyframes kBx{0%,92%{transform:none;opacity:1}96%{transform:translate(70px,-40px) scale(.6);opacity:0}97.5%{transform:translate(70px,-40px) scale(.6);opacity:0}97.6%{transform:none;opacity:0}99%,100%{transform:none;opacity:1}}
.sclid{transform-box:fill-box;transform-origin:0 100%;animation-name:kLd}
@keyframes kLd{0%,86%{transform:rotate(-110deg)}90%,96%{transform:rotate(0)}97%,100%{transform:rotate(-110deg)}}
.scpk{opacity:0;animation-name:kPk}
@keyframes kPk{0%,90%{opacity:0}92%,95%{opacity:1}96%,100%{opacity:0}}
</style>
<div class="ft-trust"><div class="ft-in">
<span><i>✓</i>cGMP COMPLIANT</span><span><i>✓</i>ISO CERTIFIED</span><span><i>✓</i>DDA APPROVED</span><span><i>✓</i>EUROPEAN STANDARDS</span><span><i>✓</i>NEPAL'S 1ST IPO-LISTED PHARMA</span></div></div>
<div class="ft-in">
<div class="ft-g">
<div class="ft-brand"><a class="ft-logo" href="/"><img src="/images/logo.png" alt="Om Megashree" style="height:40px;width:auto"></a><div class="ft-nep">स्वास्थ्य र राष्ट्रका लागि एक सङ्कल्प</div><p>Pharmaceuticals Ltd. Making quality medicine accessible to more people, from Chitwan to all of Nepal.</p>
<div class="soc"><a href="https://www.facebook.com/ommegashreepharmaceuticals/" aria-label="Facebook">f</a><a href="https://www.linkedin.com/company/om-megashree-pharmaceuticals-limited/" aria-label="LinkedIn">in</a><a href="http://instagram.com/omspharmaceuticals" aria-label="Instagram">ig</a><a href="https://youtu.be/AHQopkn2v1A" aria-label="YouTube">yt</a></div></div>
<div><h4>COMPANY</h4><ul><li><a href="/about">About us</a></li><li><a href="/chairpersons-message">Chairperson's message</a></li><li><a href="/our-vision-and-mission">Vision &amp; mission</a></li><li><a href="/board-of-directors">Board of directors</a></li><li><a href="/milestones-and-achievements">Milestones</a></li><li><a href="/commitment-to-quality-and-society">Quality policy</a></li></ul></div>
<div><h4>DEPARTMENTS</h4><ul><li><a href="/research-development">Research &amp; Development</a></li><li><a href="/quality-control">Quality Control</a></li><li><a href="/quality-assurance">Quality Assurance</a></li><li><a href="/production">Production</a></li><li><a href="/sales-marketing">Sales &amp; Marketing</a></li></ul></div>
<div><h4>PRODUCTS</h4><ul><li><a href="/products">All products</a></li><li><a href="/products">Cardiac</a></li><li><a href="/products">Anti-Diabetic</a></li><li><a href="/products">General</a></li><li><a href="/career">Careers</a></li></ul></div>
<div><h4>INVESTORS</h4><ul><li><a href="/investment-relationship/notice">AGM / EGM notices</a></li><li><a href="/investment-relationship/news">News</a></li><li><a href="/investment-relationship/blog">Blog</a></li><li><a href="/investment-relationship/gallery">Gallery</a></li><li><a href="/investment-relationship/downloads">Downloads</a></li></ul></div>
</div>
<div class="ft-c">
<div class="cc"><small>HEAD OFFICE</small><b>Lakhe Chaur Marg (House No. 480), New Baneshwor, Kathmandu-10</b></div>
<div class="cc"><small>FACTORY</small><b>Bharatpur-29, Jugedi, Chitwan, Nepal</b></div>
<div class="cc"><small>REACH US</small><b><a href="tel:+977015244310">01-5244310</a><br><a href="mailto:info@ommegashree.com">info@ommegashree.com</a><br><a href="https://nepal.pharmasoftwares.com/" style="color:var(--fpl)">SFA Login &rarr;</a></b></div>
</div></div>
<div class="ft-art" aria-hidden="true">
<svg class="ecg" viewBox="0 0 1200 50" preserveAspectRatio="none"><path pathLength="1000" vector-effect="non-scaling-stroke" d="M0 26H200l12-1 8-18 14 38 10-26 6 6H600l12-1 8-18 14 38 10-26 6 6H1000l12-1 8-18 14 38 10-26 6 6H1200"/></svg>
<div class="vials"><svg class="scn" viewBox="0 0 1200 210" aria-label="Animation: a worker collects raw material, mixes it, presses tablets and packs them">
<defs><linearGradient id="tq" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#7fc1dd"/><stop offset="1" stop-color="#3d93b8"/></linearGradient></defs>
<g fill="#e0668c" fill-opacity=".18" stroke="#e0668c" stroke-width="1.5"><rect x="40" y="140" width="38" height="40" rx="9"/><rect x="82" y="148" width="38" height="32" rx="9"/><rect x="60" y="106" width="38" height="34" rx="9"/></g>
<path d="M52 160q8-14 16 0q-8 8-16 0M94 166q8-12 14 0q-7 7-14 0M71 124q8-12 16 0q-8 8-16 0" fill="#7fc1dd"/>
<g stroke="#ffffff77" stroke-width="2" fill="#ffffff0a"><path d="M345 108H419L404 120H360Z"/><rect x="350" y="120" width="64" height="60" rx="8"/></g>
<rect class="scliq" x="353" y="123" width="58" height="55" rx="6" fill="url(#tq)"/>
<line x1="382" y1="104" x2="382" y2="165" stroke="#fff" stroke-width="2"/>
<rect class="scbld" x="368" y="160" width="28" height="4" rx="2" fill="#e0668c"/>
<g fill="#e0668c"><circle class="scpw" cx="350" cy="106" r="2.2"/><circle class="scpw" style="animation-delay:.2s" cx="356" cy="102" r="2"/><circle class="scpw" style="animation-delay:.4s" cx="346" cy="100" r="2.4"/></g>
<path class="scpipe" d="M414 168H560" stroke="#7fc1dd" stroke-width="3" stroke-dasharray="6 8" fill="none"/>
<g stroke="#ffffff77" stroke-width="2" fill="#ffffff0a"><rect x="560" y="95" width="70" height="85" rx="8"/><rect x="574" y="80" width="42" height="15" rx="4"/></g>
<rect class="scph" x="588" y="105" width="14" height="28" rx="3" fill="#e0668c"/>
<rect x="578" y="148" width="34" height="8" rx="3" fill="#ffffff22"/>
<circle class="sclamp" cx="617" cy="108" r="4"/>
<rect x="640" y="160" width="260" height="8" rx="4" fill="#ffffff22"/>
<line class="scbelt" x1="648" y1="164" x2="892" y2="164" stroke="#ffffff66" stroke-width="2" stroke-dasharray="4 10"/>
<g stroke="#ffffff33" stroke-width="2"><line x1="660" y1="168" x2="660" y2="180"/><line x1="880" y1="168" x2="880" y2="180"/></g>
<g fill="#fff" stroke="#e0668c"><ellipse class="sctb" cx="652" cy="155" rx="7" ry="4"/><ellipse class="sctb" style="animation-delay:.45s" cx="652" cy="155" rx="7" ry="4"/><ellipse class="sctb" style="animation-delay:.9s" cx="652" cy="155" rx="7" ry="4"/><ellipse class="sctb" style="animation-delay:1.35s" cx="652" cy="155" rx="7" ry="4"/><ellipse class="sctb" style="animation-delay:1.8s" cx="652" cy="155" rx="7" ry="4"/><ellipse class="sctb" style="animation-delay:2.25s" cx="652" cy="155" rx="7" ry="4"/></g>
<g class="scbx"><rect x="900" y="150" width="60" height="30" rx="3" fill="#B3305A" stroke="#e0668c"/><rect class="sclid" x="900" y="142" width="60" height="8" rx="2" fill="#d04a76"/><text x="930" y="169" text-anchor="middle" fill="#fff" font-size="7" letter-spacing="1.5" font-family="Georgia,serif">OM MEGASHREE</text></g>
<text class="scpk" x="930" y="128" text-anchor="middle" fill="#f4a9c0" font-size="11" font-weight="600" letter-spacing="2" font-family="Inter,sans-serif">✓ PACKED</text>
<g class="scman">
<g class="scsk"><rect x="4" y="-74" width="22" height="26" rx="6" fill="#e0668c" fill-opacity=".35" stroke="#e0668c" stroke-width="1.5"/><path d="M10-62q5-9 10 0q-5 6-10 0" fill="#7fc1dd"/></g>
<g stroke="#fff" stroke-width="3" stroke-linecap="round" fill="none">
<circle cx="0" cy="-62" r="9" fill="#1E4D63"/><path d="M-9-64a9 9 0 0 1 18 0z" fill="#e0668c" stroke="#e0668c"/>
<line x1="0" y1="-53" x2="0" y2="-26"/><line x1="0" y1="-47" x2="-13" y2="-33"/><line x1="0" y1="-47" x2="14" y2="-50"/>
<g class="scst"><line x1="0" y1="-26" x2="-9" y2="0"/><line x1="0" y1="-26" x2="9" y2="0"/></g>
<g class="scwk"><line class="scla" x1="0" y1="-26" x2="0" y2="0"/><line class="sclb" x1="0" y1="-26" x2="0" y2="0"/></g>
</g></g>
<g font-family="Inter,sans-serif" font-size="10" letter-spacing="2" fill="#b7d0dc" text-anchor="middle"><text x="80" y="200">RAW MATERIAL</text><text x="382" y="200">MIXING</text><text x="595" y="200">TABLET PRESS</text><text x="770" y="200">CONVEYOR</text><text x="930" y="200">PACKING</text></g>
</svg>
</div></div>
<div class="ft-b"><div class="ft-in"><span>Copyright &copy;2026 ommegashreepharmaceuticals.com &middot; Om Megashree Pharmaceuticals Ltd.</span><span>Take medicines only as advised by a registered medical practitioner.</span><button class="top" id="top" type="button">Back to top &uarr;</button></div></div>
</footer>
<script>
(function(){document.getElementById('top').onclick=function(){scrollTo({top:0,behavior:'smooth'})};})();
</script>
<script>
(function(){
  var toggle = document.querySelector('.menu-toggle');
  var nav = document.querySelector('.desktop-nav');
  var closeBtn = document.querySelector('.close-menu');
  if(toggle && nav){
    toggle.addEventListener('click', function(){
      nav.classList.toggle('open');
      if(closeBtn) closeBtn.style.display = nav.classList.contains('open') ? 'block' : 'none';
    });
  }
  if(closeBtn && nav){
    closeBtn.addEventListener('click', function(){
      nav.classList.remove('open');
      closeBtn.style.display = 'none';
    });
  }
  // Close menu on link click
  if(nav){
    nav.querySelectorAll('a').forEach(function(a){
      a.addEventListener('click', function(){
        nav.classList.remove('open');
        if(closeBtn) closeBtn.style.display = 'none';
      });
    });
  }
})();
</script>
</body>
</html>

