<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TrainingCourse extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'syllabus',
        'duration',
        'is_active',
    ];

    public function batches(): HasMany
    {
        return $this->hasMany(TrainingBatch::class);
    }
}
