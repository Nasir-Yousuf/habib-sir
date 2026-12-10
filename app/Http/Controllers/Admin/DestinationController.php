<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Division;
use App\Services\SiteCacheService;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    public function index(Request $request)
    {
        $query = Destination::withCount('tours');

        if ($request->filled('search')) {
            $s = trim((string) $request->search);
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('country', 'like', "%{$s}%")
                  ->orWhere('tagline', 'like', "%{$s}%");
            });
        }

        if ($request->filled('featured')) {
            $query->where('is_featured', $request->boolean('featured'));
        }

        $destinations = $query->orderBy('sort_order')->latest()->paginate(15)->withQueryString();
        return view('pages.admin.destinations.index', compact('destinations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'slug' => 'nullable|string|max:180',
            'country' => 'required|string|max:100',
            'tagline' => 'nullable|string|max:191',
            'description' => 'nullable|string',
            'banner_image' => ['nullable', 'string', 'max:255', SiteCacheService::safeAssetPathRule()],
            'banner_image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'sort_order' => 'nullable|integer|min:0',
            'is_featured' => 'boolean',
        ]);

        if ($request->hasFile('banner_image_file')) {
            $validated['banner_image'] = SiteCacheService::storeMediaFile($request->file('banner_image_file'), 'destinations', 'dest');
        }

        unset($validated['banner_image_file']);
        $validated['slug'] = !empty($validated['slug'])
            ? SiteCacheService::uniqueSlug(Destination::class, $validated['slug'])
            : SiteCacheService::uniqueSlug(Destination::class, $validated['name']);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_featured'] = $request->boolean('is_featured');

        $dest = Destination::create($validated);
        SiteCacheService::forgetDestination($dest->slug, null, $dest->id);

        return redirect()->back()->with('success', 'Destination created successfully!');
    }

    public function update(Request $request, $id)
    {
        $destination = Destination::findOrFail($id);
        $oldSlug = $destination->slug;
        $oldBanner = $destination->banner_image;

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'slug' => 'nullable|string|max:180',
            'country' => 'required|string|max:100',
            'tagline' => 'nullable|string|max:191',
            'description' => 'nullable|string',
            'banner_image' => ['nullable', 'string', 'max:255', SiteCacheService::safeAssetPathRule()],
            'banner_image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'sort_order' => 'nullable|integer|min:0',
            'is_featured' => 'boolean',
        ]);

        if ($request->hasFile('banner_image_file')) {
            SiteCacheService::deletePublicStorageFile($oldBanner);
            $validated['banner_image'] = SiteCacheService::storeMediaFile($request->file('banner_image_file'), 'destinations', 'dest');
        } elseif ($request->has('banner_image')) {
            $submittedBanner = trim((string) ($validated['banner_image'] ?? ''));
            $validated['banner_image'] = $submittedBanner !== '' ? $submittedBanner : null;
            if ($oldBanner && $oldBanner !== $validated['banner_image']) {
                SiteCacheService::deletePublicStorageFile($oldBanner);
            }
        }

        unset($validated['banner_image_file']);
        $submittedSlug = trim((string) ($validated['slug'] ?? ''));
        $validated['slug'] = ($submittedSlug !== '' && $submittedSlug !== $oldSlug)
            ? SiteCacheService::uniqueSlug(Destination::class, $submittedSlug, $destination->id)
            : $oldSlug;
        $validated['sort_order'] = $validated['sort_order'] ?? $destination->sort_order ?? 0;
        $validated['is_featured'] = $request->boolean('is_featured');

        $destination->update($validated);

        if ($oldSlug !== $destination->slug) {
            Division::all()->each(function (Division $division) use ($oldSlug, $destination): void {
                $slugs = is_array($division->destination_slugs) ? $division->destination_slugs : [];
                if (in_array($oldSlug, $slugs, true)) {
                    $updated = array_values(array_unique(array_map(
                        fn ($s) => $s === $oldSlug ? $destination->slug : $s,
                        $slugs
                    )));
                    $division->update(['destination_slugs' => $updated]);
                }
            });
        }

        SiteCacheService::forgetDestination($destination->slug, $oldSlug, $destination->id);

        return redirect()->back()->with('success', 'Destination updated successfully!');
    }

    public function destroy($id)
    {
        $destination = Destination::findOrFail($id);
        $slug = $destination->slug;
        $destId = $destination->id;
        SiteCacheService::deletePublicStorageFile($destination->banner_image);
        $destination->delete();
        SiteCacheService::forgetDestination($slug, null, $destId);

        return redirect()->back()->with('success', 'Destination removed successfully!');
    }
}
