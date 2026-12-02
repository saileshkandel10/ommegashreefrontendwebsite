@extends('admin.layout.app')

@section('pageTitle', 'Dashboard')
@section('title', 'Dashboard')

@section('content')
<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Dashboard</h1>
        <p class="admin-page-subtitle">Welcome back, {{ auth()->user()->name }}. Here's an overview of your content.</p>
    </div>
</div>

<!-- Stats Cards -->
<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:20px; margin-bottom:32px;">
    <div class="stat-card" style="background:var(--color-card); border:1px solid var(--color-border); border-radius:12px; padding:24px; display:flex; align-items:center; gap:16px;">
        <div style="width:56px; height:56px; border-radius:12px; background:linear-gradient(135deg,var(--color-primary),var(--color-tertiary)); display:flex; align-items:center; justify-content:center;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
        </div>
        <div>
            <div style="font-family:Sora; font-size:28px; font-weight:700; color:var(--color-text);">{{ $stats['pages'] ?? 0 }}</div>
            <div style="font-size:13px; color:var(--color-muted);">About Pages</div>
        </div>
    </div>

    <div class="stat-card" style="background:var(--color-card); border:1px solid var(--color-border); border-radius:12px; padding:24px; display:flex; align-items:center; gap:16px;">
        <div style="width:56px; height:56px; border-radius:12px; background:linear-gradient(135deg,var(--color-secondary),var(--color-tertiary)); display:flex; align-items:center; justify-content:center;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
        </div>
        <div>
            <div style="font-family:Sora; font-size:28px; font-weight:700; color:var(--color-text);">{{ $stats['products'] ?? 0 }}</div>
            <div style="font-size:13px; color:var(--color-muted);">Products</div>
        </div>
    </div>

    <div class="stat-card" style="background:var(--color-card); border:1px solid var(--color-border); border-radius:12px; padding:24px; display:flex; align-items:center; gap:16px;">
        <div style="width:56px; height:56px; border-radius:12px; background:linear-gradient(135deg,var(--color-tertiary),var(--color-primary)); display:flex; align-items:center; justify-content:center;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
        </div>
        <div>
            <div style="font-family:Sora; font-size:28px; font-weight:700; color:var(--color-text);">{{ $stats['departments'] ?? 0 }}</div>
            <div style="font-size:13px; color:var(--color-muted);">Departments</div>
        </div>
    </div>

    <div class="stat-card" style="background:var(--color-card); border:1px solid var(--color-border); border-radius:12px; padding:24px; display:flex; align-items:center; gap:16px;">
        <div style="width:56px; height:56px; border-radius:12px; background:linear-gradient(135deg,#dc2626,#ef4444); display:flex; align-items:center; justify-content:center;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        </div>
        <div>
            <div style="font-family:Sora; font-size:28px; font-weight:700; color:var(--color-text);">{{ $stats['inquiries'] ?? 0 }}</div>
            <div style="font-size:13px; color:var(--color-muted);">Inquiries</div>
        </div>
    </div>

    <div class="stat-card" style="background:var(--color-card); border:1px solid var(--color-border); border-radius:12px; padding:24px; display:flex; align-items:center; gap:16px;">
        <div style="width:56px; height:56px; border-radius:12px; background:linear-gradient(135deg,#059669,#10b981); display:flex; align-items:center; justify-content:center;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        </div>
        <div>
            <div style="font-family:Sora; font-size:28px; font-weight:700; color:var(--color-text);">{{ $stats['jobs'] ?? 0 }}</div>
            <div style="font-size:13px; color:var(--color-muted);">Job Openings</div>
        </div>
    </div>

    <div class="stat-card" style="background:var(--color-card); border:1px solid var(--color-border); border-radius:12px; padding:24px; display:flex; align-items:center; gap:16px;">
        <div style="width:56px; height:56px; border-radius:12px; background:linear-gradient(135deg,#7c3aed,#a855f7); display:flex; align-items:center; justify-content:center;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
        </div>
        <div>
            <div style="font-family:Sora; font-size:28px; font-weight:700; color:var(--color-text);">{{ $stats['applications'] ?? 0 }}</div>
            <div style="font-size:13px; color:var(--color-muted);">Applications</div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(280px,1fr)); gap:20px;">
    <div class="admin-table-wrap" style="padding:24px;">
        <h3 style="font-family:Sora; font-size:16px; font-weight:600; margin-bottom:16px;">Quick Actions</h3>
        <div style="display:grid; grid-template-columns:repeat(2,1fr); gap:12px;">
            <a href="{{ route('admin.pages.create') }}" class="btn btn-outline" style="justify-content:center;">+ Add About Page</a>
            <a href="{{ route('admin.products.create') }}" class="btn btn-outline" style="justify-content:center;">+ Add Product</a>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-outline" style="justify-content:center;">+ Add Category</a>
            <a href="{{ route('admin.departments.create') }}" class="btn btn-outline" style="justify-content:center;">+ Add Department</a>
            <a href="{{ route('admin.jobs.create') }}" class="btn btn-outline" style="justify-content:center;">+ Add Job</a>
            <a href="{{ route('admin.posts.create') }}" class="btn btn-outline" style="justify-content:center;">+ Add Post</a>
            <a href="{{ route('admin.downloads.create') }}" class="btn btn-outline" style="justify-content:center;">+ Add Download</a>
            <a href="{{ route('admin.gallery-albums.create') }}" class="btn btn-outline" style="justify-content:center;">+ Add Gallery Album</a>
        </div>
    </div>

    <div class="admin-table-wrap" style="padding:24px;">
        <h3 style="font-family:Sora; font-size:16px; font-weight:600; margin-bottom:16px;">Recent Inquiries</h3>
        @if($recentInquiries->isEmpty())
            <div class="empty-state">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                <h3>No inquiries yet</h3>
            </div>
        @else
            <div style="overflow-x:auto;">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Subject</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentInquiries as $inquiry)
                        <tr>
                            <td>{{ $inquiry->name }}</td>
                            <td><span class="status-badge status-{{ $inquiry->status }}">{{ ucfirst($inquiry->type ?? 'general') }}</span></td>
                            <td>{{ Str::limit($inquiry->subject ?? $inquiry->message, 40) }}</td>
                            <td><span class="status-badge status-{{ $inquiry->status }}">{{ ucfirst($inquiry->status) }}</span></td>
                            <td>{{ $inquiry->created_at->format('M d, Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div style="text-align:right; margin-top:12px;">
                <a href="{{ route('admin.inquiries.index') }}" class="btn btn-sm btn-outline">View All</a>
            </div>
        @endif
    </div>
</div>
@endsection