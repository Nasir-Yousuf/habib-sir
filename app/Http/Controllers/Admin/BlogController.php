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
            $s = trim((string) $request->search);
            $query->where(function ($q) use ($s) {
                $q->where('title', 'like', "%{$s}%")
                  ->orWhere('category', 'like', "%{$s}%");
            });
        }

        if ($request->filled('is_published')) {
            $query->where('is_published', $request->boolean('is_published'));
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
            'slug' => 'nullable|string|max:255',
            'category' => 'required|string|max:100',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'featured_image' => ['nullable', 'string', 'max:255', SiteCacheService::safeAssetPathRule()],
            'featured_image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'is_published' => 'boolean',
        ]);

        if ($request->hasFile('featured_image_file')) {
            $validated['featured_image'] = SiteCacheService::storeMediaFile($request->file('featured_image_file'), 'blogs', 'blog');
        }

        unset($validated['featured_image_file']);
        $validated['user_id'] = Auth::id();
        $validated['slug'] = !empty($validated['slug'])
            ? SiteCacheService::uniqueSlug(Blog::class, $validated['slug'])
            : SiteCacheService::uniqueSlug(Blog::class, $validated['title']);
        $validated['is_published'] = $request->boolean('is_published');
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
        $oldImage = $blog->featured_image;

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'category' => 'required|string|max:100',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'featured_image' => ['nullable', 'string', 'max:255', SiteCacheService::safeAssetPathRule()],
            'featured_image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'is_published' => 'boolean',
        ]);

        if ($request->hasFile('featured_image_file')) {
            SiteCacheService::deletePublicStorageFile($oldImage);
            $validated['featured_image'] = SiteCacheService::storeMediaFile($request->file('featured_image_file'), 'blogs', 'blog');
        } elseif ($request->has('featured_image')) {
            $submittedImg = trim((string) ($validated['featured_image'] ?? ''));
            $validated['featured_image'] = $submittedImg !== '' ? $submittedImg : null;
            if ($oldImage && $oldImage !== $validated['featured_image']) {
                SiteCacheService::deletePublicStorageFile($oldImage);
            }
        }

        unset($validated['featured_image_file']);
        $submittedSlug = trim((string) ($validated['slug'] ?? ''));
        $validated['slug'] = ($submittedSlug !== '' && $submittedSlug !== $blog->slug)
            ? SiteCacheService::uniqueSlug(Blog::class, $submittedSlug, $blog->id)
            : $blog->slug;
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
