<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Gallery;
use App\Models\GalleryFolder;
use App\Services\SiteCacheService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $query = Gallery::with(['destination', 'folder']);

        if ($request->filled('search')) {
            $s = trim((string) $request->search);
            $query->where(function ($q) use ($s) {
                $q->where('title', 'like', "%{$s}%")
                  ->orWhere('tag', 'like', "%{$s}%");
            });
        }

        if ($request->filled('folder_id')) {
            $query->where('folder_id', $request->folder_id);
        }

        if ($request->filled('destination_id')) {
            $query->where('destination_id', $request->destination_id);
        }

        $galleries = $query->orderBy('sort_order')->latest()->paginate(20)->withQueryString();
        $destinations = Destination::orderBy('name')->get();
        $folders = GalleryFolder::orderBy('sort_order')->get();

        return view('pages.admin.galleries.index', compact('galleries', 'destinations', 'folders'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:191',
            'destination_id' => 'nullable|exists:destinations,id',
            'folder_id' => 'nullable|exists:gallery_folders,id',
            'tag' => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer|min:0',
            'image_path' => ['nullable', 'string', 'max:255', SiteCacheService::safeAssetPathRule()],
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        if ($request->hasFile('image_file')) {
            $validated['image_path'] = SiteCacheService::storeMediaFile($request->file('image_file'), 'galleries', 'gal');
        }

        if (empty($validated['image_path'])) {
            return redirect()->back()->withErrors(['image_file' => 'Please upload a photo or provide an asset path.'])->withInput();
        }

        unset($validated['image_file']);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        Gallery::create($validated);
        SiteCacheService::forgetGalleries();

        return redirect()->back()->with('success', 'Photo added to gallery!');
    }

    public function update(Request $request, $id)
    {
        $gallery = Gallery::with('folder')->findOrFail($id);
        $previousFolderTitle = $gallery->folder?->title;
        $hadFolder = $gallery->folder_id !== null;

        $validated = $request->validate([
            'title' => 'required|string|max:191',
            'destination_id' => 'nullable|exists:destinations,id',
            'folder_id' => 'nullable|exists:gallery_folders,id',
            'tag' => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer|min:0',
            'image_path' => ['nullable', 'string', 'max:255', SiteCacheService::safeAssetPathRule()],
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        if ($request->hasFile('image_file')) {
            SiteCacheService::deletePublicStorageFile($gallery->image_path);
            $validated['image_path'] = SiteCacheService::storeMediaFile($request->file('image_file'), 'galleries', 'gal');
        } elseif (empty($validated['image_path'])) {
            $validated['image_path'] = $gallery->image_path;
        }

        // When explicitly unassigning a photo from a folder, clear matching folder tag so it stays removed
        if ($hadFolder && empty($validated['folder_id']) && $previousFolderTitle && ($validated['tag'] ?? null) === $previousFolderTitle) {
            $validated['tag'] = null;
        }

        unset($validated['image_file']);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $gallery->update($validated);
        SiteCacheService::forgetGalleries();

        return redirect()->back()->with('success', 'Gallery photo updated!');
    }

    public function destroy($id)
    {
        $gallery = Gallery::findOrFail($id);
        SiteCacheService::deletePublicStorageFile($gallery->image_path);
        $gallery->delete();
        SiteCacheService::forgetGalleries();

        return redirect()->back()->with('success', 'Photo removed from gallery.');
    }
}
