@php
$title = 'Job Openings';
$routePrefix = 'jobs';
$items = $jobs;
$columns = [
    ['label' => 'Title', 'field' => 'title'],
    ['label' => 'Department', 'field' => 'department'],
    ['label' => 'Type', 'field' => 'employment_type'],
    ['label' => 'Level', 'field' => 'experience_level'],
    ['label' => 'Location', 'field' => 'location'],
    ['label' => 'Deadline', 'field' => 'deadline'],
    ['label' => 'Status', 'field' => 'is_active', 'render' => fn($i) => '<span class="status-badge status-'.($i->is_active ? ($i->is_featured ? 'featured' : 'active') : 'inactive').'">'.($i->is_featured ? 'Featured' : ($i->is_active ? 'Active' : 'Inactive')).'</span>'],
    ['label' => 'Applications', 'field' => 'id', 'render' => fn($i) => $i->applications_count ?? $i->applications()->count()],
    ['label' => 'Updated', 'field' => 'updated_at'],
];
$emptyMessage = 'No job openings yet.';
@endphp

@include('admin.partials.index')