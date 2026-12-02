<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Page extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'type', 'short_description', 'content', 'image',
        'banner_image', 'sort_order', 'is_active', 'meta', 'meta_ne', 'content_ne'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'meta' => 'array',
        'meta_ne' => 'array',
        'content_ne' => 'array',
    ];
}