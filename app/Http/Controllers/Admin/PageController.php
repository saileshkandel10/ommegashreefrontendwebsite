<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageController extends Controller
{
    public function index()
    {
        $pages = Page::orderBy('sort_order')->orderBy('title')->paginate(20);
        return view('admin.pages.index', compact('pages'));
    }

    public function create()
    {
        $types = [
            'chairperson' => "Chairperson's Message",
            'vision' => 'Vision',
            'mission' => 'Mission',
            'board' => 'Board of Directors',
            'milestones' => 'Milestones & Achievements',
            'quality' => 'Quality Policy',
            'governance' => 'Corporate Governance',
            'who-we-are' => 'Who We Are',
            'expertise' => 'Our Expertise & Services',
            'about' => 'General About',
        ];
        return view('admin.pages.create', compact('types'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:pages,slug',
            'type' => 'nullable|string|max:50',
            'short_description' => 'nullable|string',
            'content' => 'nullable|string',
            'content_ne' => 'nullable|string',
            'image' => 'nullable|string|max:255',
            'banner_image' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'meta' => 'nullable|array',
            'meta_ne' => 'nullable|array',
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $data['is_active'] = $request->boolean('is_active', true);

        Page::create($data);

        return redirect()->route('admin.pages.index')->with('success', 'Page created successfully.');
    }

    public function edit(Page $page)
    {
        $types = [
            'chairperson' => "Chairperson's Message",
            'vision' => 'Vision',
            'mission' => 'Mission',
            'board' => 'Board of Directors',
            'milestones' => 'Milestones & Achievements',
            'quality' => 'Quality Policy',
            'governance' => 'Corporate Governance',
            'who-we-are' => 'Who We Are',
            'expertise' => 'Our Expertise & Services',
            'about' => 'General About',
        ];
        return view('admin.pages.edit', compact('page', 'types'));
    }

    public function update(Request $request, Page $page)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:pages,slug,'.$page->id,
            'type' => 'nullable|string|max:50',
            'short_description' => 'nullable|string',
            'content' => 'nullable|string',
            'content_ne' => 'nullable|string',
            'image' => 'nullable|string|max:255',
            'banner_image' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'meta' => 'nullable|array',
            'meta_ne' => 'nullable|array',
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $data['is_active'] = $request->boolean('is_active', true);

        $page->update($data);

        return redirect()->route('admin.pages.index')->with('success', 'Page updated successfully.');
    }

    public function destroy(Page $page)
    {
        $page->delete();
        return redirect()->route('admin.pages.index')->with('success', 'Page deleted successfully.');
    }

    public function reorder(Request $request)
    {
        foreach ($request->input('order', []) as $index => $id) {
            Page::where('id', $id)->update(['sort_order' => $index]);
        }
        return response()->json(['success' => true]);
    }
}