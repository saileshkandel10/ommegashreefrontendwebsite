@extends('layouts.app')
@section('title','Careers | Om Megashree Pharmaceuticals')
@section('content')
@php
$values = [
    ['n'=>'1','t'=>'Integrity','d'=>'Upholding honesty, ethics and accountability, we are a trusted, principled organization.'],
    ['n'=>'2','t'=>'Innovation','d'=>'Fostering creativity, adaptation and originality, we drive pioneering advancements.'],
    ['n'=>'3','t'=>'Quality','d'=>'Our commitment to excellence, precision, and meticulousness ensures superior standards.'],
    ['n'=>'4','t'=>'Collaboration','d'=>'We thrive through teamwork, partnerships, collective efforts, achieving shared goals.'],
    ['n'=>'5','t'=>'Growth','d'=>'We seek expansion, development, and prosperity through continuous improvement.'],
    ['n'=>'6','t'=>'Organization as the Family','d'=>'Our unity and support create a sense of belonging, fostering resilience and shared success.'],
];
$jobs = [
    ['t'=>'Production Officer','d'=>'Production','l'=>'Chitwan'],
    ['t'=>'Quality Control Analyst','d'=>'Quality Control','l'=>'Chitwan'],
    ['t'=>'Medical Representative','d'=>'Sales and Marketing','l'=>'Kathmandu'],
    ['t'=>'Research Associate','d'=>'Research and Development','l'=>'Chitwan'],
];
$steps = [
    ['n'=>'1','t'=>'Apply online','d'=>'Send your details and CV.'],
    ['n'=>'2','t'=>'Screening','d'=>'Our HR team reviews every application.'],
    ['n'=>'3','t'=>'Interview','d'=>'Meet the hiring team.'],
    ['n'=>'4','t'=>'Offer','d'=>'Welcome to Om Megashree.'],
];
@endphp
<div style="width:100%;max-width:1440px;margin:0 auto;background:#FBF8F9">
  <!-- page header -->
  <div style="background:#F9EBEF;padding:56px 80px 56px;display:flex;flex-wrap:wrap;gap:40px;justify-content:space-between;align-items:center">
    <div style="max-width:760px">
      <div style="font-size:14px;color:#5A4E50;margin-bottom:20px"><a href="/" style="color:#B3305A;font-weight:600">Home</a> &nbsp;/&nbsp; Careers</div>
      <div style="color:#B3305A;font-weight:600;font-size:14px;letter-spacing:1.5px">CAREERS</div>
      <h1 style="font-family:Sora;font-weight:700;font-size:56px;line-height:1.12;margin:10px 0 16px;color:#2E2627;letter-spacing:-1px">Build the future of Nepali medicine with us.</h1>
      <p style="font-size:18px;line-height:1.6;color:#5A4E50;margin:0 0 28px">Join a dedicated team of 100+, working to bring quality medicine to more people across Nepal.</p>
      <div style="display:flex;gap:14px;flex-wrap:wrap"><a href="#" style="background:#B3305A;color:#fff;padding:15px 30px;border-radius:999px;font-weight:600">View open roles</a><a href="#apply" style="border:1.5px solid #B3305A;color:#B3305A;padding:14px 30px;border-radius:999px;font-weight:600">Send your CV</a></div>
    </div>
    <img src="/images/professional/unnamed.webp" alt="Team at Chitwan factory" style="width:100%;height:100%;object-fit:cover;border-radius:28px">
  </div>

  <!-- values -->
  <div style="padding:72px 80px 24px">
    <div style="color:#B3305A;font-weight:600;font-size:14px;letter-spacing:1.5px">LIFE AT OM MEGASHREE</div>
    <h2 style="font-family:Sora;font-size:36px;margin:10px 0 28px;color:#2E2627">What we value</h2>
    <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:20px">
      @foreach ($values as $v)
      <div style="background:#fff;border:1px solid #EBDDE1;border-radius:22px;padding:28px;display:flex;flex-direction:column;gap:16px"><div style="width:56px;height:56px;border-radius:16px;background:#F9EBEF;color:#B3305A;display:flex;align-items:center;justify-content:center;font-family:Sora;font-weight:700;font-size:22px">{{ $v['n'] }}</div><div style="font-family:Sora;font-weight:600;font-size:20px;margin-bottom:8px">{{ $v['t'] }}</div><div style="font-size:15px;line-height:1.65;color:#5A4E50">{{ $v['d'] }}</div></div>
      @endforeach
    </div>
  </div>

  <!-- open roles -->
  <div style="padding:56px 80px 24px">
    <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:end;gap:16px;margin-bottom:24px"><div><div style="color:#B3305A;font-weight:600;font-size:14px;letter-spacing:1.5px">OPEN ROLES</div><h2 style="font-family:Sora;font-size:36px;margin:10px 0 0;color:#2E2627">Find your role</h2></div><div style="font-size:13px;color:#5A4E50">Sample listings. Real roles come from the CMS.</div></div>
    <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:24px">
      <span style="background:#B3305A;color:#fff;padding:10px 20px;border-radius:999px;font-size:14px;font-weight:600">All departments</span>
      <span style="background:#fff;border:1px solid #EBDDE1;padding:10px 20px;border-radius:999px;font-size:14px;font-weight:500">Research and Development</span>
      <span style="background:#fff;border:1px solid #EBDDE1;padding:10px 20px;border-radius:999px;font-size:14px;font-weight:500">Quality Control</span>
      <span style="background:#fff;border:1px solid #EBDDE1;padding:10px 20px;border-radius:999px;font-size:14px;font-weight:500">Quality Assurance</span>
      <span style="background:#fff;border:1px solid #EBDDE1;padding:10px 20px;border-radius:999px;font-size:14px;font-weight:500">Production</span>
      <span style="background:#fff;border:1px solid #EBDDE1;padding:10px 20px;border-radius:999px;font-size:14px;font-weight:500">Sales and Marketing</span>
    </div>
    <div style="display:flex;flex-direction:column;gap:14px">
      @foreach ($jobs as $j)
      <a href="#" class="card" style="display:flex;flex-wrap:wrap;gap:16px;justify-content:space-between;align-items:center;background:#fff;border:1px solid #EBDDE1;border-radius:20px;padding:24px 32px"><div><div style="font-family:Sora;font-weight:600;font-size:20px;color:#2E2627">{{ $j['t'] }}</div><div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:10px"><span style="background:#F9EBEF;color:#B3305A;font-weight:600;font-size:13px;padding:5px 14px;border-radius:999px">{{ $j['d'] }}</span><span style="background:#E6F0F5;color:#1E4D63;font-weight:600;font-size:13px;padding:5px 14px;border-radius:999px">{{ $j['l'] }}</span><span style="background:#FBF8F9;border:1px solid #EBDDE1;color:#5A4E50;font-size:13px;padding:4px 14px;border-radius:999px">Full time</span></div></div><div style="color:#B3305A;font-weight:600;font-size:15px">View and apply →</div></a>
      @endforeach
    </div>
  </div>

  <!-- process -->
  <div style="padding:56px 80px 24px">
    <h2 style="font-family:Sora;font-size:32px;margin:0 0 24px;color:#2E2627">How hiring works</h2>
    <div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:20px">
      @foreach ($steps as $s)
      <div style="background:#1E4D63;color:#fff;border-radius:22px;padding:28px"><div style="width:40px;height:40px;border-radius:50%;background:#fff;color:#B3305A;font-family:Sora;font-weight:700;display:flex;align-items:center;justify-content:center;margin-bottom:16px">{{ $s['n'] }}</div><div style="font-family:Sora;font-weight:600;font-size:19px;margin-bottom:6px">{{ $s['t'] }}</div><div style="font-size:14px;line-height:1.6;color:#E6F0F5">{{ $s['d'] }}</div></div>
      @endforeach
    </div>
  </div>

  <!-- apply -->
    <div id="apply" style="margin:56px 80px 72px;display:flex;flex-wrap:wrap;gap:40px;align-items:flex-start">
      <div style="flex:1 1 340px;min-width:0"><div style="color:#B3305A;font-weight:600;font-size:14px;letter-spacing:1.5px">APPLY</div><h2 style="font-family:Sora;font-size:36px;line-height:1.2;margin:10px 0 16px;color:#2E2627">Do not see your role? Send us your CV.</h2><p style="font-size:16px;line-height:1.7;color:#5A4E50;margin:0 0 20px">Tell us about yourself and we will keep your details for future openings.</p><div style="font-size:14px;color:#5A4E50;line-height:1.9">CV formats: PDF, DOC, DOCX<br>Maximum size: 5 MB<br>Questions: info@ommegashree.com</div></div>
      <form method="POST" action="/enquiry">
        @csrf
        <input type="hidden" name="enquiry_type" value="Career">
        <div style="flex:1 1 560px;min-width:0;background:#fff;border:1px solid #EBDDE1;border-radius:28px;padding:40px;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:20px">
      <div><div class="form-label">Full name</div><input type="text" name="name" class="form-input"></div>
      <div><div class="form-label">Email</div><input type="email" name="email" class="form-input"></div>
      <div><div class="form-label">Phone</div><input type="text" name="phone" class="form-input"></div>
      <div><div class="form-label">Position</div><input type="text" name="position" class="form-input" value="General application"></div>
      <div style="grid-column:span 2"><div class="form-label">CV</div><div style="border:1.5px dashed #B3305A;border-radius:14px;background:#F9EBEF;padding:22px;text-align:center;font-size:14px;color:#B3305A;font-weight:600">Drop your CV here or browse</div></div>
      <div style="grid-column:span 2"><div class="form-label">Message (optional)</div><textarea name="message" rows="4" class="form-input" style="height:96px;resize:vertical;padding:14px 16px"></textarea></div>
      <div style="grid-column:span 2;display:flex;flex-wrap:wrap;gap:16px;justify-content:space-between;align-items:center"><button type="submit" class="btn-primary">Submit application</button></div>
      </div>
      </form>
    </div>
  </div>
</div>

<style>
  @media (max-width:1024px){
    [style*="padding:56px 80px 56px"]{padding-left:40px!important;padding-right:40px!important}
    [style*="padding:72px 80px 24px"]{padding-left:40px!important;padding-right:40px!important}
    [style*="padding:56px 80px 24px"]{padding-left:40px!important;padding-right:40px!important}
    [style*="margin:56px 80px 72px"]{margin-left:0!important;margin-right:0!important}
    [style*="font-size:56px"]{font-size:44px!important}
    [style*="font-size:36px"]{font-size:30px!important}
    [style*="font-size:32px"]{font-size:28px!important}
    [style*="grid-template-columns:repeat(3,minmax(0,1fr))"]{grid-template-columns:repeat(2,1fr)!important}
    [style*="grid-template-columns:repeat(4,minmax(0,1fr))"]{grid-template-columns:repeat(2,1fr)!important}
    [style*="grid-template-columns:repeat(2,minmax(0,1fr))"]{grid-template-columns:1fr!important}
    [style*="flex-wrap:wrap"][style*="gap:40px"]{flex-direction:column!important;align-items:stretch!important}
    [style*="flex:1 1 340px"],[style*="flex:1 1 560px"]{flex:1 1 100%!important}
  }
  @media (max-width:768px){
    [style*="padding:56px 80px 56px"]{padding-left:20px!important;padding-right:20px!important}
    [style*="padding:72px 80px 24px"]{padding-left:20px!important;padding-right:20px!important}
    [style*="padding:56px 80px 24px"]{padding-left:20px!important;padding-right:20px!important}
    [style*="margin:56px 80px 72px"]{margin-left:0!important;margin-right:0!important}
    [style*="font-size:56px"]{font-size:34px!important}
    [style*="font-size:36px"]{font-size:26px!important}
    [style*="font-size:32px"]{font-size:24px!important}
    [style*="font-size:20px"]{font-size:18px!important}
    [style*="grid-template-columns:repeat(3,minmax(0,1fr))"]{grid-template-columns:1fr!important}
    [style*="grid-template-columns:repeat(4,minmax(0,1fr))"]{grid-template-columns:1fr!important}
    [style*="grid-template-columns:repeat(2,minmax(0,1fr))"]{grid-template-columns:1fr!important}
    [style*="flex-wrap:wrap"][style*="gap:40px"]{flex-direction:column!important;align-items:stretch!important}
    [style*="flex:1 1 340px"],[style*="flex:1 1 560px"]{flex:1 1 100%!important}
    [style*="height:100%"][style*="object-fit:cover"]{height:300px!important}
    [style*="padding:28px"]{padding:20px!important}
    [style*="padding:40px"]{padding:24px!important}
    [style*="justify-content:space-between"][style*="flex-wrap:wrap"]{justify-content:center!important}
  }
  @media (max-width:480px){
    [style*="padding:56px 80px 56px"]{padding-left:16px!important;padding-right:16px!important}
    [style*="padding:72px 80px 24px"]{padding-left:16px!important;padding-right:16px!important}
    [style*="padding:56px 80px 24px"]{padding-left:16px!important;padding-right:16px!important}
    [style*="margin:56px 80px 72px"]{margin-left:0!important;margin-right:0!important}
    [style*="font-size:56px"]{font-size:28px!important}
    [style*="font-size:36px"]{font-size:22px!important}
    [style*="font-size:32px"]{font-size:20px!important}
    [style*="font-size:20px"]{font-size:17px!important}
    [style*="grid-template-columns:repeat(3,minmax(0,1fr))"]{grid-template-columns:1fr!important}
    [style*="grid-template-columns:repeat(4,minmax(0,1fr))"]{grid-template-columns:1fr!important}
    [style*="grid-template-columns:repeat(2,minmax(0,1fr))"]{grid-template-columns:1fr!important}
    [style*="flex-wrap:wrap"][style*="gap:40px"]{flex-direction:column!important;align-items:stretch!important}
    [style*="flex:1 1 340px"],[style*="flex:1 1 560px"]{flex:1 1 100%!important}
    [style*="height:100%"][style*="object-fit:cover"]{height:250px!important}
    [style*="padding:28px"]{padding:16px!important}
    [style*="padding:40px"]{padding:20px!important}
  }
</style>
@endsection

