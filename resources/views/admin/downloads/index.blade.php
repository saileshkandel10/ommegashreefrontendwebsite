@php
$title = 'Downloads';
$routePrefix = 'downloads';
$items = $downloads;
$columns = [
    ['label' => 'Title', 'field' => 'title'],
    ['label' => 'Category', 'field' => 'category', 'render' => fn($i) => $i->category ? '<span class="status-badge status-featured">'.ucfirst(str_replace('-', ' ', $i->category)).'</span>' : '—'],
    ['label' => 'File', 'field' => 'file_path', 'render' => fn($i) => $i->file_path ? '<a href="'.asset($i->file_path).'" target="_blank" style="font-size:12px;">'.basename($i->file_path).'</a>' : '—'],
    ['label' => 'Type', 'field' => 'file_type'],
    ['label' => 'Size', 'field' => 'file_size', 'render' => fn($i) => $i->file_size ? number_format($i->file_size/1024, 1).' KB' : '—'],
    ['label' => 'Published', 'field' => 'published_date'],
    ['label' => 'Downloads', 'field' => 'download_count'],
    ['label' => 'Status', 'field' => 'is_active', 'render' => fn($i) => '<span class="status-badge status-'.($i->is_active ? 'active' : 'inactive').'">'.($i->is_active ? 'Active' : 'Inactive').'</span>'],
    ['label' => 'Order', 'field' => 'sort_order'],
    ['label' => 'Updated', 'field' => 'updated_at'],
];
$emptyMessage = 'No downloads yet.';
@endphp

@include('admin.partials.index')