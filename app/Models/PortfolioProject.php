<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PortfolioProject extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'client_name',
        'service_category',
        'description',
        'image_path',
        'is_featured',
    ];
    
    protected $casts = [
        'is_featured' => 'boolean',
    ];
}
