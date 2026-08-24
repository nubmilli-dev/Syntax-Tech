<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SoftwareConsultation extends Model
{
    use HasFactory;

    protected $fillable = [
        'lead_id',
        'organization_type',
        'problem_description',
        'current_process',
        'desired_outcome',
        'estimated_users',
        'timeline',
        'budget_range',
    ];

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }
}
