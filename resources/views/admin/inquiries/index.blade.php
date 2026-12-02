@php
$title = 'All Inquiries';
$routePrefix = 'inquiries';
$items = $inquiries;
$columns = [
    ['label' => 'Name', 'field' => 'name'],
    ['label' => 'Email', 'field' => 'email'],
    ['label' => 'Phone', 'field' => 'phone'],
    ['label' => 'Type', 'field' => 'type', 'render' => fn($i) => $i->type ? '<span class="status-badge status-featured">'.ucfirst($i->type).'</span>' : '—'],
    ['label' => 'Subject', 'field' => 'subject', 'limit' => 40],
    ['label' => 'Status', 'field' => 'status', 'render' => fn($i) => '<span class="status-badge status-'.$i->status.'">'.ucfirst(str_replace('_', ' ', $i->status)).'</span>'],
    ['label' => 'Product/Job', 'field' => 'product', 'render' => fn($i) => $i->product ? $i->product->name : ($i->job ? $i->job->title : '—')],
    ['label' => 'Date', 'field' => 'created_at'],
];
$emptyMessage = 'No inquiries yet.';
$actions = ['view', 'edit', 'delete'];
@endphp

@include('admin.partials.index')