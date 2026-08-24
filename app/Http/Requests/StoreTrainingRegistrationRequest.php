<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTrainingRegistrationRequest extends FormRequest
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
            
            // Training Specific
            'training_course_id' => ['required', 'exists:training_courses,id'],
            'training_batch_id' => ['nullable', 'exists:training_batches,id'],
            'participant_type' => ['required', 'in:individual,organization'],
            'participant_count' => ['required', 'integer', 'min:1'],
            'additional_requirements' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
