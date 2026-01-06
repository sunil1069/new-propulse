<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PasswordSetupController extends Controller
{
    public function showSetPasswordForm($token)
    {
        return view('auth.passwords.set-password', compact('token'));
    }

    public function setPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'password' => 'required|confirmed|min:8',
        ]);

        $user = User::where('password_setup_token', $request->token)
                    ->where('password_setup_expires_at', '>', now())
                    ->first();

        if (!$user) {
            return redirect()->route('login')->withErrors('The link is invalid or expired.');
        }

        $user->update([
            'password' => Hash::make($request->password),
            'password_setup_token' => null,
            'password_setup_expires_at' => null,
        ]);
		
        return redirect()->route('login')->with('success', 'Password set successfully. You can now log in.');
    }
}
