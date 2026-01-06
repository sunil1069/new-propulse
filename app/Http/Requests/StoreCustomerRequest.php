<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCustomerRequest extends FormRequest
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
		
        $rules = [
			'full_name' => 'required|string|max:255',
			'role_id' => 'required|exists:roles,id',
			'national_id' => 'required|string|max:50',
			'phone_number' => 'required|string|max:20',
			'email_address' => 'required|email|max:255|unique:customers,email_address',
			'area_of_residency' => 'nullable|string|max:255',
			'preferred_contact' => 'required|in:Phone,Email,SMS', 
        ];
        if ($this->hasFile('image')) {
            $rules['image'] = 'image|mimes:jpg,jpeg,png|max:2048';
        }
        return $rules;
    }
}
