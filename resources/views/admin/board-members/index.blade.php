@php
$title = 'Board Members';
$routePrefix = 'board-members';
$items = $members;
$columns = [
    ['label' => 'Name', 'field' => 'name'],
    ['label' => 'Designation', 'field' => 'designation'],
    ['label' => 'Status', 'field' => 'is_active', 'render' => fn($i) => '<span class="status-badge status-'.($i->is_active ? 'active' : 'inactive').'">'.($i->is_active ? 'Active' : 'Inactive').'</span>'],
    ['label' => 'Order', 'field' => 'sort_order'],
    ['label' => 'Image', 'field' => 'image', 'render' => fn($i) => $i->image ? '<img src="'.asset($i->image).'" alt="" style="width:50px;height:50px;object-fit:cover;border-radius:4px;">' : '—'],
    ['label' => 'Updated', 'field' => 'updated_at'],
];
$emptyMessage = 'No board members yet.';
@endphp

@include('admin.partials.index')