<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        $validated = $request->validate([
            'author' => 'required|min:3|max:100',
            'body' => 'required|min:5|max:1000',
        ]);

        $post->comments()->create($validated);

        return redirect()->route('posts.show', $post)->with('success', 'Komentar berhasil ditambahkan.');
    }
}
