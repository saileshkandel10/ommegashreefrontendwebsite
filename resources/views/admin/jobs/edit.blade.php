@php
$title = 'Edit Job: '.$job->title;
$routePrefix = 'jobs';
$item = $job;
$fields = [
    ['name' => 'title', 'label' => 'Job Title', 'type' => 'text', 'required' => true],
    ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
    ['name' => 'department', 'label' => 'Department', 'type' => 'select', 'options' => array_combine($departments, $departments)],
    ['name' => 'location', 'label' => 'Location', 'type' => 'text'],
    ['name' => 'employment_type', 'label' => 'Employment Type', 'type' => 'select', 'options' => array_combine($employmentTypes, $employmentTypes)],
    ['name' => 'experience_level', 'label' => 'Experience Level', 'type' => 'select', 'options' => array_combine($experienceLevels, $experienceLevels)],
    ['name' => 'description', 'label' => 'Job Description', 'type' => 'textarea', 'rows' => 6],
    ['name' => 'requirements', 'label' => 'Requirements', 'type' => 'textarea', 'rows' => 6],
    ['name' => 'responsibilities', 'label' => 'Responsibilities', 'type' => 'textarea', 'rows' => 6],
    ['name' => 'benefits', 'label' => 'Benefits', 'type' => 'textarea', 'rows' => 4],
    ['name' => 'salary_range', 'label' => 'Salary Range', 'type' => 'text'],
    ['name' => 'deadline', 'label' => 'Application Deadline', 'type' => 'text', 'input_type' => 'date'],
    ['name' => 'vacancies', 'label' => 'Number of Vacancies', 'type' => 'text', 'input_type' => 'number'],
    ['name' => 'is_featured', 'label' => 'Featured', 'type' => 'checkbox'],
    ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox'],
    ['name' => 'meta', 'label' => 'SEO Meta (JSON)', 'type' => 'textarea', 'rows' => 4],
];
@endphp

@include('admin.partials.form')