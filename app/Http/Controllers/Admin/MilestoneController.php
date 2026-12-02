<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Milestone;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MilestoneController extends Controller
{
    public function index()
    {
        $milestones = Milestone::orderBy('sort_order')->orderBy('year')->paginate(20);
        return view('admin.milestones.index', compact('milestones'));
    }

    public function create()
    {
        return view('admin.milestones.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:milestones,slug',
            'year' => 'required|string|max:10',
            'date' => 'nullable|date',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:100',
            'image' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'meta' => 'nullable|array',
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['title'].'-'.$data['year']);
        $data['is_active'] = $request->boolean('is_active', true);

        Milestone::create($data);

        return redirect()->route('admin.milestones.index')->with('success', 'Milestone created successfully.');
    }

    public function edit(Milestone $milestone)
    {
        return view('admin.milestones.edit', compact('milestone'));
    }

    public function update(Request $request, Milestone $milestone)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:milestones,slug,'.$milestone->id,
            'year' => 'required|string|max:10',
            'date' => 'nullable|date',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:100',
            'image' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'meta' => 'nullable|array',
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['title'].'-'.$data['year']);
        $data['is_active'] = $request->boolean('is_active', true);

        $milestone->update($data);

        return redirect()->route('admin.milestones.index')->with('success', 'Milestone updated successfully.');
    }

    public function destroy(Milestone $milestone)
    {
        $milestone->delete();
        return redirect()->route('admin.milestones.index')->with('success', 'Milestone deleted successfully.');
    }

    public function reorder(Request $request)
    {
        foreach ($request->input('order', []) as $index => $id) {
            Milestone::where('id', $id)->update(['sort_order' => $index]);
        }
        return response()->json(['success' => true]);
    }
}