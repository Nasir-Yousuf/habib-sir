<?php

namespace App\Http\Requests;

use App\Models\Tour;
use App\Services\SiteCacheService;
use Illuminate\Foundation\Http\FormRequest;

class TourStoreRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $embed = trim((string) $this->input('map_embed_url', ''));
        if ($embed !== '' && preg_match('/src=["\']([^"\']+)["\']/i', $embed, $matches)) {
            $this->merge(['map_embed_url' => trim($matches[1])]);
        }
    }

    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'admin';
    }

    public function rules(): array
    {
        $tourId = $this->route('tour');
        if (is_object($tourId) && method_exists($tourId, 'getKey')) {
            $tourId = $tourId->getKey();
        }

        return [
            'category_id' => 'nullable|exists:categories,id',
            'destination_id' => 'nullable|exists:destinations,id',
            'map_location' => 'nullable|string|max:255',
            'map_embed_url' => [
                'nullable',
                'string',
                'max:1500',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $url = trim((string) $value);
                    if ($url !== '' && ! Tour::isSafeMapUrl($url)) {
                        $fail('The map embed URL must be an https:// Google Maps or OpenStreetMap URL.');
                    }
                },
            ],
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:tours,slug,' . $tourId,
            'duration_days' => 'required|integer|min:1',
            'duration_nights' => 'nullable|integer|min:0',
            'places_count' => 'required|integer|min:1',
            'starting_price' => 'nullable|numeric|min:0',
            'currency' => 'nullable|string|max:10',
            'badge_text' => 'nullable|string|max:100',
            'overview' => 'nullable|string',
            'difficulty' => 'required|in:Easy,Moderate,Challenging',
            'featured_image' => ['nullable', 'string', 'max:255', SiteCacheService::safeAssetPathRule()],
            'featured_image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'gallery_files' => 'nullable|array',
            'gallery_files.*' => 'image|mimes:jpeg,png,jpg,webp|max:10240',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'inclusions_text' => 'nullable|string',
            'exclusions_text' => 'nullable|string',
            'itineraries' => 'nullable|array',
            'itineraries.*.title' => 'nullable|string|max:255',
            'itineraries.*.description' => 'nullable|string',
            'itineraries.*.accommodation' => 'nullable|string|max:191',
            'itineraries.*.meals' => 'nullable|string|max:100',
        ];
    }
}
