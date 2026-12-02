@php
$title = 'Blog / News / Notices';
$routePrefix = 'posts';
$items = $posts;
$columns = [
    ['label' => 'Title', 'field' => 'title'],
    ['label' => 'Type', 'field' => 'type', 'render' => fn($i) => $i->type ? '<span class="status-badge status-featured">'.ucfirst($i->type).'</span>' : '—'],
    ['label' => 'Author', 'field' => 'author'],
    ['label' => 'Published', 'field' => 'published_date'],
    ['label' => 'Status', 'field' => 'is_published', 'render' => fn($i) => '<span class="status-badge status-'.($i->is_published ? ($i->is_featured ? 'featured' : 'active') : 'inactive').'">'.($i->is_featured ? 'Featured' : ($i->is_published ? 'Published' : 'Draft')).'</span>'],
    ['label' => 'Views', 'field' => 'view_count'],
    ['label' => 'Order', 'field' => 'sort_order'],
    ['label' => 'Updated', 'field' => 'updated_at'],
];
$emptyMessage = 'No posts yet.';
@endphp

@include('admin.partials.index')