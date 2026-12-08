<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Services\SiteCacheService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = Blog::with('user');

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $blogs = $query->latest()->paginate(15)->withQueryString();

        return view('pages.admin.blogs.index', compact('blogs'));
    }

    public function create()
    {
        return view('pages.admin.blogs.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'featured_image' => 'nullable|string|max:191',
            'featured_image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'is_published' => 'boolean',
        ]);

        if ($request->hasFile('featured_image_file')) {
            $file = $request->file('featured_image_file');
            $filename = 'blog_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('blogs', $filename, 'public');
            $validated['featured_image'] = 'storage/' . $path;
        }

        unset($validated['featured_image_file']);
        $validated['user_id'] = Auth::id();
        $validated['slug'] = SiteCacheService::uniqueSlug(Blog::class, $validated['title']);
        $validated['is_published'] = $request->boolean('is_published', true);
        $validated['published_at'] = $validated['is_published'] ? now() : null;

        Blog::create($validated);
        SiteCacheService::forgetBlogs();

        return redirect()->route('admin.blogs.index')->with('success', 'Blog article published successfully!');
    }

    public function edit($id)
    {
        $blog = Blog::findOrFail($id);
        return view('pages.admin.blogs.edit', compact('blog'));
    }

    public function update(Request $request, $id)
    {
        $blog = Blog::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'featured_image' => 'nullable|string|max:191',
            'featured_image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'is_published' => 'boolean',
        ]);

        if ($request->hasFile('featured_image_file')) {
            SiteCacheService::deletePublicStorageFile($blog->featured_image);
            $file = $request->file('featured_image_file');
            $filename = 'blog_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('blogs', $filename, 'public');
            $validated['featured_image'] = 'storage/' . $path;
        }

        unset($validated['featured_image_file']);
        $validated['slug'] = SiteCacheService::uniqueSlug(Blog::class, $validated['title'], $blog->id);
        $validated['is_published'] = $request->boolean('is_published');
        if ($validated['is_published'] && !$blog->published_at) {
            $validated['published_at'] = now();
        }

        $blog->update($validated);
        SiteCacheService::forgetBlogs();

        return redirect()->route('admin.blogs.index')->with('success', 'Blog article updated successfully!');
    }

    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);
        SiteCacheService::deletePublicStorageFile($blog->featured_image);
        $blog->delete();
        SiteCacheService::forgetBlogs();

        return redirect()->route('admin.blogs.index')->with('success', 'Blog article deleted.');
    }
}
