<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TourStoreRequest;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\TourImage;
use App\Models\TourItinerary;
use App\Services\SiteCacheService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TourController extends Controller
{
    public function index(Request $request)
    {
        $query = Tour::with(['category', 'destination']);

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $tours = $query->latest()->paginate(15)->withQueryString();
        $categories = Category::orderBy('sort_order')->get();

        return view('pages.admin.tours.index', compact('tours', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('sort_order')->get();
        $destinations = Destination::orderBy('name')->get();

        return view('pages.admin.tours.create', compact('categories', 'destinations'));
    }

    public function store(TourStoreRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = !empty($data['slug'])
            ? SiteCacheService::uniqueSlug(Tour::class, $data['slug'])
            : SiteCacheService::uniqueSlug(Tour::class, $data['title']);

        if ($request->hasFile('featured_image_file')) {
            $file = $request->file('featured_image_file');
            $filename = 'tour_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('tours', $filename, 'public');
            $data['featured_image'] = 'storage/' . $path;
        }

        $data['inclusions'] = $this->parseLines($request->input('inclusions_text'));
        $data['exclusions'] = $this->parseLines($request->input('exclusions_text'));
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');

        $tour = Tour::create($data);

        $this->syncItineraries($tour, $request->input('itineraries', []));
        $this->storeGalleryFiles($tour, $request->file('gallery_files', []));

        SiteCacheService::forgetTour($tour->slug, $tour->id);

        return redirect()->route('admin.tours.index')->with('success', 'Tour package created successfully!');
    }

    public function edit($id)
    {
        $tour = Tour::with(['itineraries', 'images'])->findOrFail($id);
        $categories = Category::orderBy('sort_order')->get();
        $destinations = Destination::orderBy('name')->get();

        return view('pages.admin.tours.edit', compact('tour', 'categories', 'destinations'));
    }

    public function update(TourStoreRequest $request, $id)
    {
        $tour = Tour::findOrFail($id);
        $oldSlug = $tour->slug;
        $data = $request->validated();

        $data['slug'] = !empty($data['slug'])
            ? SiteCacheService::uniqueSlug(Tour::class, $data['slug'], $tour->id)
            : SiteCacheService::uniqueSlug(Tour::class, $data['title'], $tour->id);

        if ($request->hasFile('featured_image_file')) {
            SiteCacheService::deletePublicStorageFile($tour->featured_image);
            $file = $request->file('featured_image_file');
            $filename = 'tour_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('tours', $filename, 'public');
            $data['featured_image'] = 'storage/' . $path;
        }

        // Always update inclusions/exclusions so clearing lines persists cleanly
        $data['inclusions'] = $this->parseLines($request->input('inclusions_text'));
        $data['exclusions'] = $this->parseLines($request->input('exclusions_text'));
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');

        $tour->update($data);

        if ($request->has('itineraries') && is_array($request->itineraries)) {
            $this->syncItineraries($tour, $request->itineraries);
        }

        $this->storeGalleryFiles($tour, $request->file('gallery_files', []));

        SiteCacheService::forgetTour($tour->slug, $tour->id, $oldSlug);

        return redirect()->route('admin.tours.index')->with('success', 'Tour updated successfully!');
    }

    public function destroy($id)
    {
        $tour = Tour::with('images')->findOrFail($id);
        $slug = $tour->slug;
        $tourId = $tour->id;

        SiteCacheService::deletePublicStorageFile($tour->featured_image);
        foreach ($tour->images as $img) {
            SiteCacheService::deletePublicStorageFile($img->image_path);
        }

        $tour->delete();

        SiteCacheService::forgetTour($slug, $tourId);

        return redirect()->route('admin.tours.index')->with('success', 'Tour deleted successfully!');
    }

    public function destroyImage($imageId)
    {
        $image = TourImage::with('tour')->findOrFail($imageId);
        $tour = $image->tour;

        SiteCacheService::deletePublicStorageFile($image->image_path);
        $image->delete();

        if ($tour) {
            SiteCacheService::forgetTour($tour->slug, $tour->id);
        }

        return redirect()->back()->with('success', 'Gallery photo removed from tour.');
    }

    private function parseLines(?string $raw): array
    {
        if (!$raw) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode("\n", $raw)), fn ($line) => $line !== ''));
    }

    private function syncItineraries(Tour $tour, array $items): void
    {
        TourItinerary::where('tour_id', $tour->id)->delete();
        $dayNum = 1;
        foreach ($items as $item) {
            if (!empty($item['title'])) {
                TourItinerary::create([
                    'tour_id' => $tour->id,
                    'day_number' => $dayNum++,
                    'title' => $item['title'],
                    'description' => $item['description'] ?? '',
                    'accommodation' => $item['accommodation'] ?? null,
                    'meals' => $item['meals'] ?? null,
                ]);
            }
        }
    }

    private function storeGalleryFiles(Tour $tour, $files): void
    {
        if (!is_array($files)) {
            return;
        }

        $maxOrder = (int) $tour->images()->max('sort_order');
        foreach ($files as $file) {
            if (!$file || !$file->isValid()) {
                continue;
            }
            $filename = 'tour_gal_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('tours/gallery', $filename, 'public');
            TourImage::create([
                'tour_id' => $tour->id,
                'image_path' => 'storage/' . $path,
                'caption' => $tour->title,
                'sort_order' => ++$maxOrder,
            ]);
        }
    }
}
