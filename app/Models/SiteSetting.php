<?php

namespace App\Models;

use App\Services\SiteCacheService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * Return all settings as a cached key => value map.
     */
    public static function allCached(): array
    {
        return Cache::rememberForever(SiteCacheService::SITE_SETTINGS_MAP, function () {
            return static::pluck('value', 'key')->toArray();
        });
    }

    public static function get($key, $default = null)
    {
        $all = static::allCached();
        return array_key_exists($key, $all) && $all[$key] !== null && $all[$key] !== ''
            ? $all[$key]
            : $default;
    }

    public static function set($key, $value)
    {
        $record = static::updateOrCreate(['key' => $key], ['value' => $value]);
        SiteCacheService::forgetSettings();

        return $record;
    }

    public static function setMany(array $pairs): void
    {
        foreach ($pairs as $key => $value) {
            static::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        SiteCacheService::forgetSettings();
    }
}
