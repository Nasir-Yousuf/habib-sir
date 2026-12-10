<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Gallery;
use App\Models\GalleryFolder;
use App\Services\SiteCacheService;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        $destinations = Cache::remember(SiteCacheService::PUBLIC_DESTINATIONS_ALL, 3600, function () {
            return Destination::orderByDesc('is_featured')->orderBy('sort_order')->orderBy('name')->get();
        });

        $galleries = Cache::remember(SiteCacheService::PUBLIC_GALLERIES, 3600, function () {
            return Gallery::with(['destination', 'folder'])->orderBy('sort_order')->latest()->get();
        });

        $folders = Cache::remember(SiteCacheService::PUBLIC_GALLERY_FOLDERS, 3600, function () {
            return GalleryFolder::where('is_active', true)->orderBy('sort_order')->get();
        })->keyBy('id')->map(fn (GalleryFolder $f) => [
            'id' => $f->id,
            'title' => $f->title,
            'subtitle' => $f->subtitle,
            'banner' => $f->banner_image ?? 'assets/images/gov-bg.webp',
        ])->all();

        $tags = $galleries->pluck('tag')->filter()->unique()->values();

        return view('pages.public.gallery', compact('destinations', 'galleries', 'tags', 'folders'));
    }

    public function folder(string $id): View
    {
        $folderModels = Cache::remember(SiteCacheService::PUBLIC_GALLERY_FOLDERS, 3600, function () {
            return GalleryFolder::where('is_active', true)->orderBy('sort_order')->get();
        });

        $currentFolder = $folderModels->first(fn (GalleryFolder $f) => (string) $f->id === $id || $f->slug === $id);
        abort_unless($currentFolder !== null, 404);

        $photos = Gallery::with('destination')
            ->where(function ($q) use ($currentFolder) {
                $q->where('folder_id', $currentFolder->id)
                  ->orWhere(function ($sub) use ($currentFolder) {
                      $sub->whereNull('folder_id')
                          ->where('tag', $currentFolder->title);
                  });
            })
            ->orderBy('sort_order')
            ->latest()
            ->get()
            ->map(fn (Gallery $item) => [
                'title' => $item->title,
                'image' => $item->image_path,
                'caption' => $item->destination ? $item->destination->name : ($item->tag ?? $currentFolder->title),
            ])
            ->all();

        $folder = [
            'title' => $currentFolder->title,
            'subtitle' => $currentFolder->subtitle,
            'banner' => $currentFolder->banner_image ?? 'assets/images/gov-bg.webp',
            'photos' => $photos,
        ];

        $allFolders = $folderModels->keyBy('id')->map(fn (GalleryFolder $f) => [
            'title' => $f->title,
            'subtitle' => $f->subtitle,
            'banner' => $f->banner_image ?? 'assets/images/gov-bg.webp',
        ])->all();

        $id = (string) $currentFolder->id;

        return view('pages.public.gallery-folder', compact('folder', 'id', 'allFolders'));
    }
}
