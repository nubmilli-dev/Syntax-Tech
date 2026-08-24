<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PrintingRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'lead_id',
        'product_type',
        'size',
        'quantity',
        'deadline',
        'description',
        'file_path',
    ];

    protected $casts = [
        'deadline' => 'date',
    ];

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }
}
