<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class JobController extends Controller
{
    public function index()
    {
        $jobs = Job::orderBy('sort_order')->latest()->paginate(20);
        return view('admin.jobs.index', compact('jobs'));
    }

    public function create()
    {
        $departments = ['R&D', 'Production', 'Quality Assurance', 'Quality Control', 'Sales & Marketing', 'Administration', 'HR', 'Finance', 'Regulatory', 'Supply Chain'];
        $employmentTypes = ['Full-time', 'Part-time', 'Contract', 'Internship'];
        $experienceLevels = ['Entry', 'Mid', 'Senior', 'Executive'];
        return view('admin.jobs.create', compact('departments', 'employmentTypes', 'experienceLevels'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:jobs,slug',
            'department' => 'nullable|string|max:100',
            'location' => 'nullable|string|max:100',
            'employment_type' => 'nullable|string|max:50',
            'experience_level' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'requirements' => 'nullable|string',
            'responsibilities' => 'nullable|string',
            'benefits' => 'nullable|string',
            'salary_range' => 'nullable|string|max:100',
            'deadline' => 'nullable|date',
            'vacancies' => 'nullable|integer|min:1',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'meta' => 'nullable|array',
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $data['is_active'] = $request->boolean('is_active', true);
        $data['is_featured'] = $request->boolean('is_featured', false);
        $data['vacancies'] = $data['vacancies'] ?? 1;

        Job::create($data);

        return redirect()->route('admin.jobs.index')->with('success', 'Job created successfully.');
    }

    public function edit(Job $job)
    {
        $departments = ['R&D', 'Production', 'Quality Assurance', 'Quality Control', 'Sales & Marketing', 'Administration', 'HR', 'Finance', 'Regulatory', 'Supply Chain'];
        $employmentTypes = ['Full-time', 'Part-time', 'Contract', 'Internship'];
        $experienceLevels = ['Entry', 'Mid', 'Senior', 'Executive'];
        return view('admin.jobs.edit', compact('job', 'departments', 'employmentTypes', 'experienceLevels'));
    }

    public function update(Request $request, Job $job)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:jobs,slug,'.$job->id,
            'department' => 'nullable|string|max:100',
            'location' => 'nullable|string|max:100',
            'employment_type' => 'nullable|string|max:50',
            'experience_level' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'requirements' => 'nullable|string',
            'responsibilities' => 'nullable|string',
            'benefits' => 'nullable|string',
            'salary_range' => 'nullable|string|max:100',
            'deadline' => 'nullable|date',
            'vacancies' => 'nullable|integer|min:1',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'meta' => 'nullable|array',
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $data['is_active'] = $request->boolean('is_active', true);
        $data['is_featured'] = $request->boolean('is_featured', false);
        $data['vacancies'] = $data['vacancies'] ?? 1;

        $job->update($data);

        return redirect()->route('admin.jobs.index')->with('success', 'Job updated successfully.');
    }

    public function destroy(Job $job)
    {
        $job->delete();
        return redirect()->route('admin.jobs.index')->with('success', 'Job deleted successfully.');
    }

    public function reorder(Request $request)
    {
        foreach ($request->input('order', []) as $index => $id) {
            Job::where('id', $id)->update(['sort_order' => $index]);
        }
        return response()->json(['success' => true]);
    }
}