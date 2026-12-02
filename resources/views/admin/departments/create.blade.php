@php
$title = 'Create Department';
$routePrefix = 'departments';
$fields = [
    ['name' => 'name', 'label' => 'Department Name', 'type' => 'text', 'required' => true],
    ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
    ['name' => 'short_description', 'label' => 'Short Description', 'type' => 'textarea', 'rows' => 3],
    ['name' => 'description', 'label' => 'Full Description', 'type' => 'textarea', 'rows' => 8],
    ['name' => 'icon', 'label' => 'Icon Class', 'type' => 'text', 'placeholder' => 'e.g., flask, gear, microscope'],
    ['name' => 'image', 'label' => 'Card Image', 'type' => 'image'],
    ['name' => 'banner_image', 'label' => 'Banner Image', 'type' => 'image'],
    ['name' => 'responsibilities', 'label' => 'Responsibilities', 'type' => 'textarea', 'rows' => 6],
    ['name' => 'achievements', 'label' => 'Key Achievements', 'type' => 'textarea', 'rows' => 6],
    ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'text', 'input_type' => 'number'],
    ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox'],
    ['name' => 'meta', 'label' => 'SEO Meta (JSON)', 'type' => 'textarea', 'rows' => 4],
];
@endphp

@include('admin.partials.form')