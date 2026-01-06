<?php

namespace App\Http\Controllers\CustomerPanel;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Customer;
use App\Models\Property;
use App\Services\ImageService;
use App\Http\Requests\ChangePasswordRequest;
use Hash;
use Illuminate\Support\Facades\Auth;
class CustomerProfileController extends Controller
{
    
    public function index()
    { 	
		$imageService = new ImageService;	
		$customer_id = auth('customer')->id();
		$customer = Customer::find($customer_id);
		$customer->image_url = @$customer->image ? $imageService->getImageUrl(@$customer->image) : asset('images/default.png');
        return view('customer-panel.profile.index',compact('customer'));
    }
	public function changePasswordForm()
    {
        return view('customer-panel.profile.change-password');
    }
    public function changePassword(ChangePasswordRequest $request)
    {
        // Retrieve the validated data
        $validatedData = $request->validated();

        // Update the user's password
        $user = Customer::findOrFail($request->user_id);
        $user->password = Hash::make($validatedData['new_password']);
        $user->save();

		return redirect('customer/change-password')->with('success', 'Password changed successfully!');
    }
	public function saveProfile(Request $request)
    {
    
        $customer = Customer::findOrFail($request->customer_id);
		$validated = $request->validate([
            'full_name' => 'required|string|max:255',
            //'role_id' => 'required|exists:roles,id',
            'national_id' => 'nullable|string|max:50',
            'phone_number' => 'required|string|max:20',
            'email_address' => 'required|email|max:255|unique:customers,email_address,' . $customer->id,
            'area_of_residency' => 'nullable|string|max:255',
            'preferred_contact' => 'required|in:Phone,Email,WhatsApp',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);
        
        if ($request->hasFile('image')) {
			$imageService = new ImageService;
            if ($customer->image) {
				$imageService->deleteImage($customer->image);
			}
			$imagePath = $imageService->uploadImage($request->file('image'), 'customers');
            $validated['image'] = $imagePath; 
        }
		$customer->update($validated);
		
		return redirect('customer/profile')->with('success', 'Customer updated successfully!');
    }

    public function profile(){     
	
		return view('landing-pages.profile');
	}

    public function saveGuestProfile(Request $request){

   // echo '<pre>';print_r($request->all());die; 
    $customer = Auth::guard('customer')->user();
   
    if (!$customer) {
        return response()->json(['status' => 'error', 'message' => 'Customer not found'], 404);
    }

    $customer->update([
        'about_me'       => $request->about_me,
        'profession'     => $request->profession,
        'destination'    => $request->destination,
        'uses_less_kill' => $request->uses_less_kill,
        'went_to_school' => $request->went_to_school,
        'spend_time'     => $request->spend_time,
        'languages'      => $request->languages,
        'live_place'     => $request->live_place ?: null,
        'pets'           => $request->pets,
        'born_decade'    => $request->born_decade,
        'interests'      => json_decode($request->interests, true),
    ]);

    return response()->json([
        'status' => 'success',
        'customer' => $customer,
    ]);

    }

    public function guestProfile(){
    
        $customer = Auth::guard('customer')->user();

    return view('landing-pages.profile', compact('customer'));
}


public function updateImage(Request $request){

   
$customer = Auth::guard('customer')->user();
 //echo '<pre>';print_r($customer);die;
    
    if ($request->hasFile('profile_image')) {

        $image = $request->file('profile_image');
        $name = time().'.'.$image->getClientOriginalExtension();
        $image->storeAs('customer', $name, 'public');
        $customer->profile_image = $name;
        $customer->save();
    }


    return redirect()->back()->with('success', 'Profile image updated.');

}



}
