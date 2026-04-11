<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePlaceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->is_admin ?? false;
    }

    public function rules(): array
    {
        $placeId = $this->route('place')?->id;

        return [
            'category_id'       => ['required', 'integer', 'exists:categories,id'],
            'name'              => ['required', 'string', 'min:2', 'max:150', "unique:places,name,{$placeId}"],
            'description'       => ['required', 'string', 'min:10'],
            'distance_km'       => ['required', 'numeric', 'min:0', 'max:9999'],
            'latitude'          => ['required', 'numeric', 'between:-90,90'],
            'longitude'         => ['required', 'numeric', 'between:-180,180'],
            'opening_times'     => ['nullable', 'string', 'max:255'],
            'entry_fee'         => ['nullable', 'string', 'max:255'],
            'dress_code'        => ['nullable', 'string', 'max:255'],
            'trail_difficulty'  => ['nullable', 'string', 'in:Easy,Moderate,Hard,Expert'],
            'photography_rules' => ['nullable', 'string', 'max:255'],
            'travel_tips'       => ['nullable', 'string'],
            'thumbnail'         => ['nullable', 'image', 'max:4096'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique'        => 'A place with this name already exists.',
            'category_id.exists' => 'The selected category is invalid.',
            'thumbnail.image'    => 'The thumbnail must be an image (jpg, png, webp, gif, svg).',
            'thumbnail.max'      => 'The thumbnail may not be larger than 4 MB.',
        ];
    }
}
