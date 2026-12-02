@php
$title = 'Edit Milestone: '.$milestone->title;
$routePrefix = 'milestones';
$item = $milestone;
$fields = [
    ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'required' => true],
    ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
    ['name' => 'year', 'label' => 'Year', 'type' => 'text', 'required' => true],
    ['name' => 'date', 'label' => 'Date', 'type' => 'text', 'input_type' => 'date'],
    ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'rows' => 6],
    ['name' => 'icon', 'label' => 'Icon Class', 'type' => 'text'],
    ['name' => 'image', 'label' => 'Image', 'type' => 'image'],
    ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'text', 'input_type' => 'number'],
    ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox'],
    ['name' => 'meta', 'label' => 'SEO Meta (JSON)', 'type' => 'textarea', 'rows' => 4],
];
@endphp

@include('admin.partials.form')