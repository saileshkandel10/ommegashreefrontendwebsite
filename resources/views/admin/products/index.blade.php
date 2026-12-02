@php
$title = 'Products';
$routePrefix = 'products';
$items = $products;
$columns = [
    ['label' => 'Name', 'field' => 'name'],
    ['label' => 'Category', 'field' => 'category', 'render' => fn($i) => $i->category ? $i->category->name : '—'],
    ['label' => 'Form/Strength', 'field' => 'form', 'render' => fn($i) => ($i->form ?? '').($i->strength ? ' '.$i->strength : '') ?: '—'],
    ['label' => 'Status', 'field' => 'is_active', 'render' => fn($i) => '<span class="status-badge status-'.($i->is_active ? ($i->is_featured ? 'featured' : 'active') : 'inactive').'">'.($i->is_featured ? 'Featured' : ($i->is_active ? 'Active' : 'Inactive')).'</span>'],
    ['label' => 'Image', 'field' => 'image', 'render' => fn($i) => $i->image ? '<img src="'.asset($i->image).'" alt="" style="width:50px;height:50px;object-fit:cover;border-radius:4px;">' : '—'],
    ['label' => 'Order', 'field' => 'sort_order'],
    ['label' => 'Updated', 'field' => 'updated_at'],
];
$emptyMessage = 'No products yet.';
@endphp

@include('admin.partials.index')