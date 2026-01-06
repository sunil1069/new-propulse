<?php

namespace App\Http\Controllers\CustomerPanel\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerResetPasswordController extends Controller
{
   	public function showForgotPasswordForm()
    {
		return view('customer-panel.auth.passwords.email');
        
    }
	public function sendResetLinkEmail(Request $request)
    {
		
        $request->validate([
            'email' => 'required|email|exists:customers,email_address',
        ]);

        $token = Str::random(60);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            [
                'email' => $request->email,
                'token' => Hash::make($token),
                'created_at' => now(),
            ]
        );

        // Send reset link via email
        Mail::send('customer-panel.auth.reset-email', ['token' => $token], function ($message) use ($request) {
            $message->to($request->email);
            $message->subject('Password Reset Link');
        });

        return back()->with('status', 'We have emailed your password reset link!');
    }

    public function showResetPasswordForm($token)
    {
        return view('customer-panel.auth.passwords.reset', ['token' => $token]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:customers,email_address',
            'password' => 'required|confirmed|min:8',
            'token' => 'required',
        ]);

        // Check if the token is valid
        $reset = DB::table('password_reset_tokens')->where('email', $request->email)->first();

        if (!$reset || !Hash::check($request->token, $reset->token)) {
            return back()->withErrors(['email' => 'Invalid token or email.']);
        }

        // Update the customer's password
        Customer::where('email_address', $request->email)->update([
            'password' => Hash::make($request->password),
        ]);

        // Delete the reset token
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect('/customer/login')->with('status', 'Your password has been reset!');
    }
}
