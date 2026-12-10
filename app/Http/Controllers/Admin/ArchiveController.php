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

        $validated['slug'] = SiteCacheService::uniqueSlug(Archive::class, $validated['title']);
        $validated['highlights'] = $this->parseLines($request->input('highlights_text'));
        $validated['details'] = $this->parseDetails($request->input('details_text'));
        $validated['gallery'] = array_values(array_filter([$validated['image'] ?? null]));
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
        $validated = $this->validateRequest($request);

        if ($request->hasFile('image_file')) {
            SiteCacheService::deletePublicStorageFile($archive->image);
            $validated['image'] = SiteCacheService::storeMediaFile($request->file('image_file'), 'archives', 'arch');
        } elseif (empty($validated['image'])) {
            $validated['image'] = $archive->image;
        }
        unset($validated['image_file']);

        $validated['slug'] = SiteCacheService::uniqueSlug(Archive::class, $validated['title'], $archive->id);
        $validated['highlights'] = $this->parseLines($request->input('highlights_text'));
        $validated['details'] = $this->parseDetails($request->input('details_text'));
        $validated['gallery'] = $archive->gallery ?: array_values(array_filter([$validated['image'] ?? null]));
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
