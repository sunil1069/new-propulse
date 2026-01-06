<?php

namespace App\Http\Controllers\CustomerPanel\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use App\Models\Customer;
use Auth;
use Hash;
use \Cache;
use Session;
class CustomerLoginController extends Controller
{
   
	public function showLoginForm()
    {
		return view('customer-panel.auth.login');
	}
	public function login(Request $request)
    {
		
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
		if (Auth::guard('customer')->attempt(['email_address' => $request->email, 'password' => $request->password])) {
			// Retrieve the authenticated user's ID
			$user = Auth::guard('customer')->user();
			 Session::put('customers',$user);
			
			// Redirect to the customer dashboard
			return redirect('customer/dashboard');
		}

			return back()->withErrors([
				'email' => 'Invalid credentials.',
			]);
		}

    public function logout()
    {
        Auth::guard('customer')->logout();
		Cache::flush();
        Session::forget('customers');
        return redirect('/');
    }
}
