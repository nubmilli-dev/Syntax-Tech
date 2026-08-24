<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lead extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_number',
        'type',
        'status',
        'contact_name',
        'contact_email',
        'contact_phone',
    ];

    public function printingRequest(): HasOne
    {
        return $this->hasOne(PrintingRequest::class);
    }

    public function trainingRegistration(): HasOne
    {
        return $this->hasOne(TrainingRegistration::class);
    }

    public function softwareConsultation(): HasOne
    {
        return $this->hasOne(SoftwareConsultation::class);
    }

    public function generalInquiry(): HasOne
    {
        return $this->hasOne(GeneralInquiry::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(LeadActivity::class);
    }
}
