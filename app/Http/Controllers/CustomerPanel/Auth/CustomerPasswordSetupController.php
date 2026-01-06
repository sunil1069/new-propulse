<?php
namespace App\Http\Controllers\CustomerPanel\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;
use Illuminate\Support\Facades\Hash;

class CustomerPasswordSetupController extends Controller
{
    public function showSetPasswordForm($token)
    {
        return view('customer-panel.auth.passwords.set-password', compact('token'));
    }

    public function setPassword(Request $request)
    {
        
		$request->validate([
            'password' => 'required|min:8|confirmed',
            'token' => 'required'
        ]);

        $customer = Customer::where('id', $request->token)->first();

        if (!$customer) {
			return redirect()->back()->with('error', 'Invalid token. Customer not found.');
        }

        $customer->update([
            'password' => Hash::make($request->password),
            
        ]);

        return redirect('/customer/login')->with('success', 'Password set successfully. You can now log in.');
       
    }
}
