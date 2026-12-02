@php
$title = 'Edit Gallery Album: '.$galleryAlbum->title;
$routePrefix = 'gallery-albums';
$item = $galleryAlbum;
$fields = [
    ['name' => 'title', 'label' => 'Album Title', 'type' => 'text', 'required' => true],
    ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
    ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'rows' => 4],
    ['name' => 'cover_image', 'label' => 'Cover Image', 'type' => 'image'],
    ['name' => 'category', 'label' => 'Category', 'type' => 'select', 'options' => array_combine($categories, $categories)],
    ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'text', 'input_type' => 'number'],
    ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox'],
    ['name' => 'meta', 'label' => 'SEO Meta (JSON)', 'type' => 'textarea', 'rows' => 4],
];
@endphp

@include('admin.partials.form')