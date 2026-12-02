@php
$title = 'Edit Highlight: '.$highlight->title;
$routePrefix = 'highlights';
$item = $highlight;
$fields = [
    ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'required' => true],
    ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
    ['name' => 'category', 'label' => 'Category', 'type' => 'select', 'options' => $categories],
    ['name' => 'short_description', 'label' => 'Short Description', 'type' => 'textarea', 'rows' => 3],
    ['name' => 'content', 'label' => 'Full Content', 'type' => 'textarea', 'rows' => 10],
    ['name' => 'icon', 'label' => 'Icon Class', 'type' => 'text'],
    ['name' => 'image', 'label' => 'Image', 'type' => 'image'],
    ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'text', 'input_type' => 'number'],
    ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox'],
    ['name' => 'meta', 'label' => 'SEO Meta (JSON)', 'type' => 'textarea', 'rows' => 4],
];
@endphp

@include('admin.partials.form')