<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GenerateItineraryRequest extends FormRequest
{
    /**
     * Anyone may call the generate endpoint — guests and authenticated users.
     * Fine-grained route auth is handled by the route middleware, not here.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules for the itinerary generation request.
     */
    public function rules(): array
    {
        return [
            'place_ids'   => ['required', 'array', 'min:1'],
            'place_ids.*' => ['integer', 'exists:places,id'],
            'start_time'  => ['nullable', 'string', 'regex:/^\d{2}:\d{2}$/'],
            'preferences' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * Human-readable attribute labels for error messages.
     */
    public function attributes(): array
    {
        return [
            'place_ids'   => 'selected places',
            'place_ids.*' => 'place',
            'start_time'  => 'start time',
            'preferences' => 'preferences',
        ];
    }

    /**
     * Custom error messages.
     */
    public function messages(): array
    {
        return [
            'place_ids.required' => 'Please select at least one attraction.',
            'place_ids.min'      => 'Please select at least one attraction.',
            'place_ids.*.exists' => 'One or more selected places do not exist.',
            'start_time.regex'   => 'Start time must be in HH:MM format (e.g. 08:00).',
            'preferences.max'    => 'Preferences must not exceed 500 characters.',
        ];
    }
}
