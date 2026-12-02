<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Highlight;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HighlightController extends Controller
{
    public function index()
    {
        $highlights = Highlight::orderBy('sort_order')->orderBy('title')->paginate(20);
        return view('admin.highlights.index', compact('highlights'));
    }

    public function create()
    {
        $categories = ['manufacturing', 'quality', 'r&d', 'regulatory', 'export', 'csr', 'other'];
        return view('admin.highlights.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:highlights,slug',
            'category' => 'nullable|string|max:50',
            'short_description' => 'nullable|string',
            'content' => 'nullable|string',
            'icon' => 'nullable|string|max:100',
            'image' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'meta' => 'nullable|array',
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $data['is_active'] = $request->boolean('is_active', true);

        Highlight::create($data);

        return redirect()->route('admin.highlights.index')->with('success', 'Highlight created successfully.');
    }

    public function edit(Highlight $highlight)
    {
        $categories = ['manufacturing', 'quality', 'r&d', 'regulatory', 'export', 'csr', 'other'];
        return view('admin.highlights.edit', compact('highlight', 'categories'));
    }

    public function update(Request $request, Highlight $highlight)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:highlights,slug,'.$highlight->id,
            'category' => 'nullable|string|max:50',
            'short_description' => 'nullable|string',
            'content' => 'nullable|string',
            'icon' => 'nullable|string|max:100',
            'image' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'meta' => 'nullable|array',
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $data['is_active'] = $request->boolean('is_active', true);

        $highlight->update($data);

        return redirect()->route('admin.highlights.index')->with('success', 'Highlight updated successfully.');
    }

    public function destroy(Highlight $highlight)
    {
        $highlight->delete();
        return redirect()->route('admin.highlights.index')->with('success', 'Highlight deleted successfully.');
    }

    public function reorder(Request $request)
    {
        foreach ($request->input('order', []) as $index => $id) {
            Highlight::where('id', $id)->update(['sort_order' => $index]);
        }
        return response()->json(['success' => true]);
    }
}