@php
$title = 'Create Board Member';
$routePrefix = 'board-members';
$fields = [
    ['name' => 'name', 'label' => 'Full Name', 'type' => 'text', 'required' => true],
    ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
    ['name' => 'designation', 'label' => 'Designation', 'type' => 'text', 'required' => true, 'placeholder' => 'e.g., Chairman, Managing Director'],
    ['name' => 'qualification', 'label' => 'Qualification', 'type' => 'text', 'placeholder' => 'e.g., MBA, PhD'],
    ['name' => 'experience_years', 'label' => 'Experience (Years)', 'type' => 'text', 'placeholder' => 'e.g., 25+'],
    ['name' => 'bio', 'label' => 'Biography', 'type' => 'textarea', 'rows' => 8],
    ['name' => 'image', 'label' => 'Photo', 'type' => 'image'],
    ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'text', 'input_type' => 'number'],
    ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox'],
    ['name' => 'meta', 'label' => 'SEO Meta (JSON)', 'type' => 'textarea', 'rows' => 4],
];
@endphp

@include('admin.partials.form')