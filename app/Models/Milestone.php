<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Milestone extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'year', 'date', 'description', 'icon', 'image',
        'sort_order', 'is_active', 'meta'
    ];

    protected $casts = [
        'date' => 'date',
        'is_active' => 'boolean',
        'meta' => 'array',
    ];
}