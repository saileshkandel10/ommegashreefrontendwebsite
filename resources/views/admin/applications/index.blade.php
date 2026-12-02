@php
$title = 'Job Applications';
$routePrefix = 'applications';
$items = $applications;
$columns = [
    ['label' => 'Applicant', 'field' => 'name'],
    ['label' => 'Email', 'field' => 'email'],
    ['label' => 'Phone', 'field' => 'phone'],
    ['label' => 'Job', 'field' => 'job', 'render' => fn($i) => $i->job ? $i->job->title : '—'],
    ['label' => 'Status', 'field' => 'status', 'render' => fn($i) => '<span class="status-badge status-'.$i->status.'">'.ucfirst($i->status).'</span>'],
    ['label' => 'Applied', 'field' => 'created_at'],
];
$emptyMessage = 'No applications yet.';
$actions = ['view', 'edit', 'delete'];
@endphp

@include('admin.partials.index')