@php
$title = 'Create Milestone';
$routePrefix = 'milestones';
$fields = [
    ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'required' => true],
    ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
    ['name' => 'year', 'label' => 'Year', 'type' => 'text', 'required' => true, 'placeholder' => 'e.g., 2080 BS / 2023 AD'],
    ['name' => 'date', 'label' => 'Date', 'type' => 'text', 'input_type' => 'date'],
    ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'rows' => 6],
    ['name' => 'icon', 'label' => 'Icon Class', 'type' => 'text', 'placeholder' => 'e.g., trophy, award, certificate'],
    ['name' => 'image', 'label' => 'Image', 'type' => 'image'],
    ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'text', 'input_type' => 'number'],
    ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox'],
    ['name' => 'meta', 'label' => 'SEO Meta (JSON)', 'type' => 'textarea', 'rows' => 4],
];
@endphp

@include('admin.partials.form')