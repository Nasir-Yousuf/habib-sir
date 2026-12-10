<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'role',
        'experience',
        'photo',
        'tags',
        'bios',
        'roles',
        'edu_title',
        'edu_desc',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'tags' => 'array',
        'bios' => 'array',
        'roles' => 'array',
        'is_active' => 'boolean',
    ];
}
