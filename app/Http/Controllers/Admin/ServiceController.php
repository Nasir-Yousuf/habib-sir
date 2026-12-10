<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Services\SiteCacheService;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('sort_order')->paginate(20);
        return view('pages.admin.services.index', compact('services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'icon' => 'nullable|string|max:100',
            'tagline' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'highlights_text' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = SiteCacheService::uniqueSlug(Service::class, $validated['title']);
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
            'icon' => 'nullable|string|max:100',
            'tagline' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'highlights_text' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = SiteCacheService::uniqueSlug(Service::class, $validated['title'], $service->id);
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
        $service->delete();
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
