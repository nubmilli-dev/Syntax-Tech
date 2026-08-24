<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSoftwareConsultationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Contact Information
            'contact_name' => ['required', 'string', 'max:255'],
            'contact_email' => ['required', 'email', 'max:255'],
            'contact_phone' => ['required', 'string', 'max:20'],
            
            // Software Consultation Specifics
            'organization_type' => ['required', 'string', 'max:100'],
            'problem_description' => ['required', 'string', 'max:5000'],
            'current_process' => ['nullable', 'string', 'max:5000'],
            'desired_outcome' => ['required', 'string', 'max:5000'],
            'estimated_users' => ['nullable', 'string', 'max:100'],
            'timeline' => ['nullable', 'string', 'max:100'],
            'budget_range' => ['nullable', 'string', 'max:100'],
        ];
    }
}
