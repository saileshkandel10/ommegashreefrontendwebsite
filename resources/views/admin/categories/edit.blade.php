@php
$title = 'Edit Category: '.$category->name;
$routePrefix = 'categories';
$item = $category;
$fields = [
    ['name' => 'name', 'label' => 'Name', 'type' => 'text', 'required' => true],
    ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
    ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'rows' => 4],
    ['name' => 'category_group', 'label' => 'Product Group', 'type' => 'select', 'options' => $groups],
    ['name' => 'image', 'label' => 'Image', 'type' => 'image'],
    ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'text', 'input_type' => 'number'],
    ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox'],
];
@endphp

@include('admin.partials.form')