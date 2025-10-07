<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::where('is_published', true)
            ->where('published_at', '<=', now())
            ->latest('published_at')
            ->paginate(10);
        return view('posts.index', compact('posts'));
    }

    public function show(Post $post)
    {
        // Pastikan post sudah dipublikasikan sebelum ditampilkan
        if (!$post->is_published || $post->published_at > now()) {
            abort(404);
        }
        return view('posts.show', compact('post'));
    }
}
