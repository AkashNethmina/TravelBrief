<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->is_admin ?? false;
    }

    public function rules(): array
    {
        $categoryId = $this->route('category')?->id;

        return [
            'category_name' => [
                'required',
                'string',
                'min:2',
                'max:100',
                "unique:categories,category_name,{$categoryId}",
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'category_name.unique' => 'A category with this name already exists.',
        ];
    }
}
