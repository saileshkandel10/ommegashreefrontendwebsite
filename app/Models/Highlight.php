<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Highlight extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'category', 'short_description', 'content', 'icon', 'image',
        'sort_order', 'is_active', 'meta'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'meta' => 'array',
    ];
}