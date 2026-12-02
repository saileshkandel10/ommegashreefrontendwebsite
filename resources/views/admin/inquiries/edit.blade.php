@php
$title = 'Edit Inquiry: '.$inquiry->name;
$routePrefix = 'inquiries';
$item = $inquiry;
$fields = [
    ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'required' => true, 'options' => ['new' => 'New', 'in_progress' => 'In Progress', 'resolved' => 'Resolved', 'closed' => 'Closed']],
    ['name' => 'admin_notes', 'label' => 'Admin Notes', 'type' => 'textarea', 'rows' => 4],
];
@endphp

@include('admin.partials.form')