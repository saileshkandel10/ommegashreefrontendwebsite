<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Job extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'department', 'location', 'employment_type',
        'experience_level', 'description', 'requirements', 'responsibilities',
        'benefits', 'salary_range', 'deadline', 'vacancies',
        'is_featured', 'is_active', 'meta'
    ];

    protected $casts = [
        'deadline' => 'date',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'meta' => 'array',
    ];

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class)->latest();
    }
}