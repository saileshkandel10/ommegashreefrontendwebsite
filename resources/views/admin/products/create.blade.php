@php
$title = 'Create Product';
$routePrefix = 'products';
$fields = [
    ['name' => 'category_id', 'label' => 'Category', 'type' => 'select', 'options' => $categories->pluck('name', 'id')->toArray(), 'required' => true],
    ['name' => 'name', 'label' => 'Product Name', 'type' => 'text', 'required' => true],
    ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
    ['name' => 'form', 'label' => 'Form', 'type' => 'text', 'placeholder' => 'Tablet, Capsule, Syrup, Injection'],
    ['name' => 'strength', 'label' => 'Strength', 'type' => 'text', 'placeholder' => 'e.g., 10mg, 500mg'],
    ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'rows' => 4],
    ['name' => 'composition', 'label' => 'Composition', 'type' => 'textarea', 'rows' => 3],
    ['name' => 'indication', 'label' => 'Indication', 'type' => 'textarea', 'rows' => 3],
    ['name' => 'dosage', 'label' => 'Dosage', 'type' => 'textarea', 'rows' => 3],
    ['name' => 'image', 'label' => 'Product Image', 'type' => 'image'],
    ['name' => 'brochure', 'label' => 'Brochure (PDF)', 'type' => 'file'],
    ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'text', 'input_type' => 'number'],
    ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox'],
    ['name' => 'is_featured', 'label' => 'Featured', 'type' => 'checkbox'],
    ['name' => 'meta', 'label' => 'SEO Meta (JSON)', 'type' => 'textarea', 'rows' => 4],
];
@endphp

@include('admin.partials.form')