<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Archive;
use App\Services\SiteCacheService;
use Illuminate\Http\Request;

class ArchiveController extends Controller
{
    public function index()
    {
        $archives = Archive::orderBy('sort_order')->latest()->paginate(15);
        return view('pages.admin.archives.index', compact('archives'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateRequest($request);

        if ($request->hasFile('image_file')) {
            $validated['image'] = SiteCacheService::storeMediaFile($request->file('image_file'), 'archives', 'arch');
        }
        unset($validated['image_file']);

        $gallery = array_values(array_filter([$validated['image'] ?? null]));
        foreach ($request->file('gallery_files', []) as $file) {
            if ($file && $file->isValid()) {
                $gallery[] = SiteCacheService::storeMediaFile($file, 'archives/gallery', 'arch_gal');
            }
        }
        unset($validated['gallery_files']);

        $validated['slug'] = SiteCacheService::uniqueSlug(Archive::class, $validated['title']);
        $validated['highlights'] = $this->parseLines($request->input('highlights_text'));
        $validated['details'] = $this->parseDetails($request->input('details_text'));
        $validated['gallery'] = array_values(array_unique($gallery));
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active');
        unset($validated['highlights_text'], $validated['details_text']);

        Archive::create($validated);
        SiteCacheService::forgetArchives();

        return redirect()->back()->with('success', 'Archive campaign created successfully!');
    }

    public function update(Request $request, $id)
    {
        $archive = Archive::findOrFail($id);
        $oldImage = $archive->image;
        $validated = $this->validateRequest($request);

        if ($request->hasFile('image_file')) {
            SiteCacheService::deletePublicStorageFile($oldImage);
            $validated['image'] = SiteCacheService::storeMediaFile($request->file('image_file'), 'archives', 'arch');
        } elseif (empty($validated['image'])) {
            $validated['image'] = $oldImage;
        }
        unset($validated['image_file']);

        $newImage = $validated['image'] ?? null;
        $existingGallery = is_array($archive->gallery) ? $archive->gallery : [];
        if ($oldImage && $newImage && $oldImage !== $newImage) {
            // Replace the old cover path in gallery so no deleted file path lingers
            $existingGallery = array_map(
                fn ($path) => $path === $oldImage ? $newImage : $path,
                $existingGallery
            );
            if (!in_array($newImage, $existingGallery, true)) {
                array_unshift($existingGallery, $newImage);
            }
        } elseif (empty($existingGallery) && $newImage) {
            $existingGallery = [$newImage];
        }

        foreach ($request->file('gallery_files', []) as $file) {
            if ($file && $file->isValid()) {
                $existingGallery[] = SiteCacheService::storeMediaFile($file, 'archives/gallery', 'arch_gal');
            }
        }
        unset($validated['gallery_files']);

        $validated['slug'] = SiteCacheService::uniqueSlug(Archive::class, $validated['title'], $archive->id);
        $validated['highlights'] = $this->parseLines($request->input('highlights_text'));
        $validated['details'] = $this->parseDetails($request->input('details_text'));
        $validated['gallery'] = array_values(array_unique(array_filter($existingGallery)));
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active');
        unset($validated['highlights_text'], $validated['details_text']);

        $archive->update($validated);
        SiteCacheService::forgetArchives();

        return redirect()->back()->with('success', 'Archive campaign updated successfully!');
    }

    public function destroy($id)
    {
        $archive = Archive::findOrFail($id);
        SiteCacheService::deletePublicStorageFile($archive->image);
        foreach (($archive->gallery ?? []) as $galPath) {
            if ($galPath !== $archive->image) {
                SiteCacheService::deletePublicStorageFile($galPath);
            }
        }
        $archive->delete();
        SiteCacheService::forgetArchives();

        return redirect()->back()->with('success', 'Archive campaign deleted.');
    }

    private function validateRequest(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:200',
            'subtitle' => 'nullable|string|max:255',
            'badge' => 'nullable|string|max:80',
            'dates' => 'nullable|string|max:120',
            'duration' => 'nullable|string|max:100',
            'highlight' => 'nullable|string|max:200',
            'image' => ['nullable', 'string', 'max:255', SiteCacheService::safeAssetPathRule()],
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'gallery_files' => 'nullable|array',
            'gallery_files.*' => 'image|mimes:jpeg,png,jpg,webp|max:4096',
            'excerpt' => 'nullable|string|max:500',
            'overview' => 'nullable|string',
            'highlights_text' => 'nullable|string',
            'details_text' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);
    }

    private function parseLines(?string $raw): array
    {
        if (!$raw) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode("\n", $raw)), fn ($l) => $l !== ''));
    }

    private function parseDetails(?string $raw): array
    {
        if (!$raw) {
            return [];
        }

        $items = [];
        foreach (explode("\n", $raw) as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $parts = explode(':', $line, 2);
            $items[] = [
                'label' => trim($parts[0]),
                'value' => trim($parts[1] ?? ''),
            ];
        }

        return $items;
    }
}
