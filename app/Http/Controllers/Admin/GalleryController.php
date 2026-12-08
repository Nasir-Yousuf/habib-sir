<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Gallery;
use App\Services\SiteCacheService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::with('destination')->orderBy('sort_order')->latest()->paginate(20);
        $destinations = Destination::orderBy('name')->get();

        return view('pages.admin.galleries.index', compact('galleries', 'destinations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:191',
            'destination_id' => 'nullable|exists:destinations,id',
            'tag' => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer|min:0',
            'image_path' => 'nullable|string|max:191',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = 'gal_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('galleries', $filename, 'public');
            $validated['image_path'] = 'storage/' . $path;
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
        $gallery = Gallery::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:191',
            'destination_id' => 'nullable|exists:destinations,id',
            'tag' => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer|min:0',
            'image_path' => 'nullable|string|max:191',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        if ($request->hasFile('image_file')) {
            SiteCacheService::deletePublicStorageFile($gallery->image_path);
            $file = $request->file('image_file');
            $filename = 'gal_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('galleries', $filename, 'public');
            $validated['image_path'] = 'storage/' . $path;
        } elseif (empty($validated['image_path'])) {
            $validated['image_path'] = $gallery->image_path;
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
