<?php

namespace App\Models;

use App\Services\SiteCacheService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class CmsSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'title',
        'subtitle',
        'image_path',
        'content',
    ];

    protected $casts = [
        'content' => 'array',
    ];

    public static function allCached(): array
    {
        return Cache::remember(SiteCacheService::CMS_SECTIONS_MAP, 3600, function () {
            return static::all()->keyBy('key')->all();
        });
    }
}
