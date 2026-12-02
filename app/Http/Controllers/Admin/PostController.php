<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::orderBy('sort_order')->latest()->paginate(20);
        return view('admin.posts.index', compact('posts'));
    }

    public function create()
    {
        $types = [
            'blog' => 'Blog',
            'news' => 'News',
            'notice' => 'Notice',
            'announcement' => 'Announcement',
            'circular' => 'Circular',
        ];
        return view('admin.posts.create', compact('types'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => 'nullable|string|max:50',
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:posts,slug',
            'excerpt' => 'nullable|string',
            'content' => 'nullable|string',
            'content_ne' => 'nullable|string',
            'image' => 'nullable|string|max:255',
            'author' => 'nullable|string|max:100',
            'published_date' => 'nullable|date',
            'is_published' => 'boolean',
            'is_featured' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
            'meta' => 'nullable|array',
            'meta_ne' => 'nullable|array',
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $data['is_published'] = $request->boolean('is_published', false);
        $data['is_featured'] = $request->boolean('is_featured', false);

        Post::create($data);

        return redirect()->route('admin.posts.index')->with('success', 'Post created successfully.');
    }

    public function edit(Post $post)
    {
        $types = [
            'blog' => 'Blog',
            'news' => 'News',
            'notice' => 'Notice',
            'announcement' => 'Announcement',
            'circular' => 'Circular',
        ];
        return view('admin.posts.edit', compact('post', 'types'));
    }

    public function update(Request $request, Post $post)
    {
        $data = $request->validate([
            'type' => 'nullable|string|max:50',
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:posts,slug,'.$post->id,
            'excerpt' => 'nullable|string',
            'content' => 'nullable|string',
            'content_ne' => 'nullable|string',
            'image' => 'nullable|string|max:255',
            'author' => 'nullable|string|max:100',
            'published_date' => 'nullable|date',
            'is_published' => 'boolean',
            'is_featured' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
            'meta' => 'nullable|array',
            'meta_ne' => 'nullable|array',
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $data['is_published'] = $request->boolean('is_published', false);
        $data['is_featured'] = $request->boolean('is_featured', false);

        $post->update($data);

        return redirect()->route('admin.posts.index')->with('success', 'Post updated successfully.');
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('admin.posts.index')->with('success', 'Post deleted successfully.');
    }

    public function reorder(Request $request)
    {
        foreach ($request->input('order', []) as $index => $id) {
            Post::where('id', $id)->update(['sort_order' => $index]);
        }
        return response()->json(['success' => true]);
    }
}