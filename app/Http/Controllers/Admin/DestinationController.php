<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Services\SiteCacheService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DestinationController extends Controller
{
    public function index()
    {
        $destinations = Destination::withCount('tours')->latest()->paginate(15);
        return view('pages.admin.destinations.index', compact('destinations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'country' => 'required|string|max:100',
            'tagline' => 'nullable|string|max:191',
            'description' => 'nullable|string',
            'banner_image' => 'nullable|string|max:191',
            'banner_image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'is_featured' => 'boolean',
        ]);

        if ($request->hasFile('banner_image_file')) {
            $file = $request->file('banner_image_file');
            $filename = 'dest_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('destinations', $filename, 'public');
            $validated['banner_image'] = 'storage/' . $path;
        }

        unset($validated['banner_image_file']);
        $validated['slug'] = SiteCacheService::uniqueSlug(Destination::class, $validated['name']);
        $validated['is_featured'] = $request->boolean('is_featured');

        $dest = Destination::create($validated);
        SiteCacheService::forgetDestination($dest->slug);

        return redirect()->back()->with('success', 'Destination created successfully!');
    }

    public function update(Request $request, $id)
    {
        $destination = Destination::findOrFail($id);
        $oldSlug = $destination->slug;

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'country' => 'required|string|max:100',
            'tagline' => 'nullable|string|max:191',
            'description' => 'nullable|string',
            'banner_image' => 'nullable|string|max:191',
            'banner_image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'is_featured' => 'boolean',
        ]);

        if ($request->hasFile('banner_image_file')) {
            SiteCacheService::deletePublicStorageFile($destination->banner_image);
            $file = $request->file('banner_image_file');
            $filename = 'dest_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('destinations', $filename, 'public');
            $validated['banner_image'] = 'storage/' . $path;
        }

        unset($validated['banner_image_file']);
        $validated['slug'] = SiteCacheService::uniqueSlug(Destination::class, $validated['name'], $destination->id);
        $validated['is_featured'] = $request->boolean('is_featured');

        $destination->update($validated);
        SiteCacheService::forgetDestination($destination->slug, $oldSlug);

        return redirect()->back()->with('success', 'Destination updated successfully!');
    }

    public function destroy($id)
    {
        $destination = Destination::findOrFail($id);
        $slug = $destination->slug;
        SiteCacheService::deletePublicStorageFile($destination->banner_image);
        $destination->delete();
        SiteCacheService::forgetDestination($slug);

        return redirect()->back()->with('success', 'Destination removed successfully!');
    }
}
