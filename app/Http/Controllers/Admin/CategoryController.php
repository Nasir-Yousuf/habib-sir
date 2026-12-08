<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\SiteCacheService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('tours')->orderBy('sort_order')->paginate(20);
        return view('pages.admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'icon' => 'nullable|string|max:191',
            'icon_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'description' => 'nullable|string',
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('icon_file')) {
            $file = $request->file('icon_file');
            $filename = 'cat_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('categories', $filename, 'public');
            $validated['icon'] = 'storage/' . $path;
        }

        unset($validated['icon_file']);
        $validated['slug'] = SiteCacheService::uniqueSlug(Category::class, $validated['name']);
        $validated['is_active'] = $request->boolean('is_active', true);

        Category::create($validated);
        SiteCacheService::forgetCategories();

        return redirect()->back()->with('success', 'Category created successfully!');
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'icon' => 'nullable|string|max:191',
            'icon_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'description' => 'nullable|string',
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('icon_file')) {
            SiteCacheService::deletePublicStorageFile($category->icon);
            $file = $request->file('icon_file');
            $filename = 'cat_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('categories', $filename, 'public');
            $validated['icon'] = 'storage/' . $path;
        }

        unset($validated['icon_file']);
        $validated['slug'] = SiteCacheService::uniqueSlug(Category::class, $validated['name'], $category->id);
        $validated['is_active'] = $request->boolean('is_active');

        $category->update($validated);
        SiteCacheService::forgetCategories();

        return redirect()->back()->with('success', 'Category updated successfully!');
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        SiteCacheService::deletePublicStorageFile($category->icon);
        $category->delete();
        SiteCacheService::forgetCategories();

        return redirect()->back()->with('success', 'Category deleted successfully!');
    }
}
