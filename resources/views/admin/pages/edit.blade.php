@php
$title = 'Edit About Page: '.$page->title;
$routePrefix = 'pages';
$item = $page;
$fields = [
    ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'required' => true],
    ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
    ['name' => 'type', 'label' => 'Page Type', 'type' => 'select', 'options' => $types],
    ['name' => 'short_description', 'label' => 'Short Description', 'type' => 'textarea', 'rows' => 3],
    ['name' => 'content', 'label' => 'Content (English)', 'type' => 'textarea', 'rows' => 12],
    ['name' => 'content_ne', 'label' => 'Content (Nepali)', 'type' => 'textarea', 'rows' => 12],
    ['name' => 'image', 'label' => 'Image', 'type' => 'image'],
    ['name' => 'banner_image', 'label' => 'Banner Image', 'type' => 'image'],
    ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'text', 'input_type' => 'number'],
    ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox'],
    ['name' => 'meta', 'label' => 'SEO Meta (JSON)', 'type' => 'textarea', 'rows' => 4],
    ['name' => 'meta_ne', 'label' => 'SEO Meta Nepali (JSON)', 'type' => 'textarea', 'rows' => 4],
];
@endphp

@include('admin.partials.form')