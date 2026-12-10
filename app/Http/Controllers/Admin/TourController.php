<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TourStoreRequest;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Division;
use App\Models\Tour;
use App\Models\TourImage;
use App\Models\TourItinerary;
use App\Services\SiteCacheService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TourController extends Controller
{
    public function index(Request $request)
    {
        $query = Tour::with(['category', 'destination']);

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . trim((string) $request->search) . '%');
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'draft') {
                $query->where('is_active', false);
            } elseif ($request->status === 'featured') {
                $query->where('is_featured', true);
            }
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
            $data['featured_image'] = SiteCacheService::storeMediaFile($request->file('featured_image_file'), 'tours', 'tour');
        }

        $data['currency'] = strtoupper($data['currency'] ?? 'BDT') ?: 'BDT';
        $data['inclusions'] = $this->parseLines($request->input('inclusions_text'));
        $data['exclusions'] = $this->parseLines($request->input('exclusions_text'));
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');

        $tour = DB::transaction(function () use ($data, $request): Tour {
            $tour = Tour::create($data);
            $this->syncItineraries($tour, $request->input('itineraries', []));
            $this->storeGalleryFiles($tour, $request->file('gallery_files', []));

            return $tour;
        });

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
        $oldImage = $tour->featured_image;
        $data = $request->validated();

        $submittedSlug = trim((string) ($data['slug'] ?? ''));
        if ($submittedSlug !== '' && $submittedSlug !== $oldSlug) {
            $data['slug'] = SiteCacheService::uniqueSlug(Tour::class, $submittedSlug, $tour->id);
        } else {
            $data['slug'] = $oldSlug;
        }

        if ($request->hasFile('featured_image_file')) {
            SiteCacheService::deletePublicStorageFile($oldImage);
            $data['featured_image'] = SiteCacheService::storeMediaFile($request->file('featured_image_file'), 'tours', 'tour');
        } elseif ($request->has('featured_image')) {
            $submittedImg = trim((string) ($data['featured_image'] ?? ''));
            $data['featured_image'] = $submittedImg !== '' ? $submittedImg : null;
            if ($oldImage && $oldImage !== $data['featured_image']) {
                SiteCacheService::deletePublicStorageFile($oldImage);
            }
        }

        // Always update inclusions/exclusions so clearing lines persists cleanly
        $data['currency'] = strtoupper($data['currency'] ?? ($tour->currency ?: 'BDT')) ?: 'BDT';
        $data['inclusions'] = $this->parseLines($request->input('inclusions_text'));
        $data['exclusions'] = $this->parseLines($request->input('exclusions_text'));
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');

        DB::transaction(function () use ($tour, $data, $request, $oldSlug): void {
            $tour->update($data);

            // Always synchronize itineraries so deleting all days clears stale records cleanly
            $this->syncItineraries($tour, $request->input('itineraries', []));
            $this->storeGalleryFiles($tour, $request->file('gallery_files', []));

            if ($oldSlug !== $tour->slug) {
                $this->syncDivisionTourSlug($oldSlug, $tour->slug);
            }
        });

        SiteCacheService::forgetTour($tour->slug, $tour->id, $oldSlug);

        return redirect()->route('admin.tours.index')->with('success', 'Tour updated successfully!');
    }

    private function syncDivisionTourSlug(string $oldSlug, string $newSlug): void
    {
        Division::all()->each(function (Division $division) use ($oldSlug, $newSlug): void {
            $slugs = is_array($division->tour_slugs) ? $division->tour_slugs : [];
            if (in_array($oldSlug, $slugs, true)) {
                $updated = array_values(array_unique(array_map(
                    fn ($s) => $s === $oldSlug ? $newSlug : $s,
                    $slugs
                )));
                $division->update(['tour_slugs' => $updated]);
            }
        });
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
            $storedPath = SiteCacheService::storeMediaFile($file, 'tours/gallery', 'tour_gal');
            TourImage::create([
                'tour_id' => $tour->id,
                'image_path' => $storedPath,
                'caption' => $tour->title,
                'sort_order' => ++$maxOrder,
            ]);
        }
    }
}
