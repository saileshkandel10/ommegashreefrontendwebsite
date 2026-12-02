@php
$title = 'Product Categories';
$routePrefix = 'categories';
$items = $categories;
$columns = [
    ['label' => 'Name', 'field' => 'name'],
    ['label' => 'Group', 'field' => 'category_group', 'render' => fn($i) => $i->category_group ? '<span class="status-badge status-featured">'.$i->category_group.'</span>' : '—'],
    ['label' => 'Status', 'field' => 'is_active', 'render' => fn($i) => '<span class="status-badge status-'.($i->is_active ? 'active' : 'inactive').'">'.($i->is_active ? 'Active' : 'Inactive').'</span>'],
    ['label' => 'Products', 'field' => 'id', 'render' => fn($i) => $i->products_count ?? $i->products()->count()],
    ['label' => 'Order', 'field' => 'sort_order'],
    ['label' => 'Updated', 'field' => 'updated_at'],
];
$emptyMessage = 'No categories yet.';
@endphp

@include('admin.partials.index')