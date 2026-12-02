@php
$title = 'Gallery Albums';
$routePrefix = 'gallery-albums';
$items = $albums;
$columns = [
    ['label' => 'Title', 'field' => 'title'],
    ['label' => 'Category', 'field' => 'category', 'render' => fn($i) => $i->category ? '<span class="status-badge status-featured">'.ucfirst($i->category).'</span>' : '—'],
    ['label' => 'Items', 'field' => 'items_count', 'render' => fn($i) => $i->items_count ?? 0],
    ['label' => 'Cover', 'field' => 'cover_image', 'render' => fn($i) => $i->cover_image ? '<img src="'.asset($i->cover_image).'" alt="" style="width:60px;height:40px;object-fit:cover;border-radius:4px;">' : '—'],
    ['label' => 'Status', 'field' => 'is_active', 'render' => fn($i) => '<span class="status-badge status-'.($i->is_active ? 'active' : 'inactive').'">'.($i->is_active ? 'Active' : 'Inactive').'</span>'],
    ['label' => 'Order', 'field' => 'sort_order'],
    ['label' => 'Updated', 'field' => 'updated_at'],
];
$emptyMessage = 'No gallery albums yet.';
@endphp

@include('admin.partials.index')