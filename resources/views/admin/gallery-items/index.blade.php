@php
$title = 'Gallery Items';
$routePrefix = 'gallery-items';
$items = $items;
$columns = [
    ['label' => 'Title', 'field' => 'title'],
    ['label' => 'Album', 'field' => 'album', 'render' => fn($i) => $i->album ? $i->album->title : '—'],
    ['label' => 'Image', 'field' => 'image', 'render' => fn($i) => $i->image ? '<img src="'.asset($i->image).'" alt="" style="width:60px;height:40px;object-fit:cover;border-radius:4px;">' : '—'],
    ['label' => 'Video', 'field' => 'video_url', 'render' => fn($i) => $i->video_url ? '<a href="'.$i->video_url.'" target="_blank" class="btn-icon" title="Watch"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"/></a>' : '—'],
    ['label' => 'Status', 'field' => 'is_active', 'render' => fn($i) => '<span class="status-badge status-'.($i->is_active ? 'active' : 'inactive').'">'.($i->is_active ? 'Active' : 'Inactive').'</span>'],
    ['label' => 'Order', 'field' => 'sort_order'],
    ['label' => 'Updated', 'field' => 'updated_at'],
];
$emptyMessage = 'No gallery items yet.';
@endphp

@include('admin.partials.index')