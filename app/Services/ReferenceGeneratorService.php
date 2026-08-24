<?php

namespace App\Services;

use App\Models\Lead;
use Illuminate\Support\Str;

class ReferenceGeneratorService
{
    public function generate(string $type): string
    {
        $prefix = match($type) {
            'printing' => 'PRT',
            'training' => 'TRN',
            'software' => 'SFT',
            default => 'GEN',
        };

        do {
            $code = strtoupper(Str::random(6));
            $referenceNumber = "SYN-{$prefix}-{$code}";
        } while (Lead::where('reference_number', $referenceNumber)->exists());

        return $referenceNumber;
    }
}
