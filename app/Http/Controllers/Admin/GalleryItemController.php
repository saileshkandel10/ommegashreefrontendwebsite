<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryAlbum;
use App\Models\GalleryItem;
use Illuminate\Http\Request;

class GalleryItemController extends Controller
{
    public function index()
    {
        $items = GalleryItem::with('album')->orderBy('sort_order')->latest()->paginate(30);
        return view('admin.gallery-items.index', compact('items'));
    }

    public function create()
    {
        $albums = GalleryAlbum::where('is_active', true)->orderBy('title')->get();
        return view('admin.gallery-items.create', compact('albums'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'album_id' => 'nullable|exists:gallery_albums,id',
            'title' => 'nullable|string|max:255',
            'image' => 'required|string|max:255',
            'video_url' => 'nullable|url|max:500',
            'caption' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active', true);

        GalleryItem::create($data);

        return redirect()->route('admin.gallery-items.index')->with('success', 'Gallery item created successfully.');
    }

    public function edit(GalleryItem $galleryItem)
    {
        $albums = GalleryAlbum::where('is_active', true)->orderBy('title')->get();
        return view('admin.gallery-items.edit', compact('galleryItem', 'albums'));
    }

    public function update(Request $request, GalleryItem $galleryItem)
    {
        $data = $request->validate([
            'album_id' => 'nullable|exists:gallery_albums,id',
            'title' => 'nullable|string|max:255',
            'image' => 'required|string|max:255',
            'video_url' => 'nullable|url|max:500',
            'caption' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active', true);

        $galleryItem->update($data);

        return redirect()->route('admin.gallery-items.index')->with('success', 'Gallery item updated successfully.');
    }

    public function destroy(GalleryItem $galleryItem)
    {
        $galleryItem->delete();
        return redirect()->route('admin.gallery-items.index')->with('success', 'Gallery item deleted successfully.');
    }

    public function reorder(Request $request)
    {
        foreach ($request->input('order', []) as $index => $id) {
            GalleryItem::where('id', $id)->update(['sort_order' => $index]);
        }
        return response()->json(['success' => true]);
    }
}