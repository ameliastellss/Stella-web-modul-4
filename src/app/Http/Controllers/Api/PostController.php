<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index()
    {
        return response()->json([
            'message' => 'Daftar post berhasil diambil.',
            'data' => Post::latest()->paginate(10),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|min:3|max:255',
            'body' => 'required|min:10',
            'status' => 'nullable|in:draft,published',
        ]);

        $validated['status'] = $validated['status'] ?? 'draft';
        $validated['slug'] = Str::slug($validated['title']) . '-' . time();
        $validated['published_at'] = $validated['status'] === 'published' ? now() : null;

        $post = Post::create($validated);

        return response()->json([
            'message' => 'Post berhasil dibuat.',
            'data' => $post,
        ], 201);
    }

    public function show(Post $post)
    {
        $post->load('comments');

        return response()->json([
            'message' => 'Detail post berhasil diambil.',
            'data' => $post,
        ]);
    }

    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'required|min:3|max:255',
            'body' => 'required|min:10',
            'status' => 'nullable|in:draft,published',
        ]);

        if ($post->title !== $validated['title']) {
            $validated['slug'] = Str::slug($validated['title']) . '-' . time();
        }

        $post->update($validated);

        return response()->json([
            'message' => 'Post berhasil diperbarui.',
            'data' => $post,
        ]);
    }

    public function destroy(Post $post)
    {
        $post->delete();

        return response()->json([
            'message' => 'Post berhasil dihapus.',
        ]);
    }
}
