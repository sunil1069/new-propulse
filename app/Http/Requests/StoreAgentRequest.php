<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAgentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => 'required|string|max:255',
            'agency_company' => 'required|string|max:255',
            'phone_number' => ['required', 'regex:/^\d{1,12}$/'],
            'email' => 'required|email|max:255|unique:users,email',
            'office_address' => 'nullable|string',
            'years_of_experience' => 'nullable|integer|min:0',
            'city' => 'required|string',
            'country' => 'required|integer',
            'zip_code' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'national_id'         => 'nullable|string|max:50',
            'company_reg_no'      => 'nullable|string|max:50',
        ];
    }

    public function messages()
    {
        return [
            'image.image' => 'The uploaded file must be an image.',
            'image.mimes' => 'Image must be jpg, jpeg, or png.',
        ];
    }
}
