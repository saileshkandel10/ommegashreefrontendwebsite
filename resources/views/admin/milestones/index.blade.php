@php
$title = 'Milestones';
$routePrefix = 'milestones';
$items = $milestones;
$columns = [
    ['label' => 'Title', 'field' => 'title'],
    ['label' => 'Year', 'field' => 'year'],
    ['label' => 'Date', 'field' => 'date'],
    ['label' => 'Status', 'field' => 'is_active', 'render' => fn($i) => '<span class="status-badge status-'.($i->is_active ? 'active' : 'inactive').'">'.($i->is_active ? 'Active' : 'Inactive').'</span>'],
    ['label' => 'Order', 'field' => 'sort_order'],
    ['label' => 'Updated', 'field' => 'updated_at'],
];
$emptyMessage = 'No milestones yet.';
@endphp

@include('admin.partials.index')