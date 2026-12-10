<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Archive extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'subtitle',
        'badge',
        'dates',
        'duration',
        'highlight',
        'image',
        'excerpt',
        'overview',
        'details',
        'highlights',
        'gallery',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'details' => 'array',
        'highlights' => 'array',
        'gallery' => 'array',
        'is_active' => 'boolean',
    ];
}
