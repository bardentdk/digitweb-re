<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BlogController extends Controller
{
    public function index()
    {
        // Pagination pour la performance
        $posts = Post::where('is_published', true)
            ->latest('published_at')
            ->select('id', 'title', 'slug', 'excerpt', 'published_at', 'tags', 'featured_image_path', 'user_id')
            ->with('author:id,name') // Relation User author
            ->paginate(9);

        return Inertia::render('Blog/Index', [
            'posts' => $posts
        ]);
    }

    public function show($slug)
    {
        $post = Post::where('slug', $slug)
            ->where('is_published', true)
            ->with('author:id,name')
            ->firstOrFail();

        return Inertia::render('Blog/Show', [
            'post' => $post
        ]);
    }
}