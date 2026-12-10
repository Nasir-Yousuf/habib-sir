<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Services\SiteCacheService;
use Illuminate\Http\Request;

class DivisionController extends Controller
{
    public function index()
    {
        $divisions = Division::orderBy('sort_order')->get();
        return view('pages.admin.divisions.index', compact('divisions'));
    }

    public function update(Request $request, $id)
    {
        $division = Division::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'tagline' => 'nullable|string|max:255',
            'icon' => 'nullable|string|max:100',
            'image' => ['nullable', 'string', 'max:255', SiteCacheService::safeAssetPathRule()],
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'description' => 'nullable|string',
            'districts_text' => 'nullable|string',
            'highlights_text' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('image_file')) {
            SiteCacheService::deletePublicStorageFile($division->image);
            $validated['image'] = SiteCacheService::storeMediaFile($request->file('image_file'), 'divisions', 'div');
        } elseif (empty($validated['image'])) {
            $validated['image'] = $division->image;
        }
        unset($validated['image_file']);

        $validated['districts'] = array_values(array_filter(array_map('trim', explode(',', (string) $request->input('districts_text')))));
        $validated['highlights'] = $this->parseHighlights($request->input('highlights_text'));
        $validated['sort_order'] = $validated['sort_order'] ?? $division->sort_order;
        unset($validated['districts_text'], $validated['highlights_text']);

        $division->update($validated);
        SiteCacheService::forgetDivisions();

        return redirect()->back()->with('success', $division->name . ' Division updated successfully!');
    }

    private function parseHighlights(?string $raw): array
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
            $parts = explode('|', $line, 3);
            $items[] = [
                'title' => trim($parts[0]),
                'place' => trim($parts[1] ?? ''),
                'desc' => trim($parts[2] ?? ''),
            ];
        }

        return $items;
    }
}
