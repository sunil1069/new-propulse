<?php

namespace App\Http\Controllers\CustomerPanel\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Role;
use Auth;
use DB;
use Hash;
use \Cache;
use Session;
class CustomerRegisterController extends Controller
{
   
	
	public function register(Request $request)
    {
		
		//dd($request->all());
        $request->validate([
            'email' => 'required|email',
            'name' => 'required',
            'phone_number' => 'required',
            'password' => 'required',
        ]);
		$customer = Customer::create([
		'full_name'=>$request->name,
		'phone_number'=>$request->phone_number,
		'email_address'=>$request->email,
		'password'=> Hash::make($request->password),
		
		]);
		$role = Role::where('name','Buyer')->where('guard_name','customer')->first();
		if ($role) {
			DB::table('model_has_roles')->insert([
				'role_id' => $role->id,  
				'model_type' => get_class($customer), 
				'model_id' => $customer->id,  
			]);
        }
		if (Auth::guard('customer')->attempt(['email_address' => $request->email, 'password' => $request->password])) {
			// Retrieve the authenticated user's ID
			$user = Auth::guard('customer')->user();
			 Session::put('customers',$user);
			
			// Redirect to the customer dashboard
			return redirect('customer/dashboard');
		}

			
	}

    
}
