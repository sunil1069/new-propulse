<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{

    public function showLoginForm()
    {
        return view('admin.login'); 

    }

public function login(Request $request)
{
    $request->validate([
        'email'    => 'required|email',
        'password' => 'required',
    ]);

    $credentials = $request->only('email', 'password');

    if (Auth::guard('admin')->attempt($credentials)) {

     
        Auth::guard('web')->logout();
        Auth::guard('customer')->logout();

        $request->session()->regenerate();

        return response()->json([
            'status' => 'success',
            'redirect_url' => route('admin.dashboard'),
        ]);
    }

    return response()->json([
        'errors' => ['email' => ['Invalid admin credentials']],
    ], 422);
}




    public function logout()
    {
        
        Auth::guard('admin')->logout();
        return redirect()->route('admin.login');
    }
}




?>