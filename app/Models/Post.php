<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'type', 'title', 'slug', 'excerpt', 'content', 'image', 'author',
        'published_date', 'is_published', 'is_featured', 'view_count',
        'sort_order', 'meta', 'meta_ne', 'content_ne'
    ];

    protected $casts = [
        'published_date' => 'date',
        'is_published' => 'boolean',
        'is_featured' => 'boolean',
        'meta' => 'array',
        'meta_ne' => 'array',
        'content_ne' => 'array',
    ];
}