@php
$title = 'Create Gallery Item';
$routePrefix = 'gallery-items';
$fields = [
    ['name' => 'album_id', 'label' => 'Album', 'type' => 'select', 'options' => $albums->pluck('title', 'id')->toArray()],
    ['name' => 'title', 'label' => 'Title', 'type' => 'text'],
    ['name' => 'image', 'label' => 'Image', 'type' => 'image', 'required' => true],
    ['name' => 'video_url', 'label' => 'Video URL', 'type' => 'text', 'input_type' => 'url', 'placeholder' => 'https://youtube.com/...'],
    ['name' => 'caption', 'label' => 'Caption', 'type' => 'textarea', 'rows' => 3],
    ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'text', 'input_type' => 'number'],
    ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox'],
];
@endphp

@include('admin.partials.form')