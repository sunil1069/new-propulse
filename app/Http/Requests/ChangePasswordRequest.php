<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class ChangePasswordRequest extends FormRequest
{
    public function authorize()
    {
        return true;  // Allow request authorization based on your needs
    }

    public function rules()
    {
        return [
            'current_password' => [
                'required', 
                'string', 
                'min:8',
                function ($attribute, $value, $fail) {
                    if (!Hash::check($value, Auth::user()->password)) {
                        $fail('The current password is incorrect.');
                    }
                },
            ],
			
            'new_password' => [
            'required',
            'string',
            'min:8', 
            'confirmed', 
            'different:current_password', 
            'regex:/[A-Z]/',
			'regex:/[a-z]/',
            'regex:/[0-9]/',
			'regex:/[@$!%*?&]/',
			],
            'new_password_confirmation' => 'required|string|min:8',
        ];
    }

    public function messages()
    {
        return [
         // Custom messages for current password
        'current_password.required' => 'Current password is required.',
        'current_password.min' => 'Current password must be at least 8 characters long.',
        
        // Custom messages for new password
        'new_password.required' => 'New password is required.',
        'new_password.confirmed' => 'New password and confirm password must match.',
        'new_password.different' => 'The new password must be different from the current password.',
        'new_password.min' => 'New password must be at least 8 characters long.',
        'new_password.regex' => 'New password must contain at least one uppercase letter, one lowercase letter, one number, and one special symbol.',
        
        // Custom message for new password confirmation
        'new_password_confirmation.required' => 'Please confirm your new password.',
        'new_password_confirmation.min' => 'Confirm password must be at least 8 characters long.',
        ];
    }
}

