<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePrintingQuoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Open to public
    }

    public function rules(): array
    {
        return [
            // Contact Information
            'contact_name' => ['required', 'string', 'max:255'],
            'contact_email' => ['required', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:20'],
            
            // Printing Specific
            'product_type' => ['required', 'string', 'max:255'],
            'size' => ['nullable', 'string', 'max:255'],
            'quantity' => ['nullable', 'integer', 'min:1'],
            'deadline' => ['nullable', 'date', 'after_or_equal:today'],
            'description' => ['required', 'string', 'max:5000'],
            
            // File Upload
            'attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,ai,psd,zip', 'max:20480'], // 20MB Max
        ];
    }
    
    public function messages(): array
    {
        return [
            'attachment.max' => 'The file size must not exceed 20MB.',
            'attachment.mimes' => 'Accepted file types: PDF, JPG, PNG, AI, PSD, ZIP.',
        ];
    }
}
