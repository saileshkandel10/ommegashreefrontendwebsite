@php
$title = 'Departments';
$routePrefix = 'departments';
$items = $departments;
$columns = [
    ['label' => 'Name', 'field' => 'name'],
    ['label' => 'Short Description', 'field' => 'short_description', 'limit' => 60],
    ['label' => 'Status', 'field' => 'is_active', 'render' => fn($i) => '<span class="status-badge status-'.($i->is_active ? 'active' : 'inactive').'">'.($i->is_active ? 'Active' : 'Inactive').'</span>'],
    ['label' => 'Image', 'field' => 'image', 'render' => fn($i) => $i->image ? '<img src="'.asset($i->image).'" alt="" style="width:50px;height:50px;object-fit:cover;border-radius:4px;">' : '—'],
    ['label' => 'Order', 'field' => 'sort_order'],
    ['label' => 'Updated', 'field' => 'updated_at'],
];
$emptyMessage = 'No departments yet.';
@endphp

@include('admin.partials.index')