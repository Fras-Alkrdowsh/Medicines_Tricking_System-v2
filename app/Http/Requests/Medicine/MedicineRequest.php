<?php

namespace App\Http\Requests\Medicine;

use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Http\FormRequest;

class MedicineRequest extends FormRequest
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
            'name' => 'required|string|max:255|unique:medicines,name,NULL,id,pharmacist_id,' . Auth::user()->id,
            'description' => 'required|string|max:255',
            'expirationDate' => 'required|string|max:255',
            'quantity' => 'required|numeric|max:255',
            'medicine_image'=>'file|mimes:jpg,jpeg,png,jfif|max:2048',


           
        ];
    }

    public function messages()
    {
        return [
            'name.unique' => trans('validation.custom.medicine.name.unique'),
            'name.required' => trans('validation.custom.medicine.name.required'),
            'expirationDate.required' => trans('validation.custom.medicine.expirationDate.required'),
            'description.required' => trans('validation.custom.medicine.description.required'),
            'quantity.required' => trans('validation.custom.medicine.quantity.required'),
            'medicine_image.file' => trans('validation.custom.medicine.medicine_image.file'),
            'medicine_image.mimes' => trans('validation.custom.medicine.medicine_image.mimes'),
            'medicine_image.max' => trans('validation.custom.medicine.medicine_image.max'),
        ];
    }
}
