@php
$title = 'About Pages';
$routePrefix = 'pages';
$items = $pages;
$columns = [
    ['label' => 'Title', 'field' => 'title'],
    ['label' => 'Type', 'field' => 'type', 'render' => fn($i) => $i->type ? '<span class="status-badge status-featured">'.ucfirst($i->type).'</span>' : '—'],
    ['label' => 'Status', 'field' => 'is_active', 'render' => fn($i) => '<span class="status-badge status-'.($i->is_active ? 'active' : 'inactive').'">'.($i->is_active ? 'Active' : 'Inactive').'</span>'],
    ['label' => 'Order', 'field' => 'sort_order'],
    ['label' => 'Updated', 'field' => 'updated_at'],
];
$emptyMessage = 'No about pages yet.';
@endphp

@include('admin.partials.index')