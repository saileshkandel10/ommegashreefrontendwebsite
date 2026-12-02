@php
$title = 'Highlights (Expertise & Services)';
$routePrefix = 'highlights';
$items = $highlights;
$columns = [
    ['label' => 'Title', 'field' => 'title'],
    ['label' => 'Category', 'field' => 'category', 'render' => fn($i) => $i->category ? '<span class="status-badge status-featured">'.ucfirst($i->category).'</span>' : '—'],
    ['label' => 'Status', 'field' => 'is_active', 'render' => fn($i) => '<span class="status-badge status-'.($i->is_active ? 'active' : 'inactive').'">'.($i->is_active ? 'Active' : 'Inactive').'</span>'],
    ['label' => 'Order', 'field' => 'sort_order'],
    ['label' => 'Updated', 'field' => 'updated_at'],
];
$emptyMessage = 'No highlights yet.';
@endphp

@include('admin.partials.index')