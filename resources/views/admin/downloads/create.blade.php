@php
$title = 'Create Download';
$routePrefix = 'downloads';
$fields = [
    ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'required' => true],
    ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
    ['name' => 'category', 'label' => 'Category', 'type' => 'select', 'options' => array_combine($categories, $categories)],
    ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'rows' => 4],
    ['name' => 'file_path', 'label' => 'File Path', 'type' => 'file', 'required' => true, 'placeholder' => '/storage/downloads/file.pdf'],
    ['name' => 'file_type', 'label' => 'File Type', 'type' => 'text', 'placeholder' => 'pdf, xlsx, docx'],
    ['name' => 'file_size', 'label' => 'File Size (bytes)', 'type' => 'text', 'input_type' => 'number'],
    ['name' => 'published_date', 'label' => 'Published Date', 'type' => 'text', 'input_type' => 'date'],
    ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'text', 'input_type' => 'number'],
    ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox'],
    ['name' => 'meta', 'label' => 'SEO Meta (JSON)', 'type' => 'textarea', 'rows' => 4],
];
@endphp

@include('admin.partials.form')