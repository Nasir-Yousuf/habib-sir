<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = Blog::where('is_published', true);

        if ($request->filled('category')) {
            $query->where('category', trim((string) $request->category));
        }

        if ($request->filled('search')) {
            $s = trim((string) $request->search);
            $query->where(function ($q) use ($s) {
                $q->where('title', 'like', "%{$s}%")
                  ->orWhere('excerpt', 'like', "%{$s}%")
                  ->orWhere('content', 'like', "%{$s}%");
            });
        }

        $blogs = $query->latest('published_at')->paginate(9)->withQueryString();
        $blogCategories = Blog::where('is_published', true)
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('pages.public.blog.index', compact('blogs', 'blogCategories'));
    }

    public function show($slug)
    {
        $blog = Blog::with('user')->where('slug', $slug)->where('is_published', true)->firstOrFail();
        $recentBlogs = Blog::where('id', '!=', $blog->id)->where('is_published', true)->latest('published_at')->take(4)->get();

        return view('pages.public.blog.show', compact('blog', 'recentBlogs'));
    }
}
