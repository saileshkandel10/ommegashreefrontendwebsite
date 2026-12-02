@extends('layouts.app')
@section('title','Om Megashree Pharmaceuticals Home')
@section('content')
<div style="width:100%;max-width:1440px;margin:0 auto;background:#FBF8F9">

<!-- hero slider -->
<div style="position:relative;width:100%;height:720px;overflow:hidden;color:#fff">
<div id="slider-track" style="position:absolute;inset:0;display:flex;transition:transform .7s ease;width:500%">
<div style="flex:none;width:20%;position:relative;background:url('/images/slider/1.jpg') center center/cover no-repeat"></div>
<div style="flex:none;width:20%;position:relative;background:url('/images/slider/2.jpg') center center/cover no-repeat"></div>
<div style="flex:none;width:20%;position:relative;background:url('/images/slider/3.jpg') center center/cover no-repeat"></div>
<div style="flex:none;width:20%;position:relative;background:url('/images/slider/4.jpg') center center/cover no-repeat"></div>
<div style="flex:none;width:20%;position:relative;background:url('/images/slider/5.jpg') center center/cover no-repeat"></div>
</div>
<div style="position:absolute;inset:0;background:rgba(46,38,39,.28)"></div>
<div class="hero-text-content" style="position:relative;height:100%;padding:0 140px 120px;display:flex;flex-direction:column;justify-content:center;box-sizing:border-box;max-width:960px;z-index:10">
</div>
<a href="#" id="slide-prev" aria-label="Previous slide" style="position:absolute;left:28px;top:50%;margin-top:-28px;width:56px;height:56px;border:1.5px solid #fff;color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;z-index:10"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M15 5l-7 7 7 7"></path></svg></a>
<a href="#" id="slide-next" aria-label="Next slide" style="position:absolute;right:28px;top:50%;margin-top:-28px;width:56px;height:56px;background:#B3305A;color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;z-index:10"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M9 5l7 7-7 7"></path></svg></a>
</div>

<div style="height:56px"></div>

<!-- trust strip -->
<div style="display:flex;flex-wrap:wrap;gap:20px;padding:0 80px 72px">
@foreach ([['GMP','cGMP compliant','European standards'],['ISO','ISO certified','Quality management'],['70+','Product licenses','Approved formulations'],['8+','Years of experience','Since 2075 BS']] as $t)
<div style="flex:1 1 240px;background:#fff;border:1px solid #EBDDE1;border-radius:18px;padding:22px 24px;display:flex;gap:16px;align-items:center"><div style="width:44px;height:44px;border-radius:12px;background:#F9EBEF;color:#B3305A;display:flex;align-items:center;justify-content:center;font-family:Sora;font-weight:700;font-size:13px">{{ $t[0] }}</div><div><div style="font-weight:600">{{ $t[1] }}</div><div style="font-size:13px;color:#5A4E50">{{ $t[2] }}</div></div></div>
@endforeach
</div>

<!-- about -->
<div style="display:flex;flex-wrap:wrap;gap:64px;padding:72px 80px;align-items:center;background:#fff">
<div style="flex:1 1 480px;min-width:0;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px">
<div style="height:300px;border-radius:20px;background:url('/images/professional/unnamed.webp') center center/cover no-repeat;grid-row:span 2;display:flex;align-items:flex-end;padding:16px;box-sizing:border-box;font-size:12px;color:#2E2627">Laboratory</div>
<div style="height:142px;border-radius:20px;background:url('/images/professional/unnamed.webp') center center/cover no-repeat;display:flex;align-items:flex-end;padding:16px;box-sizing:border-box;font-size:12px;color:#2E2627">Production</div>
<div style="height:142px;border-radius:20px;background:url('/images/professional/unnamed.webp') center center/cover no-repeat;display:flex;align-items:flex-end;padding:16px;box-sizing:border-box;font-size:12px;color:#2E2627">Packaging</div>
</div>
<div style="flex:1 1 480px;min-width:0">
<div style="color:#B3305A;font-weight:600;font-size:14px;letter-spacing:1.5px">ABOUT US</div>
<h2 style="font-family:Sora;font-size:40px;line-height:1.15;margin:12px 0 18px;color:#2E2627">Ahead together.</h2>
<p style="font-size:17px;line-height:1.7;color:#5A4E50;margin:0 0 14px">We strive to make quality medicine accessible to more people. Established in 2075 BS in Jugedi, Bharatpur, Chitwan, we launched operations in Falgun 2080 BS.</p>
<p style="font-size:17px;line-height:1.7;color:#5A4E50;margin:0 0 28px">Our team of experts works tirelessly to bring the latest in medical progress to patients across Nepal.</p>
<a href="/about" style="color:#B3305A;font-weight:600">Read our story →</a>
</div>
</div>

<!-- departments -->
<div style="padding:0 80px 88px">
<div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:end;gap:16px;margin-bottom:28px"><div><div style="color:#B3305A;font-weight:600;font-size:14px;letter-spacing:1.5px">DEPARTMENTS</div><h2 style="font-family:Sora;font-size:40px;margin:10px 0 0;color:#2E2627">The teams behind every tablet</h2></div><a href="/departments" style="color:#B3305A;font-weight:600">All departments →</a></div>
<div style="display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:20px">
@php
$departments = [
    ['icon'=>'<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 2L2 7l10 5 10-5-10-5z"></path><path d="M2 17l10 5 10-5"></path><path d="M2 12l10 5 10-5"></path></svg>','name'=>'Research & Development','slug'=>'research-development'],
    ['icon'=>'<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z"></path><path d="M12 6v6l4 2"></path></svg>','name'=>'Quality Control','slug'=>'quality-control'],
    ['icon'=>'<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 12l2 2 4-4"></path><path d="M21 12c0 4.97-4.03 9-9 9s-9-4.03-9-9 4.03-9 9-9 9 4.03 9 9z"></path></svg>','name'=>'Quality Assurance','slug'=>'quality-assurance'],
    ['icon'=>'<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 2L2 7l10 5 10-5-10-5z"></path><path d="M2 17l10 5 10-5"></path><path d="M2 12l10 5 10-5"></path></svg>','name'=>'Production','slug'=>'production'],
    ['icon'=>'<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path><path d="M5 3.13a4 4 0 0 1 0 7.75"></path><path d="M21 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 2.13a4 4 0 0 1 0 7.75"></path></svg>','name'=>'Sales & Marketing','slug'=>'sales-marketing'],
];
@endphp
@foreach ($departments as $d)
<a href="/{{ $d['slug'] }}" class="card" style="display:flex;flex-direction:column;justify-content:space-between;min-height:200px;background:#fff;border:1px solid #EBDDE1;border-radius:22px;padding:26px"><div style="width:48px;height:48px;border-radius:12px;background:#F9EBEF;color:#B3305A;display:flex;align-items:center;justify-content:center">{!! $d['icon'] !!}</div><div><div style="font-family:Sora;font-weight:600;font-size:19px;line-height:1.3;color:#2E2627;margin-bottom:10px">{{ $d['name'] }}</div><div style="color:#B3305A;font-weight:600;font-size:14px">Learn more →</div></div></a>
@endforeach
</div>

<!-- categories + products -->
<div style="padding:88px 80px">
<div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:end;gap:16px;margin-bottom:36px"><div><div style="color:#B3305A;font-weight:600;font-size:14px;letter-spacing:1.5px">PRODUCTS</div><h2 style="font-family:Sora;font-size:40px;margin:10px 0 0;color:#2E2627">Leading products</h2></div><a href="/products" style="color:#B3305A;font-weight:600">View all products →</a></div>
<div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:32px"><span style="background:#B3305A;color:#fff;padding:10px 20px;border-radius:999px;font-size:14px;font-weight:600">All</span><span style="background:#fff;border:1px solid #EBDDE1;padding:10px 20px;border-radius:999px;font-size:14px;font-weight:500">Cardiac</span><span style="background:#fff;border:1px solid #EBDDE1;padding:10px 20px;border-radius:999px;font-size:14px;font-weight:500">Anti-Diabetic</span><span style="background:#fff;border:1px solid #EBDDE1;padding:10px 20px;border-radius:999px;font-size:14px;font-weight:500">General</span></div>
<div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:24px">
@foreach ([['CARDIAC','Emflo 10','Tablet'],['CARDIAC','Rosu 10','Tablet'],['CARDIAC','Emflo 25','Tablet'],['CARDIAC','Rosu 5','Tablet']] as $p)
<a href="/products/{{ \Illuminate\Support\Str::slug($p[1]) }}" class="card" style="display:block;background:#fff;border:1px solid #EBDDE1;border-radius:20px;overflow:hidden"><div style="height:200px;background:#F9EBEF;display:flex;align-items:center;justify-content:center;font-size:12px;color:#5A4E50">{{ $p[1] }}</div><div style="padding:20px"><div style="font-size:12px;font-weight:600;color:#B3305A">{{ $p[0] }}</div><div style="font-family:Sora;font-weight:600;font-size:20px;margin:6px 0 4px">{{ $p[1] }}</div><div style="font-size:14px;color:#5A4E50">{{ $p[2] }}</div></div></a>
@endforeach
</div>
</div>

<!-- GMP -->
<div style="background:#1E4D63;color:#fff;padding:88px 80px;display:flex;flex-wrap:wrap;gap:64px;align-items:center">
<div style="flex:1 1 440px;min-width:0">
<div style="color:#F8D5E0;font-weight:600;font-size:14px;letter-spacing:1.5px">GMP</div>
<h2 style="font-family:Sora;font-size:40px;line-height:1.15;margin:12px 0 18px">Good Manufacturing Practice, at every step.</h2>
<p style="font-size:17px;line-height:1.7;color:#E6F0F5;margin:0">A Nepalese pharmaceutical company with a vision to be a global organization, working to cGMP guidelines and European standards.</p>
</div>
<div style="flex:1 1 520px;min-width:0;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px">
@foreach (['Quality Management','Sanitation and Hygiene','Building and Facilities','Equipment','Raw Materials','Personnel','Validation and Qualification','Complaints'] as $g)
<div style="background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.14);border-radius:14px;padding:18px 20px;display:flex;gap:12px;align-items:center"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#F8D5E0" stroke-width="2.4" aria-hidden="true"><path d="M5 12l5 5 9-10"></path></svg><span style="font-size:15px;font-weight:500">{{ $g }}</span></div>
@endforeach
</div>
</div>

<!-- stats + video -->
<div style="padding:88px 80px;display:flex;flex-wrap:wrap;gap:48px;align-items:center">
<div style="flex:1 1 520px;min-width:0;height:340px;border-radius:24px;background:#1E4D63;display:flex;align-items:center;justify-content:center"><a href="https://www.youtube.com/watch?v=AHQopkn2v1A&t=7s" aria-label="Play company video" style="width:84px;height:84px;border-radius:50%;background:#fff;display:flex;align-items:center;justify-content:center"><svg width="28" height="28" viewBox="0 0 24 24" fill="#B3305A" aria-hidden="true"><path d="M8 5v14l11-7z"></path></svg></a></div>
<div style="flex:1 1 440px;min-width:0">
<h2 style="font-family:Sora;font-size:36px;margin:0 0 12px;color:#2E2627">Company at a glance</h2>
<p style="font-size:16px;line-height:1.7;color:#5A4E50;margin:0 0 28px">See how a Chitwan factory became one of Nepal's modern pharmaceutical manufacturers.</p>
<div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px">
@foreach ([['8+','Years of experience'],['100+','Dedicated team'],['70+','Product licenses'],['ISO','Certified']] as $s)
<div style="background:#fff;border:1px solid #EBDDE1;border-radius:16px;padding:20px"><div style="font-family:Sora;font-weight:700;font-size:34px;color:#B3305A">{{ $s[0] }}</div><div style="font-size:14px;color:#5A4E50">{{ $s[1] }}</div></div>
@endforeach
</div>
</div>
</div>

<!-- gallery -->
<div style="padding:0 80px 88px">
<div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:end;gap:16px;margin-bottom:28px"><div><div style="color:#B3305A;font-weight:600;font-size:14px;letter-spacing:1.5px">GALLERY</div><h2 style="font-family:Sora;font-size:40px;margin:10px 0 0;color:#2E2627">Inside Om Megashree</h2></div><a href="/investment-relationship/gallery" style="color:#B3305A;font-weight:600">View full gallery →</a></div>
<div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));grid-template-rows:repeat(2,230px);gap:16px">
<div style="grid-column:span 2;grid-row:span 2;border-radius:24px;background:url('/images/professional/unnamed.webp') center center/cover no-repeat;display:flex;align-items:flex-end;padding:20px;color:#E6F0F5;font-size:12px">Factory exterior</div>
<div style="border-radius:24px;background:url('/images/professional/unnamed.webp') center center/cover no-repeat;display:flex;align-items:flex-end;padding:16px;font-size:12px;color:#2E2627">Production line</div>
<div style="border-radius:24px;background:url('/images/professional/unnamed.webp') center center/cover no-repeat;display:flex;align-items:flex-end;padding:16px;font-size:12px;color:#2E2627">Laboratory</div>
<div style="border-radius:24px;background:url('/images/professional/unnamed.webp') center center/cover no-repeat;display:flex;align-items:flex-end;padding:16px;font-size:12px;color:#2E2627">Packaging</div>
<div style="border-radius:24px;background:url('/images/professional/unnamed.webp') center center/cover no-repeat;display:flex;align-items:flex-end;padding:16px;font-size:12px;color:#2E2627">Inauguration</div>
</div>
</div>

<!-- shareholders -->
<div style="margin:0 80px 88px;background:#F9EBEF;border-radius:28px;padding:48px 56px;display:flex;flex-wrap:wrap;gap:40px;align-items:center;justify-content:space-between">
<div style="flex:1 1 380px;min-width:0"><div style="color:#B3305A;font-weight:600;font-size:14px;letter-spacing:1.5px">SHAREHOLDER CORNER</div><h2 style="font-family:Sora;font-size:32px;line-height:1.25;margin:10px 0 12px;color:#2E2627">Information for our investors</h2><p style="font-size:16px;line-height:1.7;color:#5A4E50;margin:0">Nepal's 1st IPO-listed pharmaceuticals company. Find AGM and EGM notices, dematerialization details and downloads in one place.</p></div>
<div style="flex:1 1 440px;min-width:0;display:flex;gap:14px;flex-wrap:wrap">
<a href="/investment-relationship/notice" style="flex:1 1 130px;text-align:center;background:#B3305A;color:#fff;padding:16px;border-radius:16px;font-weight:600;font-size:14px">AGM / EGM Notices</a>
<a href="#" style="flex:1 1 130px;text-align:center;background:#1E4D63;color:#fff;padding:16px;border-radius:16px;font-weight:600;font-size:14px">Dematerialization</a>
<a href="/investment-relationship/downloads" style="flex:1 1 130px;text-align:center;background:#fff;border:1.5px solid #B3305A;color:#B3305A;padding:15px;border-radius:16px;font-weight:600;font-size:14px">Downloads</a>
</div>
</div>

<!-- news -->
<div style="padding:0 80px 88px">
<div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:end;gap:16px;margin-bottom:32px"><div><div style="color:#B3305A;font-weight:600;font-size:14px;letter-spacing:1.5px">INVESTMENT RELATIONSHIP</div><h2 style="font-family:Sora;font-size:40px;margin:10px 0 0;color:#2E2627">Notices, news and stories</h2></div><a href="/investment-relationship/blog" style="color:#B3305A;font-weight:600">All updates →</a></div>
<div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:24px">
@foreach ([['NOTICE','OMPL AGM Notice'],['NOTICE','EGM Suchana'],['STORY','औषधिमा आत्मनिर्भर नेपाल: अर्जुन श्रेष्ठको संकल्प']] as $n)
<a href="#" class="card" style="display:block;background:#fff;border:1px solid #EBDDE1;border-radius:20px;padding:28px"><span style="background:#F9EBEF;color:#B3305A;font-size:12px;font-weight:600;padding:6px 12px;border-radius:999px">{{ $n[0] }}</span><div style="font-family:Sora;font-weight:600;font-size:20px;line-height:1.35;margin:18px 0 10px">{{ $n[1] }}</div><div style="font-size:14px;color:#B3305A;font-weight:600">Read more →</div></a>
@endforeach
</div>
</div>

<!-- careers CTA -->
<div style="margin:0 80px 88px;background:#B3305A;color:#fff;border-radius:28px;padding:56px;display:flex;flex-wrap:wrap;gap:24px;justify-content:space-between;align-items:center">
<div><h2 style="font-family:Sora;font-size:34px;margin:0 0 10px">Build the future of Nepali medicine with us.</h2><div style="color:#fff;font-size:16px">A dedicated team of 100+, and growing.</div></div>
<a href="/career" style="background:#fff;color:#2E2627;padding:16px 30px;border-radius:999px;font-weight:600">View open roles</a>
</div>

<style>
  @media (max-width:768px){
    body > div:first-child{padding:8px 20px!important}
    header{padding:0 20px!important}
    h1{font-size:32px!important;line-height:1.2!important}
    h2{font-size:26px!important;line-height:1.3!important}
    /* hero slider */
    [style*="height:720px"]{height:420px!important}
    [style*="padding:0 140px 120px"]{padding:0 20px 60px!important}
    [style*="padding:96px 120px"]{padding:20px!important}
    #slider-track{width:500%!important}
    .slide-dot{padding:0 12px!important}
    .slide-dot > div:nth-child(2){font-size:13px!important}
    #slide-prev,#slide-next{width:44px!important;height:44px!important;margin-top:-22px!important}
    #slide-prev{left:12px!important}
    #slide-next{right:12px!important}
    /* padding/margin overrides */
    [style*="padding:88px 80px"],[style*="padding:72px 80px"],[style*="padding:56px 80px"],[style*="padding:44px"],[style*="padding:36px"],[style*="padding:56px 80px 56px"],[style*="padding:40px 80px"],[style*="padding:0 80px 40px"],[style*="padding:0 80px 72px"],[style*="padding:0 80px 88px"],[style*="padding:0 80px"]{padding-left:20px!important;padding-right:20px!important}
    [style*="margin:0 80px"],[style*="margin:56px 80px"],[style*="margin:0 80px 72px"],[style*="margin:0 80px 88px"],[style*="margin:56px 80px 24px"],[style*="margin:72px 80px 24px"],[style*="margin:0 80px 88px"]{margin-left:0!important;margin-right:0!important}
    /* grid to single column */
    [style*="grid-template-columns:repeat(5,"],[style*="grid-template-columns:repeat(4,"],[style*="grid-template-columns:repeat(3,"],[style*="grid-template-columns:repeat(2,"]{grid-template-columns:1fr!important}
    [style*="grid-template-rows:repeat(2,230px)"]{grid-template-rows:repeat(4,200px)!important}
    [style*="grid-column:span 2;grid-row:span 2"]{grid-column:span 1!important;grid-row:span 1!important}
    /* flex to column */
    [style*="flex-direction:row"],[style*="flex-wrap:wrap"][style*="gap:48px"],[style*="flex-wrap:wrap"][style*="gap:64px"],[style*="flex-wrap:wrap"][style*="gap:40px"]{flex-direction:column!important;align-items:stretch!important}
    /* image heights */
    [style*="height:420px"],[style*="height:440px"],[style*="height:260px"],[style*="height:280px"],[style*="height:340px"],[style*="height:220px"],[style*="height:200px"],[style*="height:300px"],[style*="height:142px"]{height:auto!important;max-height:250px!important}
    /* about section photos stack */
    [style*="grid-template-columns:repeat(2,minmax(0,1fr))"][style*="gap:16px"]{grid-template-columns:1fr!important}
    /* careers CTA stack */
    [style*="margin:0 80px 88px"][style*="background:#B3305A"]{flex-direction:column!important;text-align:center!important;padding:40px 20px!important}
    [style*="margin:0 80px 88px"][style*="background:#B3305A"] > div{text-align:center!important}
    [style*="margin:0 80px 88px"][style*="background:#B3305A"] > a{align-self:center!important}
    /* trust strip, departments, products, gallery, news, shareholders cards */
    [style*="flex:1 1 240px"],[style*="flex:1 1 480px"],[style*="flex:1 1 440px"],[style*="flex:1 1 520px"],[style*="flex:1 1 380px"],[style*="flex:1 1 360px"],[style*="flex:1.4 1 520px"]{flex:1 1 100%!important}
    /* hero bottom dots text size */
    [style*="font-family:Sora;font-weight:700;font-size:32px;color:#B3305A"]{font-size:24px!important}
    /* mobile: hide writing, show only image slider */
    .hero-counter,.hero-text-content,.hero-stats,.hero-dots{display:none!important}
  }
  @media (max-width:480px){
    h1{font-size:28px!important}
    h2{font-size:22px!important}
    header{height:auto;padding:12px 20px}
    [style*="height:720px"]{height:340px!important}
    [style*="padding:0 140px 120px"]{padding:0 16px 40px!important}
    [style*="padding:88px 80px"],[style*="padding:72px 80px"],[style*="padding:56px 80px"],[style*="padding:44px"],[style*="padding:36px"],[style*="padding:56px 80px 56px"],[style*="padding:40px 80px"],[style*="padding:0 80px 40px"],[style*="padding:0 80px 72px"],[style*="padding:0 80px 88px"],[style*="padding:0 80px"]{padding-left:16px!important;padding-right:16px!important}
    [style*="margin:0 80px"],[style*="margin:56px 80px"],[style*="margin:0 80px 72px"],[style*="margin:0 80px 88px"],[style*="margin:56px 80px 24px"],[style*="margin:72px 80px 24px"],[style*="margin:0 80px 88px"]{margin-left:0!important;margin-right:0!important}
    [style*="grid-template-columns:repeat(5,"],[style*="grid-template-columns:repeat(4,"],[style*="grid-template-columns:repeat(3,"],[style*="grid-template-columns:repeat(2,"]{grid-template-columns:1fr!important}
    [style*="grid-template-rows:repeat(2,230px)"]{grid-template-rows:repeat(4,200px)!important}
    [style*="grid-column:span 2;grid-row:span 2"]{grid-column:span 1!important;grid-row:span 1!important}
    [style*="flex-direction:row"],[style*="flex-wrap:wrap"][style*="gap:48px"],[style*="flex-wrap:wrap"][style*="gap:64px"],[style*="flex-wrap:wrap"][style*="gap:40px"]{flex-direction:column!important;align-items:stretch!important}
    [style*="height:420px"],[style*="height:440px"],[style*="height:260px"],[style*="height:280px"],[style*="height:340px"],[style*="height:220px"],[style*="height:200px"],[style*="height:300px"],[style*="height:142px"]{height:auto!important;max-height:200px!important}
    [style*="grid-template-columns:repeat(2,minmax(0,1fr))"][style*="gap:16px"]{grid-template-columns:1fr!important}
    [style*="margin:0 80px 88px"][style*="background:#B3305A"]{padding:32px 16px!important}
    /* mobile: hide writing, show only image slider */
    .hero-counter,.hero-text-content,.hero-stats,.hero-dots{display:none!important}
  }
  @media (max-width:1024px){
    [style*="grid-template-columns:repeat(5,"]{grid-template-columns:repeat(3,1fr)!important}
    [style*="grid-template-columns:repeat(4,"]{grid-template-columns:repeat(2,1fr)!important}
    [style*="padding:88px 80px"],[style*="padding:72px 80px"],[style*="padding:56px 80px"],[style*="padding:0 80px"]{padding-left:40px!important;padding-right:40px!important}
    [style*="margin:0 80px"],[style*="margin:0 80px 72px"],[style*="margin:0 80px 88px"]{margin-left:0!important;margin-right:0!important}
    h1{font-size:48px!important}
    h2{font-size:32px!important}
    [style*="height:720px"]{height:520px!important}
  }
  @media (max-width:1280px){
    [style*="padding:88px 80px"],[style*="padding:72px 80px"],[style*="padding:56px 80px"],[style*="padding:0 80px"]{padding-left:60px!important;padding-right:60px!important}
    [style*="margin:0 80px"],[style*="margin:0 80px 72px"],[style*="margin:0 80px 88px"]{margin-left:40px!important;margin-right:40px!important}
  }
  @media (min-width:1440px){
    [style*="max-width:1440px"]{max-width:100%!important}
  }
</style>
<script>
  var slideIndex=0;var totalSlides=5;var track=document.getElementById('slider-track');var slideNum=document.getElementById('slide-num');var dots=document.querySelectorAll('.slide-dot');var timer=null;
  function updateSlider(){track.style.transform='translateX(-'+(slideIndex*20)+'%)';slideNum.textContent=(slideIndex+1).toString().padStart(2,'0');dots.forEach(function(d,i){d.classList.toggle('active',i===slideIndex);var bar=d.querySelector('.bar');if(bar){bar.style.width=i===slideIndex?'100%':'0';}});}
  function nextSlide(){slideIndex=(slideIndex+1)%totalSlides;updateSlider();resetTimer();}
  function prevSlide(){slideIndex=(slideIndex-1+totalSlides)%totalSlides;updateSlider();resetTimer();}
  function goToSlide(i){slideIndex=i;updateSlider();resetTimer();}
  function resetTimer(){if(timer){clearInterval(timer);}timer=setInterval(nextSlide,5000);}
  document.getElementById('slide-next').onclick=function(e){e.preventDefault();nextSlide();};
  document.getElementById('slide-prev').onclick=function(e){e.preventDefault();prevSlide();};
  dots.forEach(function(d){d.onclick=function(){goToSlide(parseInt(d.getAttribute('data-index')));};});
  resetTimer();
</script>

</div>
@endsection

