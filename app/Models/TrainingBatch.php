<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrainingBatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'training_course_id',
        'name',
        'start_date',
        'schedule',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(TrainingCourse::class, 'training_course_id');
    }
}
