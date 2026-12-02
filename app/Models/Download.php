<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Download extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'category', 'description', 'file_path', 'file_type',
        'file_size', 'published_date', 'download_count', 'sort_order', 'is_active', 'meta'
    ];

    protected $casts = [
        'published_date' => 'date',
        'file_size' => 'integer',
        'download_count' => 'integer',
        'is_active' => 'boolean',
        'meta' => 'array',
    ];
}