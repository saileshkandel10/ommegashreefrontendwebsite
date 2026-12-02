@php
$title = 'Edit Board Member: '.$boardMember->name;
$routePrefix = 'board-members';
$item = $boardMember;
$fields = [
    ['name' => 'name', 'label' => 'Full Name', 'type' => 'text', 'required' => true],
    ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
    ['name' => 'designation', 'label' => 'Designation', 'type' => 'text', 'required' => true],
    ['name' => 'qualification', 'label' => 'Qualification', 'type' => 'text'],
    ['name' => 'experience_years', 'label' => 'Experience (Years)', 'type' => 'text'],
    ['name' => 'bio', 'label' => 'Biography', 'type' => 'textarea', 'rows' => 8],
    ['name' => 'image', 'label' => 'Photo', 'type' => 'image'],
    ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'text', 'input_type' => 'number'],
    ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox'],
    ['name' => 'meta', 'label' => 'SEO Meta (JSON)', 'type' => 'textarea', 'rows' => 4],
];
@endphp

@include('admin.partials.form')