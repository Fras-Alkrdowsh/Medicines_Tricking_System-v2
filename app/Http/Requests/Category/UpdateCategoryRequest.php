<?php

namespace App\Http\Requests\Category;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoryRequest extends FormRequest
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
            
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'category_image'=>'file|mimes:jpg,jpeg,png,jfif|max:2048',

           
        ];
    }

    public function messages()
    {
        return [
            'name.required' => trans('validation.custom.name.required'),
            'description.required' => trans('validation.custom.description.required'),
            'category_image.file' => trans('validation.custom.category_image.file'),
            'category_image.mimes' => trans('validation.custom.category_image.mimes'),
            'category_image.max' => trans('validation.custom.category_image.max'),
        ];
    }
}
