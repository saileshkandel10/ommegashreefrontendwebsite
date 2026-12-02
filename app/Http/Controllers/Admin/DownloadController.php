<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Download;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DownloadController extends Controller
{
    public function index()
    {
        $downloads = Download::orderBy('sort_order')->orderBy('published_date', 'desc')->paginate(20);
        return view('admin.downloads.index', compact('downloads'));
    }

    public function create()
    {
        $categories = ['annual-report', 'financial-statements', 'policies', 'presentations', 'notices', 'forms', 'other'];
        return view('admin.downloads.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:downloads,slug',
            'category' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'file_path' => 'required|string|max:500',
            'file_type' => 'nullable|string|max:20',
            'file_size' => 'nullable|integer|min:0',
            'published_date' => 'nullable|date',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'meta' => 'nullable|array',
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $data['is_active'] = $request->boolean('is_active', true);

        Download::create($data);

        return redirect()->route('admin.downloads.index')->with('success', 'Download created successfully.');
    }

    public function edit(Download $download)
    {
        $categories = ['annual-report', 'financial-statements', 'policies', 'presentations', 'notices', 'forms', 'other'];
        return view('admin.downloads.edit', compact('download', 'categories'));
    }

    public function update(Request $request, Download $download)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:downloads,slug,'.$download->id,
            'category' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'file_path' => 'required|string|max:500',
            'file_type' => 'nullable|string|max:20',
            'file_size' => 'nullable|integer|min:0',
            'published_date' => 'nullable|date',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'meta' => 'nullable|array',
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $data['is_active'] = $request->boolean('is_active', true);

        $download->update($data);

        return redirect()->route('admin.downloads.index')->with('success', 'Download updated successfully.');
    }

    public function destroy(Download $download)
    {
        $download->delete();
        return redirect()->route('admin.downloads.index')->with('success', 'Download deleted successfully.');
    }

    public function reorder(Request $request)
    {
        foreach ($request->input('order', []) as $index => $id) {
            Download::where('id', $id)->update(['sort_order' => $index]);
        }
        return response()->json(['success' => true]);
    }
}