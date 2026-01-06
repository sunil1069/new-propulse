<?php

namespace App\Http\Controllers;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\ChangePasswordRequest;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    
	public function changePasswordForm()
    {
        return view('users.change-password');
    }
    public function changePassword(ChangePasswordRequest $request)
    {
        $validatedData = $request->validated();
        $user = User::findOrFail($request->user_id);
        $user->password = Hash::make($validatedData['new_password']);
        $user->save();
		return redirect('change-password')->with('success', 'Password changed successfully!');
    }

    public function assignHostRole($userId)
{
    
    $user = User::findOrFail($userId);
    $user->assignRole('Hosts');
    
    return response()->json([
        'message' => 'Host role assigned successfully',
        'user' => $user->name
    ]);
}
}
