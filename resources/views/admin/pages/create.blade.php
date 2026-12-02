@php
$title = 'Create About Page';
$routePrefix = 'pages';
$fields = [
    ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'required' => true, 'placeholder' => 'e.g., Chairperson\'s Message'],
    ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'placeholder' => 'Auto-generated from title'],
    ['name' => 'type', 'label' => 'Page Type', 'type' => 'select', 'options' => $types, 'help' => 'Used for routing and categorization'],
    ['name' => 'short_description', 'label' => 'Short Description', 'type' => 'textarea', 'rows' => 3, 'placeholder' => 'Brief summary for listings'],
    ['name' => 'content', 'label' => 'Content (English)', 'type' => 'textarea', 'rows' => 12, 'placeholder' => 'Full page content with HTML'],
    ['name' => 'content_ne', 'label' => 'Content (Nepali)', 'type' => 'textarea', 'rows' => 12, 'placeholder' => 'Nepali translation'],
    ['name' => 'image', 'label' => 'Image', 'type' => 'image', 'placeholder' => '/images/about/image.jpg'],
    ['name' => 'banner_image', 'label' => 'Banner Image', 'type' => 'image', 'placeholder' => '/images/about/banner.jpg'],
    ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'text', 'input_type' => 'number', 'placeholder' => '0'],
    ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox'],
    ['name' => 'meta', 'label' => 'SEO Meta (JSON)', 'type' => 'textarea', 'rows' => 4, 'placeholder' => '{"title": "...", "description": "...", "keywords": "..."}', 'help' => 'Optional SEO fields as JSON'],
    ['name' => 'meta_ne', 'label' => 'SEO Meta Nepali (JSON)', 'type' => 'textarea', 'rows' => 4, 'placeholder' => '{"title": "...", "description": "...", "keywords": "..."}'],
];
@endphp

@include('admin.partials.form')