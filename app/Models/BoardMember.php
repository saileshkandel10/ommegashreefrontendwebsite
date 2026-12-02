<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BoardMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'designation', 'bio', 'image', 'qualification',
        'experience_years', 'sort_order', 'is_active', 'meta'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'meta' => 'array',
    ];
}