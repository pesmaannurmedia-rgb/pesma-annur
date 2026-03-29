<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with(['user', 'category'])->latest('published_at')->paginate(10);
        return view('admin.posts.index', compact('posts'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.posts.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string',
            'body_content' => 'required|string',
            'image_path' => 'nullable|image|max:2048',
            'image_caption' => 'nullable|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'published_at' => 'nullable|date',
            'is_published' => 'nullable|boolean',
        ]);

        $post = new Post($request->except('image_path', 'is_published'));
        $post->user_id = auth()->id();
        $post->slug = Str::slug($request->title);

        if ($request->hasFile('image_path')) {
            $post->image_path = $request->file('image_path')->store('posts', 'public');
        }

        // Handle published_at: use custom date if provided, otherwise use now() if published
        if ($request->filled('published_at')) {
            $post->published_at = $request->published_at;
        } elseif ($request->has('is_published')) {
            $post->published_at = now();
        }

        $post->save();

        return redirect()->route('admin.posts.index')->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Post $post)
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.posts.edit', compact('post', 'categories'));
    }

    public function update(Request $request, Post $post)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string',
            'body_content' => 'required|string',
            'image_path' => 'nullable|image|max:2048',
            'image_caption' => 'nullable|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'published_at' => 'nullable|date',
            'is_published' => 'nullable|boolean',
        ]);

        // Explicitly set each field to ensure they save
        $post->title = $request->input('title');
        $post->excerpt = $request->input('excerpt');
        $post->body_content = $request->input('body_content');
        $post->image_caption = $request->input('image_caption');
        $post->category_id = $request->input('category_id') ?: null;
        $post->meta_title = $request->input('meta_title');
        $post->meta_description = $request->input('meta_description');
        $post->meta_keywords = $request->input('meta_keywords');

        // Update slug if title changed
        if ($request->input('title') !== $post->getOriginal('title')) {
            $post->slug = Str::slug($request->input('title'));
        }

        // Handle image upload
        if ($request->hasFile('image_path')) {
            $post->image_path = $request->file('image_path')->store('posts', 'public');
        }

        // Handle published_at
        if ($request->filled('published_at')) {
            $post->published_at = $request->input('published_at');
        } elseif ($request->has('is_published') && !$post->getOriginal('published_at')) {
            $post->published_at = now();
        } elseif (!$request->has('is_published')) {
            $post->published_at = null;
        }

        \Illuminate\Support\Facades\Log::info('Post update', [
            'id' => $post->id,
            'category_id' => $post->category_id,
            'title' => $post->title,
            'dirty' => $post->getDirty(),
        ]);

        $post->save();

        return redirect()->route('admin.posts.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('admin.posts.index')->with('success', 'Artikel berhasil dihapus.');
    }

    public function duplicate($id)
    {
        $post = Post::findOrFail($id);
        $newPost = $post->replicate();
        $newPost->title = $post->title . ' (Copy)';
        $newPost->slug = Str::slug($newPost->title) . '-' . time();
        $newPost->published_at = null; // Save as Draft
        $newPost->save();

        return redirect()->route('admin.posts.index')->with('success', 'Artikel berhasil diduplikat sebagai Draft.');
    }
}
