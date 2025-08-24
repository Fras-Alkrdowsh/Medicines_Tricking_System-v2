<?php

namespace App\Http\Requests\Pharmacist;

use App\Models\Pharmacist;
use Illuminate\Foundation\Http\FormRequest;

class PharmacyRequest extends FormRequest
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
            'email' => 'required|email|max:255|unique:pharmacists,email', 
            'Phone' => 'required|string|max:20|unique:pharmacists,Phone',
            'address' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'certificateId' => 'required|string|min:10|max:255', 
        ];
    }

    public function messages()
    {
        return [
            'name.required' => trans('validation.custom.pharmacy.name.required'),
            'email.required' => trans('validation.custom.pharmacy.email.required'),
            'Phone.required' => trans('validation.custom.pharmacy.Phone.required'),
            'Phone.unique' => trans('validation.custom.pharmacy.Phone.unique'),
            'certificateId.unique' => trans('validation.custom.pharmacy.certificateId.unique'),
            'email.unique' => trans('validation.custom.pharmacy.email.unique'),
            'address.required' => trans('validation.custom.pharmacy.address.required'),
            'latitude.required' => trans('validation.custom.pharmacy.latitude.required'),
            'longitude.required' => trans('validation.custom.pharmacy.longitude.required'),
            'certificateId.required' => trans('validation.custom.pharmacy.certificateId.required'),
        ];
    }
}
