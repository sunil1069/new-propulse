<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDeveloperRequest extends FormRequest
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
			'company_name' => 'required|string',
			'registration_number' => 'required|string',
			'national_id' => 'nullable|string',
			'contact_person' => 'required|string',
			'phone_number' => ['required', 'string', 'regex:/^\d{10,12}$/'],
			'email' => 'required|email|max:255|unique:users,email',
			'office_location' => 'nullable|string',
			'website' => 'nullable|url',
			'properties_to_list' => 'nullable|integer',
			'ongoing_projects' => 'nullable|integer',
			'city' => 'required|string',
			'country' => 'required|string',
			'zip_code' => 'required|string',
        ];
        if ($this->hasFile('image')) {
            $rules['image'] = 'image|mimes:jpg,jpeg,png|max:2048';
        }
        return $rules;
    }
}
