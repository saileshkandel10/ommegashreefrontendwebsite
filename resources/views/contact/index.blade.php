@extends('layouts.app')

@section('title', 'Contact Us | Om Megashree Pharmaceuticals')
@section('content')
<div style="width:100%;max-width:1440px;margin:0 auto;background:#FBF8F9">
    <!-- Page Header -->
    <div style="background:#F9EBEF;padding:56px 80px 48px">
        <div style="font-size:14px;color:#5A4E50;margin-bottom:20px"><a href="/" style="color:#B3305A;font-weight:600">Home</a> &nbsp;/&nbsp; Contact</div>
        <div style="color:#B3305A;font-weight:600;font-size:14px;letter-spacing:1.5px">CONTACT US</div>
        <h1 style="font-family:Sora;font-weight:700;font-size:56px;line-height:1.15;margin:10px 0 14px;color:#2E2627;letter-spacing:-1px">Get in Touch</h1>
        <p style="font-size:18px;line-height:1.6;color:#5A4E50;margin:0;max-width:640px">Have questions about our products, career opportunities, or partnerships? We'd love to hear from you.</p>
    </div>

    <div style="padding:56px 80px 80px">
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(480px,1fr));gap:48px">
            <!-- Contact Form -->
            <div class="admin-form" style="background:#fff;border:1px solid #EBDDE1;border-radius:24px;padding:40px">
                <h2 style="font-family:Sora;font-weight:700;font-size:28px;margin-bottom:8px;color:#2E2627">Send us a Message</h2>
                <p style="color:#5A4E50;margin-bottom:32px">Fill out the form and we'll get back to you within 24 hours.</p>

                @if(session('status'))
                    <div style="background:#dcfce7;border:1px solid #bbf7d0;color:#166534;padding:16px;border-radius:12px;margin-bottom:24px">
                        {{ session('status') }}
                    </div>
                @endif

                @if($errors->any())
                    <div style="background:#fef2f2;border:1px solid #fecaca;color:#dc2626;padding:16px;border-radius:12px;margin-bottom:24px">
                        <ul style="margin:0;padding-left:20px">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="/contact" style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:20px">
                    @csrf
                    <input type="hidden" name="type" value="general">
                    <div style="grid-column:span 2">
                        <label class="form-label" for="name">Full Name <span class="required">*</span></label>
                        <input type="text" class="form-input" id="name" name="name" placeholder="Your name" required value="{{ old('name') }}">
                    </div>
                    <div>
                        <label class="form-label" for="email">Email <span class="required">*</span></label>
                        <input type="email" class="form-input" id="email" name="email" placeholder="you@example.com" required value="{{ old('email') }}">
                    </div>
                    <div>
                        <label class="form-label" for="phone">Phone</label>
                        <input type="text" class="form-input" id="phone" name="phone" placeholder="98XXXXXXXX" value="{{ old('phone') }}">
                    </div>
                    <div>
                        <label class="form-label" for="subject">Subject <span class="required">*</span></label>
                        <select class="form-input" id="subject" name="subject" required>
                            <option value="">Select a topic</option>
                            <option value="product_inquiry" {{ old('subject') === 'product_inquiry' ? 'selected' : '' }}>Product Inquiry</option>
                            <option value="career" {{ old('subject') === 'career' ? 'selected' : '' }}>Career Opportunities</option>
                            <option value="partnership" {{ old('subject') === 'partnership' ? 'selected' : '' }}>Business Partnership</option>
                            <option value="investor_relations" {{ old('subject') === 'investor_relations' ? 'selected' : '' }}>Investor Relations</option>
                            <option value="media" {{ old('subject') === 'media' ? 'selected' : '' }}>Media Inquiry</option>
                            <option value="general" {{ old('subject') === 'general' ? 'selected' : '' }}>General Inquiry</option>
                        </select>
                    </div>
                    <div style="grid-column:span 2">
                        <label class="form-label" for="company">Organization / Company</label>
                        <input type="text" class="form-input" id="company" name="company" placeholder="Hospital / Pharmacy / Company" value="{{ old('company') }}">
                    </div>
                    <div style="grid-column:span 2">
                        <label class="form-label" for="message">Message <span class="required">*</span></label>
                        <textarea class="form-textarea" id="message" name="message" rows="6" placeholder="Tell us how we can help you..." required>{{ old('message') }}</textarea>
                    </div>
                    <div style="grid-column:span 2">
                        <button type="submit" class="btn btn-primary" style="width:100%;padding:16px">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 2L11 13"/><path d="M22 2l-7 20-4-9-9-4 20-7z"/></svg>
                            Send Message
                        </button>
                    </div>
                </form>
            </div>

            <!-- Contact Info & Map -->
            <div style="display:flex;flex-direction:column;gap:24px">
                <!-- Contact Info Cards -->
                <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:16px">
                    <div class="admin-form" style="background:#fff;border:1px solid #EBDDE1;border-radius:16px;padding:24px;text-align:center">
                        <div style="width:56px;height:56px;border-radius:12px;background:#F9EBEF;color:#B3305A;display:flex;align-items:center;justify-content:center;margin:0 auto 16px">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        </div>
                        <h3 style="font-family:Sora;font-weight:600;font-size:16px;color:#2E2627;margin-bottom:8px">Visit Us</h3>
                        <p style="color:#5A4E50;font-size:14px;line-height:1.6">Om Megashree Pharmaceuticals Ltd.<br>Jugedi, Bharatpur-11, Chitwan, Nepal</p>
                    </div>

                    <div class="admin-form" style="background:#fff;border:1px solid #EBDDE1;border-radius:16px;padding:24px;text-align:center">
                        <div style="width:56px;height:56px;border-radius:12px;background:#F9EBEF;color:#B3305A;display:flex;align-items:center;justify-content:center;margin:0 auto 16px">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        </div>
                        <h3 style="font-family:Sora;font-weight:600;font-size:16px;color:#2E2627;margin-bottom:8px">Call Us</h3>
                        <p style="color:#5A4E50;font-size:14px;line-height:1.6">+977-56-XXXXXX<br>+977-98-XXXXXXXX</p>
                    </div>

                    <div class="admin-form" style="background:#fff;border:1px solid #EBDDE1;border-radius:16px;padding:24px;text-align:center">
                        <div style="width:56px;height:56px;border-radius:12px;background:#F9EBEF;color:#B3305A;display:flex;align-items:center;justify-content:center;margin:0 auto 16px">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        </div>
                        <h3 style="font-family:Sora;font-weight:600;font-size:16px;color:#2E2627;margin-bottom:8px">Email Us</h3>
                        <p style="color:#5A4E50;font-size:14px;line-height:1.6">info@megashree.com<br>sales@megashree.com</p>
                    </div>

                    <div class="admin-form" style="background:#fff;border:1px solid #EBDDE1;border-radius:16px;padding:24px;text-align:center">
                        <div style="width:56px;height:56px;border-radius:12px;background:#F9EBEF;color:#B3305A;display:flex;align-items:center;justify-content:center;margin:0 auto 16px">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        </div>
                        <h3 style="font-family:Sora;font-weight:600;font-size:16px;color:#2E2627;margin-bottom:8px">Business Hours</h3>
                        <p style="color:#5A4E50;font-size:14px;line-height:1.6">Sunday - Friday: 9:00 AM - 5:00 PM<br>Saturday: Closed</p>
                    </div>
                </div>

                <!-- Map -->
                <div class="admin-form" style="background:#fff;border:1px solid #EBDDE1;border-radius:16px;overflow:hidden">
                    <h3 style="font-family:Sora;font-weight:600;font-size:18px;color:#2E2627;margin:24px 24px 16px">Our Location</h3>
                    <div style="height:360px;width:100%">
                        <iframe src="{{ $settings['google_maps_embed'] ?? 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3532.748!2d84.426!3d27.678!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3995a2c4c8b5b5b5%3A0x123456789!2sOm%20Megashree%20Pharmaceuticals!5e0!3m2!1sen!2snp!4v1234567890' }}" width="100%" height="100%" style="border:0;border-radius:12px" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
  @media (max-width:1024px){
    [style*="padding:56px 80px 48px"]{padding-left:40px!important;padding-right:40px!important}
    [style*="padding:56px 80px 80px"]{padding-left:40px!important;padding-right:40px!important}
    [style*="font-size:56px"]{font-size:44px!important}
    [style*="grid-template-columns:repeat(auto-fit,minmax(480px,1fr))"]{grid-template-columns:1fr!important}
    [style*="grid-template-columns:repeat(2,1fr)"][style*="gap:16px"]{grid-template-columns:1fr!important}
    [style*="grid-template-columns:repeat(2,minmax(0,1fr))"]{grid-template-columns:1fr!important}
    [style*="height:360px"]{height:280px!important}
  }
  @media (max-width:768px){
    [style*="padding:56px 80px 48px"]{padding-left:20px!important;padding-right:20px!important}
    [style*="padding:56px 80px 80px"]{padding-left:20px!important;padding-right:20px!important}
    [style*="font-size:56px"]{font-size:34px!important}
    [style*="font-size:28px"]{font-size:24px!important}
    [style*="grid-template-columns:repeat(auto-fit,minmax(480px,1fr))"]{grid-template-columns:1fr!important}
    [style*="grid-template-columns:repeat(2,1fr)"][style*="gap:16px"]{grid-template-columns:1fr!important}
    [style*="grid-template-columns:repeat(2,minmax(0,1fr))"]{grid-template-columns:1fr!important}
    [style*="height:360px"]{height:250px!important}
    [style*="padding:40px"]{padding:24px!important}
    [style*="padding:24px"]{padding:20px!important}
  }
  @media (max-width:480px){
    [style*="padding:56px 80px 48px"]{padding-left:16px!important;padding-right:16px!important}
    [style*="padding:56px 80px 80px"]{padding-left:16px!important;padding-right:16px!important}
    [style*="font-size:56px"]{font-size:28px!important}
    [style*="font-size:28px"]{font-size:22px!important}
    [style*="grid-template-columns:repeat(auto-fit,minmax(480px,1fr))"]{grid-template-columns:1fr!important}
    [style*="grid-template-columns:repeat(2,1fr)"][style*="gap:16px"]{grid-template-columns:1fr!important}
    [style*="grid-template-columns:repeat(2,minmax(0,1fr))"]{grid-template-columns:1fr!important}
    [style*="height:360px"]{height:220px!important}
    [style*="padding:40px"]{padding:20px!important}
    [style*="padding:24px"]{padding:16px!important}
  }
</style>
@endsection