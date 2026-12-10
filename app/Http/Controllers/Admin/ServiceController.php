<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Services\SiteCacheService;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Service::query();

        if ($request->filled('search')) {
            $s = trim((string) $request->search);
            $query->where(function ($q) use ($s) {
                $q->where('title', 'like', "%{$s}%")
                  ->orWhere('tagline', 'like', "%{$s}%");
            });
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $services = $query->orderBy('sort_order')->paginate(20)->withQueryString();
        return view('pages.admin.services.index', compact('services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'slug' => 'nullable|string|max:180',
            'icon' => 'nullable|string|max:100',
            'cover_image' => ['nullable', 'string', 'max:255', SiteCacheService::safeAssetPathRule()],
            'cover_image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'tagline' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'highlights_text' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('cover_image_file')) {
            $validated['cover_image'] = SiteCacheService::storeMediaFile($request->file('cover_image_file'), 'services', 'svc');
        }
        unset($validated['cover_image_file']);

        $validated['slug'] = !empty($validated['slug'])
            ? SiteCacheService::uniqueSlug(Service::class, $validated['slug'])
            : SiteCacheService::uniqueSlug(Service::class, $validated['title']);
        $validated['icon'] = $validated['icon'] ?: 'fas fa-concierge-bell';
        $validated['highlights'] = $this->parseLines($request->input('highlights_text'));
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active');
        unset($validated['highlights_text']);

        Service::create($validated);
        SiteCacheService::forgetServices();

        return redirect()->back()->with('success', 'Service created successfully!');
    }

    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'slug' => 'nullable|string|max:180',
            'icon' => 'nullable|string|max:100',
            'cover_image' => ['nullable', 'string', 'max:255', SiteCacheService::safeAssetPathRule()],
            'cover_image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'tagline' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'highlights_text' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('cover_image_file')) {
            $oldCover = $service->cover_image;
            $validated['cover_image'] = SiteCacheService::storeMediaFile($request->file('cover_image_file'), 'services', 'svc');
            if ($oldCover && $oldCover !== $validated['cover_image']) {
                SiteCacheService::deletePublicStorageFile($oldCover);
            }
        }
        unset($validated['cover_image_file']);

        $submittedSlug = trim((string) ($validated['slug'] ?? ''));
        $validated['slug'] = ($submittedSlug !== '' && $submittedSlug !== $service->slug)
            ? SiteCacheService::uniqueSlug(Service::class, $submittedSlug, $service->id)
            : $service->slug;
        $validated['icon'] = $validated['icon'] ?: 'fas fa-concierge-bell';
        $validated['highlights'] = $this->parseLines($request->input('highlights_text'));
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active');
        unset($validated['highlights_text']);

        $service->update($validated);
        SiteCacheService::forgetServices();

        return redirect()->back()->with('success', 'Service updated successfully!');
    }

    public function destroy($id)
    {
        $service = Service::findOrFail($id);
        $oldCover = $service->cover_image;
        $service->delete();
        SiteCacheService::deletePublicStorageFile($oldCover);
        SiteCacheService::forgetServices();

        return redirect()->back()->with('success', 'Service deleted successfully!');
    }

    private function parseLines(?string $raw): array
    {
        if (!$raw) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode("\n", $raw)), fn ($l) => $l !== ''));
    }
}
