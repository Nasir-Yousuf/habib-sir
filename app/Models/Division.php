<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Division extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'name',
        'tagline',
        'icon',
        'image',
        'description',
        'districts',
        'highlights',
        'destination_slugs',
        'tour_slugs',
        'sort_order',
    ];

    protected $casts = [
        'districts' => 'array',
        'highlights' => 'array',
        'destination_slugs' => 'array',
        'tour_slugs' => 'array',
    ];
}
