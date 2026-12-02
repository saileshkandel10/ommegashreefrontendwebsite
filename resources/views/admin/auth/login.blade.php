@extends('admin.layout.app')

@section('pageTitle', 'Admin Login')
@section('title', 'Admin Login')

@section('content')
<div style="max-width:400px; margin:60px auto;">
    <div class="admin-form" style="padding:40px;">
        <h1 style="font-family:Sora; font-size:28px; font-weight:700; color:var(--color-primary); margin-bottom:8px; text-align:center;">Admin Login</h1>
        <p style="color:var(--color-muted); text-align:center; margin-bottom:24px;">Sign in to manage your content</p>

        @if(session('error'))
            <div style="background:#fef2f2; border:1px solid #fecaca; color:#dc2626; padding:12px; border-radius:8px; margin-bottom:16px;">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div style="background:#fef2f2; border:1px solid #fecaca; color:#dc2626; padding:12px; border-radius:8px; margin-bottom:16px;">
                <ul style="margin:0; padding-left:20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="/admin/login" class="space-y-5">
            @csrf
            <div>
                <label style="display:block; font-size:14px; font-weight:500; margin-bottom:6px; color:var(--color-text);">Email</label>
                <input name="email" type="email" placeholder="admin@megashree.com" class="form-input" required autofocus>
            </div>
            <div>
                <label style="display:block; font-size:14px; font-weight:500; margin-bottom:6px; color:var(--color-text);">Password</label>
                <input name="password" type="password" placeholder="••••••••" class="form-input" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%; margin-top:8px;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/></svg>
                Sign In
            </button>
        </form>
    </div>
</div>
@endsection