<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_id', 'name', 'email', 'phone', 'address', 'cover_letter',
        'resume', 'linkedin', 'portfolio', 'status', 'notes'
    ];

    protected $casts = [
        'status' => 'string',
    ];

    public function job(): BelongsTo
    {
        return $this->belongsTo(Job::class);
    }
}