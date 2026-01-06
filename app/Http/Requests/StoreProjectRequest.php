<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProjectRequest extends FormRequest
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
    public function rules()
	{
		return [
			// Broucher PDF (validate only if exists)
			'broucher_pdf' => 'nullable|file|mimetypes:application/pdf|max:10240',

			// Project meta
			'price_range' => 'nullable|string',
			'project_size' => 'nullable|string',
			'launch_date' => 'nullable|date',
			'possession_status' => 'nullable|string',
			'configurations' => 'nullable|string',

			// Locations (array of sub-arrays)
			'location' => 'nullable|array',
			'location.*.name' => 'nullable|string',
			'location.*.type' => 'nullable|string',
			'location.*.distance' => 'nullable|string',

			// Floor plan (array of items with file/image check)
			'floor_plan' => 'nullable|array',
			'floor_plan.*.name' => 'nullable|string',
			'floor_plan.*.price' => 'nullable|string',
			'floor_plan.*.file' => 'nullable|file|mimes:jpg,jpeg,png|max:10240',

			// FAQ section
			'faq' => 'nullable|array',
			'faq.*.question' => 'nullable|string',
			'faq.*.answer' => 'nullable|string',
		];
	}

}
