<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use App\Services\SiteCacheService;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    public function index(Request $request)
    {
        $query = Partner::query();

        if ($request->filled('search')) {
            $s = trim((string) $request->search);
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('role', 'like', "%{$s}%");
            });
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $partners = $query->orderBy('sort_order')->latest()->paginate(20)->withQueryString();
        return view('pages.admin.partners.index', compact('partners'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateRequest($request);

        if ($request->hasFile('photo_file')) {
            $validated['photo'] = SiteCacheService::storeMediaFile($request->file('photo_file'), 'partners', 'partner');
        }
        unset($validated['photo_file']);

        $validated['bios'] = $this->parseLines($request->input('bios_text'));
        $validated['tags'] = $this->parseTags($request->input('tags_text'));
        $validated['roles'] = $this->parseRoles($request->input('roles_text'));
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active');
        unset($validated['bios_text'], $validated['tags_text'], $validated['roles_text']);

        Partner::create($validated);
        SiteCacheService::forgetPartners();

        return redirect()->back()->with('success', 'Partner profile created successfully!');
    }

    public function update(Request $request, $id)
    {
        $partner = Partner::findOrFail($id);
        $validated = $this->validateRequest($request);

        if ($request->hasFile('photo_file')) {
            SiteCacheService::deletePublicStorageFile($partner->photo);
            $validated['photo'] = SiteCacheService::storeMediaFile($request->file('photo_file'), 'partners', 'partner');
        } elseif (empty($validated['photo'])) {
            $validated['photo'] = $partner->photo;
        }
        unset($validated['photo_file']);

        $validated['bios'] = $this->parseLines($request->input('bios_text'));
        $validated['tags'] = $this->parseTags($request->input('tags_text'));
        $validated['roles'] = $this->parseRoles($request->input('roles_text'));
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active');
        unset($validated['bios_text'], $validated['tags_text'], $validated['roles_text']);

        $partner->update($validated);
        SiteCacheService::forgetPartners();

        return redirect()->back()->with('success', 'Partner profile updated successfully!');
    }

    public function destroy($id)
    {
        $partner = Partner::findOrFail($id);
        SiteCacheService::deletePublicStorageFile($partner->photo);
        $partner->delete();
        SiteCacheService::forgetPartners();

        return redirect()->back()->with('success', 'Partner profile deleted.');
    }

    private function validateRequest(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:150',
            'role' => 'required|string|max:191',
            'experience' => 'nullable|string|max:100',
            'photo' => ['nullable', 'string', 'max:255', SiteCacheService::safeAssetPathRule()],
            'photo_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'edu_title' => 'nullable|string|max:191',
            'edu_desc' => 'nullable|string|max:255',
            'bios_text' => 'nullable|string',
            'tags_text' => 'nullable|string',
            'roles_text' => 'nullable|string',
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

    private function parseTags(?string $raw): array
    {
        if (!$raw) {
            return [];
        }

        $tags = [];
        foreach (explode(',', $raw) as $idx => $part) {
            $label = trim($part);
            if ($label !== '') {
                $tags[] = ['label' => $label, 'hl' => $idx < 2];
            }
        }

        return $tags;
    }

    private function parseRoles(?string $raw): array
    {
        if (!$raw) {
            return [];
        }

        $roles = [];
        foreach (explode("\n", $raw) as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $parts = explode('|', $line, 3);
            $icon = trim($parts[2] ?? '');
            if (! preg_match('/^fa[srb]?\s+fa-[a-z0-9-]+$/i', $icon)) {
                $icon = 'fas fa-briefcase';
            }
            $roles[] = [
                'icon' => $icon,
                'title' => trim($parts[0]),
                'org' => trim($parts[1] ?? ''),
            ];
        }

        return $roles;
    }
}
