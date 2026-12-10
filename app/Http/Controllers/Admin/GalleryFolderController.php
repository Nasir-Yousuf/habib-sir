<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryFolder;
use App\Services\SiteCacheService;
use Illuminate\Http\Request;

class GalleryFolderController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'subtitle' => 'nullable|string|max:255',
            'banner_image' => ['nullable', 'string', 'max:255', SiteCacheService::safeAssetPathRule()],
            'banner_image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('banner_image_file')) {
            $validated['banner_image'] = SiteCacheService::storeMediaFile($request->file('banner_image_file'), 'galleries/folders', 'folder');
        }
        unset($validated['banner_image_file']);

        $validated['slug'] = SiteCacheService::uniqueSlug(GalleryFolder::class, $validated['title']);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active', true);

        GalleryFolder::create($validated);
        SiteCacheService::forgetGalleries();

        return redirect()->back()->with('success', 'Gallery folder created successfully!');
    }

    public function update(Request $request, $id)
    {
        $folder = GalleryFolder::findOrFail($id);
        $oldBanner = $folder->banner_image;

        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'slug' => 'nullable|string|max:180',
            'subtitle' => 'nullable|string|max:255',
            'banner_image' => ['nullable', 'string', 'max:255', SiteCacheService::safeAssetPathRule()],
            'banner_image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('banner_image_file')) {
            SiteCacheService::deletePublicStorageFile($oldBanner);
            $validated['banner_image'] = SiteCacheService::storeMediaFile($request->file('banner_image_file'), 'galleries/folders', 'folder');
        } elseif ($request->has('banner_image')) {
            $submittedBanner = trim((string) ($validated['banner_image'] ?? ''));
            $validated['banner_image'] = $submittedBanner !== '' ? $submittedBanner : $oldBanner;
            if ($oldBanner && $oldBanner !== $validated['banner_image']) {
                SiteCacheService::deletePublicStorageFile($oldBanner);
            }
        }
        unset($validated['banner_image_file']);

        $submittedSlug = trim((string) ($validated['slug'] ?? ''));
        $validated['slug'] = ($submittedSlug !== '' && $submittedSlug !== $folder->slug)
            ? SiteCacheService::uniqueSlug(GalleryFolder::class, $submittedSlug, $folder->id)
            : $folder->slug;
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active');

        $folder->update($validated);
        SiteCacheService::forgetGalleries();

        return redirect()->back()->with('success', 'Gallery folder updated!');
    }

    public function destroy($id)
    {
        $folder = GalleryFolder::findOrFail($id);
        SiteCacheService::deletePublicStorageFile($folder->banner_image);
        $folder->delete();
        SiteCacheService::forgetGalleries();

        return redirect()->back()->with('success', 'Gallery folder deleted.');
    }
}
