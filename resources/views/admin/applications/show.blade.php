<x-admin.layout.app :pageTitle="'Application: '.$application->name">
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-title">Application Details</h1>
            <p class="admin-page-subtitle">Job: {{ $application->job->title ?? 'N/A' }}</p>
        </div>
        <a href="{{ route('admin.applications.index') }}" class="btn btn-outline">Back to List</a>
    </div>

    <div class="admin-table-wrap" style="padding:24px;">
        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(280px,1fr)); gap:24px;">
            <div>
                <h3 style="font-family:Sora; font-size:16px; font-weight:600; margin-bottom:16px; color:var(--color-text);">Applicant Information</h3>
                <table style="width:100%;">
                    <tr><td style="padding:8px 0; color:var(--color-muted); font-size:14px;">Name</td><td style="padding:8px 0; font-weight:500;">{{ $application->name }}</td></tr>
                    <tr><td style="padding:8px 0; color:var(--color-muted); font-size:14px;">Email</td><td style="padding:8px 0;">{{ $application->email }}</td></tr>
                    <tr><td style="padding:8px 0; color:var(--color-muted); font-size:14px;">Phone</td><td style="padding:8px 0;">{{ $application->phone ?? '—' }}</td></tr>
                    <tr><td style="padding:8px 0; color:var(--color-muted); font-size:14px;">Address</td><td style="padding:8px 0;">{{ $application->address ?? '—' }}</td></tr>
                    <tr><td style="padding:8px 0; color:var(--color-muted); font-size:14px;">LinkedIn</td><td style="padding:8px 0;">{{ $application->linkedin ?? '—' }}</td></tr>
                    <tr><td style="padding:8px 0; color:var(--color-muted); font-size:14px;">Portfolio</td><td style="padding:8px 0;">{{ $application->portfolio ?? '—' }}</td></tr>
                </table>
            </div>

            <div>
                <h3 style="font-family:Sora; font-size:16px; font-weight:600; margin-bottom:16px; color:var(--color-text);">Job Details</h3>
                <table style="width:100%;">
                    <tr><td style="padding:8px 0; color:var(--color-muted); font-size:14px;">Position</td><td style="padding:8px 0; font-weight:500;">{{ $application->job->title ?? 'N/A' }}</td></tr>
                    <tr><td style="padding:8px 0; color:var(--color-muted); font-size:14px;">Department</td><td style="padding:8px 0;">{{ $application->job->department ?? '—' }}</td></tr>
                    <tr><td style="padding:8px 0; color:var(--color-muted); font-size:14px;">Type</td><td style="padding:8px 0;">{{ $application->job->employment_type ?? '—' }}</td></tr>
                    <tr><td style="padding:8px 0; color:var(--color-muted); font-size:14px;">Experience Level</td><td style="padding:8px 0;">{{ $application->job->experience_level ?? '—' }}</td></tr>
                    <tr><td style="padding:8px 0; color:var(--color-muted); font-size:14px;">Applied On</td><td style="padding:8px 0;">{{ $application->created_at->format('M d, Y H:i') }}</td></tr>
                </table>
            </div>
        </div>

        <div style="margin-top:24px; padding-top:24px; border-top:1px solid var(--color-border);">
            <h3 style="font-family:Sora; font-size:16px; font-weight:600; margin-bottom:16px; color:var(--color-text);">Cover Letter</h3>
            <div style="background:var(--color-bg); padding:20px; border-radius:8px; white-space:pre-wrap; line-height:1.7;">{{ $application->cover_letter ?? 'No cover letter provided.' }}</div>
        </div>

        @if($application->resume)
        <div style="margin-top:24px; padding-top:24px; border-top:1px solid var(--color-border);">
            <h3 style="font-family:Sora; font-size:16px; font-weight:600; margin-bottom:16px; color:var(--color-text);">Resume</h3>
            <a href="{{ asset($application->resume) }}" target="_blank" class="btn btn-primary">View Resume</a>
        </div>
        @endif

        <div style="margin-top:24px; padding-top:24px; border-top:1px solid var(--color-border);">
            <h3 style="font-family:Sora; font-size:16px; font-weight:600; margin-bottom:16px; color:var(--color-text);">Update Status</h3>
            <form action="{{ route('admin.applications.update', $application) }}" method="POST" style="display:flex; gap:12px; align-items:center; flex-wrap:wrap;">
                @method('PUT')
                @csrf
                <select name="status" class="form-select" style="width:auto; min-width:200px;">
                    <option value="pending" {{ $application->status === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="reviewed" {{ $application->status === 'reviewed' ? 'selected' : '' }}>Reviewed</option>
                    <option value="shortlisted" {{ $application->status === 'shortlisted' ? 'selected' : '' }}>Shortlisted</option>
                    <option value="rejected" {{ $application->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                    <option value="hired" {{ $application->status === 'hired' ? 'selected' : '' }}>Hired</option>
                </select>
                <input type="text" name="notes" class="form-input" placeholder="Admin notes (optional)" style="width:auto; flex:1; min-width:200px;">
                <button type="submit" class="btn btn-primary">Update</button>
            </form>
        </div>

        @if($application->notes)
        <div style="margin-top:16px; padding:16px; background:var(--color-bg); border-radius:8px;">
            <strong>Admin Notes:</strong>
            <p style="margin-top:8px; white-space:pre-wrap;">{{ $application->notes }}</p>
        </div>
        @endif
    </div>
</x-admin.layout.app>