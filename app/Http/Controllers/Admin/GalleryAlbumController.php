<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryAlbum;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GalleryAlbumController extends Controller
{
    public function index()
    {
        $albums = GalleryAlbum::withCount('items')->orderBy('sort_order')->orderBy('title')->paginate(20);
        return view('admin.gallery-albums.index', compact('albums'));
    }

    public function create()
    {
        $categories = ['factory', 'events', 'products', 'team', 'csr', 'awards', 'other'];
        return view('admin.gallery-albums.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:gallery_albums,slug',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:50',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'meta' => 'nullable|array',
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $data['is_active'] = $request->boolean('is_active', true);

        GalleryAlbum::create($data);

        return redirect()->route('admin.gallery-albums.index')->with('success', 'Gallery album created successfully.');
    }

    public function edit(GalleryAlbum $galleryAlbum)
    {
        $categories = ['factory', 'events', 'products', 'team', 'csr', 'awards', 'other'];
        return view('admin.gallery-albums.edit', compact('galleryAlbum', 'categories'));
    }

    public function update(Request $request, GalleryAlbum $galleryAlbum)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:gallery_albums,slug,'.$galleryAlbum->id,
            'description' => 'nullable|string',
            'cover_image' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:50',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'meta' => 'nullable|array',
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $data['is_active'] = $request->boolean('is_active', true);

        $galleryAlbum->update($data);

        return redirect()->route('admin.gallery-albums.index')->with('success', 'Gallery album updated successfully.');
    }

    public function destroy(GalleryAlbum $galleryAlbum)
    {
        $galleryAlbum->delete();
        return redirect()->route('admin.gallery-albums.index')->with('success', 'Gallery album deleted successfully.');
    }

    public function reorder(Request $request)
    {
        foreach ($request->input('order', []) as $index => $id) {
            GalleryAlbum::where('id', $id)->update(['sort_order' => $index]);
        }
        return response()->json(['success' => true]);
    }
}