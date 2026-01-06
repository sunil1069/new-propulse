<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Auth;
use App\Models\Customer;
use Session;
class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }
	public function showLoginForm()
    {
		return view('auth.login');
	}
public function login(Request $request)
{
   // echo '<pre>';print_r($request->all());die;
    $validated = $request->validate([
        'email'    => ['required', 'email'],
        'password' => ['required'],
    ]);


    $credentialsWeb = [
        'email' => $validated['email'],
        'password' => $validated['password'],
    ];

    if (Auth::guard('web')->attempt($credentialsWeb, false)) {
        return response()->json([
            'status'       => 'success',
            'message'      => 'Logged in successfully as Agent.',
            'redirect_url' => url('/home'),
        ]);
    }


    $credentialsCustomer = [
        'email' => $validated['email'],
        'password'      => $validated['password'],
    ];

    if (Auth::guard('customer')->attempt($credentialsCustomer, false)) {
        $user = Auth::guard('customer')->user();
        Session::put('customers', $user);

        return response()->json([
            'status'       => 'success',
            'message'      => 'Logged in successfully as Customer.',
            'redirect_url' => url('guest-profile'),
        ]);
    }


    return response()->json([
        'message' => 'The given data was invalid.',
        'errors'  => ['password' => ['Invalid email or password.']],
    ], 422);
}									
	
}
