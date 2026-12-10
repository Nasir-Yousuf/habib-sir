<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\SiteCacheService;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::withCount('tours');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . trim((string) $request->search) . '%');
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $categories = $query->orderBy('sort_order')->paginate(20)->withQueryString();
        return view('pages.admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'slug' => 'nullable|string|max:120',
            'icon' => ['nullable', 'string', 'max:255', SiteCacheService::safeAssetPathRule()],
            'icon_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('icon_file')) {
            $validated['icon'] = SiteCacheService::storeMediaFile($request->file('icon_file'), 'categories', 'cat');
        }

        unset($validated['icon_file']);
        $validated['slug'] = !empty($validated['slug'])
            ? SiteCacheService::uniqueSlug(Category::class, $validated['slug'])
            : SiteCacheService::uniqueSlug(Category::class, $validated['name']);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active');

        $category = Category::create($validated);
        SiteCacheService::forgetCategories($category->id);

        return redirect()->back()->with('success', 'Category created successfully!');
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        $oldIcon = $category->icon;

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'slug' => 'nullable|string|max:120',
            'icon' => ['nullable', 'string', 'max:255', SiteCacheService::safeAssetPathRule()],
            'icon_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('icon_file')) {
            SiteCacheService::deletePublicStorageFile($oldIcon);
            $validated['icon'] = SiteCacheService::storeMediaFile($request->file('icon_file'), 'categories', 'cat');
        } elseif ($request->has('icon')) {
            $submittedIcon = trim((string) ($validated['icon'] ?? ''));
            $validated['icon'] = $submittedIcon !== '' ? $submittedIcon : null;
            if ($oldIcon && $oldIcon !== $validated['icon']) {
                SiteCacheService::deletePublicStorageFile($oldIcon);
            }
        }

        unset($validated['icon_file']);
        $submittedSlug = trim((string) ($validated['slug'] ?? ''));
        $validated['slug'] = ($submittedSlug !== '' && $submittedSlug !== $category->slug)
            ? SiteCacheService::uniqueSlug(Category::class, $submittedSlug, $category->id)
            : $category->slug;
        $validated['sort_order'] = $validated['sort_order'] ?? $category->sort_order ?? 0;
        $validated['is_active'] = $request->boolean('is_active');

        $category->update($validated);
        SiteCacheService::forgetCategories($category->id);

        return redirect()->back()->with('success', 'Category updated successfully!');
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $categoryId = $category->id;
        SiteCacheService::deletePublicStorageFile($category->icon);
        $category->delete();
        SiteCacheService::forgetCategories($categoryId);

        return redirect()->back()->with('success', 'Category deleted successfully!');
    }
}
