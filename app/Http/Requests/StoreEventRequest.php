<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEventRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_type' => 'required|in:meeting,workshop,conference,celebration,sports,academic',
            'start_datetime' => 'required|date|after:now',
            'end_datetime' => 'required|date|after:start_datetime',
            'location' => 'nullable|string|max:255',
            'max_participants' => 'nullable|integer|min:1',
            'is_public' => 'boolean',
            'requires_registration' => 'boolean',
            'registration_fee' => 'nullable|numeric|min:0',
            'metadata' => 'nullable|array',
        ];
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Event title is required.',
            'event_type.required' => 'Event type is required.',
            'start_datetime.required' => 'Start date and time is required.',
            'start_datetime.after' => 'Event must be scheduled for a future date.',
            'end_datetime.required' => 'End date and time is required.',
            'end_datetime.after' => 'End time must be after start time.',
            'max_participants.min' => 'Maximum participants must be at least 1.',
            'registration_fee.min' => 'Registration fee cannot be negative.',
        ];
    }
}