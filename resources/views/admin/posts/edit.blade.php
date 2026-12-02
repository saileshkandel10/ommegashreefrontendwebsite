@php
$title = 'Edit Post: '.$post->title;
$routePrefix = 'posts';
$item = $post;
$fields = [
    ['name' => 'type', 'label' => 'Type', 'type' => 'select', 'options' => $types, 'required' => true],
    ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'required' => true],
    ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
    ['name' => 'excerpt', 'label' => 'Excerpt', 'type' => 'textarea', 'rows' => 3],
    ['name' => 'content', 'label' => 'Content (English)', 'type' => 'textarea', 'rows' => 12],
    ['name' => 'content_ne', 'label' => 'Content (Nepali)', 'type' => 'textarea', 'rows' => 12],
    ['name' => 'image', 'label' => 'Featured Image', 'type' => 'image'],
    ['name' => 'author', 'label' => 'Author', 'type' => 'text'],
    ['name' => 'published_date', 'label' => 'Published Date', 'type' => 'text', 'input_type' => 'date'],
    ['name' => 'is_published', 'label' => 'Published', 'type' => 'checkbox'],
    ['name' => 'is_featured', 'label' => 'Featured', 'type' => 'checkbox'],
    ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'text', 'input_type' => 'number'],
    ['name' => 'meta', 'label' => 'SEO Meta (JSON)', 'type' => 'textarea', 'rows' => 4],
    ['name' => 'meta_ne', 'label' => 'SEO Meta Nepali (JSON)', 'type' => 'textarea', 'rows' => 4],
];
@endphp

@include('admin.partials.form')