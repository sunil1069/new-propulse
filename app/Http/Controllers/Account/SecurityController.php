<?php

// app/Http/Controllers/Account/SecurityController.php
namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\UserSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SecurityController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();

        return view('apps.security', [
            'sessions' => $user->sessions()->latest('last_used_at')->limit(10)->get(),
            'socialAccounts' => $user->socialAccounts,
        ]);
    }

    public function updatePassword(Request $request)
    {
      
        $request->validate([
            'password' => 'required|min:8|confirmed',
        ]);

        $user = $request->user();
        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('status', 'Password updated.');
    }

    public function deactivate(Request $request)
    {
        
        $user = $request->user();

        $user->update([
            'is_active'     => false,
            'deactivated_at'=> now(),
        ]);

        auth()->logout();

        return redirect('/')->with('status', 'Account deactivated.');
    }
    
}

