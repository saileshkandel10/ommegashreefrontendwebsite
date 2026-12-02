@php
$title = 'Edit Application: '.$application->name;
$routePrefix = 'applications';
$item = $application;
$fields = [
    ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'required' => true, 'options' => ['pending' => 'Pending', 'reviewed' => 'Reviewed', 'shortlisted' => 'Shortlisted', 'rejected' => 'Rejected', 'hired' => 'Hired']],
    ['name' => 'notes', 'label' => 'Admin Notes', 'type' => 'textarea', 'rows' => 4],
];
@endphp

@include('admin.partials.form')