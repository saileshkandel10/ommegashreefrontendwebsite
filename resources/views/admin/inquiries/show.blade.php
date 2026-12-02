<x-admin.layout.app :pageTitle="'Inquiry: '.$inquiry->name">
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-title">Inquiry Details</h1>
            <p class="admin-page-subtitle">{{ $inquiry->type ? ucfirst($inquiry->type) : 'General' }} inquiry from {{ $inquiry->name }}</p>
        </div>
        <a href="{{ route('admin.inquiries.index') }}" class="btn btn-outline">Back to List</a>
    </div>

    <div class="admin-table-wrap" style="padding:24px;">
        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(280px,1fr)); gap:24px;">
            <div>
                <h3 style="font-family:Sora; font-size:16px; font-weight:600; margin-bottom:16px; color:var(--color-text);">Contact Information</h3>
                <table style="width:100%;">
                    <tr><td style="padding:8px 0; color:var(--color-muted); font-size:14px;">Name</td><td style="padding:8px 0; font-weight:500;">{{ $inquiry->name }}</td></tr>
                    <tr><td style="padding:8px 0; color:var(--color-muted); font-size:14px;">Email</td><td style="padding:8px 0;">{{ $inquiry->email }}</td></tr>
                    <tr><td style="padding:8px 0; color:var(--color-muted); font-size:14px;">Phone</td><td style="padding:8px 0;">{{ $inquiry->phone ?? '—' }}</td></tr>
                    <tr><td style="padding:8px 0; color:var(--color-muted); font-size:14px;">Company</td><td style="padding:8px 0;">{{ $inquiry->company ?? '—' }}</td></tr>
                    <tr><td style="padding:8px 0; color:var(--color-muted); font-size:14px;">Type</td><td style="padding:8px 0;"><span class="status-badge status-featured">{{ $inquiry->type ? ucfirst($inquiry->type) : 'General' }}</span></td></tr>
                    <tr><td style="padding:8px 0; color:var(--color-muted); font-size:14px;">Subject</td><td style="padding:8px 0;">{{ $inquiry->subject ?? '—' }}</td></tr>
                </table>
            </div>

            <div>
                <h3 style="font-family:Sora; font-size:16px; font-weight:600; margin-bottom:16px; color:var(--color-text);">Related</h3>
                <table style="width:100%;">
                    @if($inquiry->product)
                    <tr><td style="padding:8px 0; color:var(--color-muted); font-size:14px;">Product</td><td style="padding:8px 0;">{{ $inquiry->product->name }}</td></tr>
                    @endif
                    @if($inquiry->job)
                    <tr><td style="padding:8px 0; color:var(--color-muted); font-size:14px;">Job</td><td style="padding:8px 0;">{{ $inquiry->job->title }}</td></tr>
                    @endif
                    <tr><td style="padding:8px 0; color:var(--color-muted); font-size:14px;">Status</td><td style="padding:8px 0;"><span class="status-badge status-{{ $inquiry->status }}">{{ ucfirst(str_replace('_', ' ', $inquiry->status)) }}</span></td></tr>
                    <tr><td style="padding:8px 0; color:var(--color-muted); font-size:14px;">Received</td><td style="padding:8px 0;">{{ $inquiry->created_at->format('M d, Y H:i') }}</td></tr>
                    <tr><td style="padding:8px 0; color:var(--color-muted); font-size:14px;">Responded</td><td style="padding:8px 0;">{{ $inquiry->responded_at ? $inquiry->responded_at->format('M d, Y H:i') : '—' }}</td></tr>
                </table>
            </div>
        </div>

        <div style="margin-top:24px; padding-top:24px; border-top:1px solid var(--color-border);">
            <h3 style="font-family:Sora; font-size:16px; font-weight:600; margin-bottom:16px; color:var(--color-text);">Message</h3>
            <div style="background:var(--color-bg); padding:20px; border-radius:8px; white-space:pre-wrap; line-height:1.7;">{{ $inquiry->message }}</div>
        </div>

        @if($inquiry->admin_notes)
        <div style="margin-top:24px; padding-top:24px; border-top:1px solid var(--color-border);">
            <h3 style="font-family:Sora; font-size:16px; font-weight:600; margin-bottom:16px; color:var(--color-text);">Admin Notes</h3>
            <div style="background:var(--color-accent); padding:20px; border-radius:8px; white-space:pre-wrap;">{{ $inquiry->admin_notes }}</div>
        </div>
        @endif

        <div style="margin-top:24px; padding-top:24px; border-top:1px solid var(--color-border);">
            <h3 style="font-family:Sora; font-size:16px; font-weight:600; margin-bottom:16px; color:var(--color-text);">Update Status</h3>
            <form action="{{ route('admin.inquiries.update', $inquiry) }}" method="POST" style="display:flex; gap:12px; align-items:center; flex-wrap:wrap;">
                @method('PUT')
                @csrf
                <select name="status" class="form-select" style="width:auto; min-width:200px;">
                    <option value="new" {{ $inquiry->status === 'new' ? 'selected' : '' }}>New</option>
                    <option value="in_progress" {{ $inquiry->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="resolved" {{ $inquiry->status === 'resolved' ? 'selected' : '' }}>Resolved</option>
                    <option value="closed" {{ $inquiry->status === 'closed' ? 'selected' : '' }}>Closed</option>
                </select>
                <input type="text" name="admin_notes" class="form-input" placeholder="Admin notes (optional)" style="width:auto; flex:1; min-width:200px;">
                <button type="submit" class="btn btn-primary">Update</button>
            </form>
        </div>
    </div>
</x-admin.layout.app>