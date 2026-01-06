<?php

namespace App\Http\Controllers;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Country;
use App\Models\District;
use App\Models\Property;
use App\Http\Requests\ChangePasswordRequest;
use Illuminate\Support\Facades\Hash;
use App\Services\ImageService;

class ProfileController extends Controller
{
    
	public function index()
    {
		$user_id = auth()->user()->id;
		$user = User::where('id',$user_id)->first();
		$imageService = new ImageService;
		$user->image_url = $user->image ? $imageService->getImageUrl($user->image) : asset('images/default.png');
		$countries = Country::get();
		$districts = District::get();
		$countProperty = Property::where('user_id',$user_id)->count();
        return view('profile.index',compact('user','countries','districts','countProperty'));
    }
    public function saveProfile(Request $request)
    {
    
        $agent = User::findOrFail($request->user_id);
		$validated = $request->validate([
			'full_name'            => 'required|string|max:255',
			'agency_company'       => 'required|string|max:255',
			'national_id'          => 'required|string|max:50',
			'company_reg_no'       => 'required|string|max:50',
			'phone_number'         => 'required|string|max:20',
			'email'                 => 'required|email|max:255|unique:users,email,' . $agent->id,
			'zip_code'            => 'required|string|max:255',
			'office_address'       => 'nullable|string',
			'years_of_experience'  => 'nullable|integer|min:0',
			'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
		]);
		
        if ($request->hasFile('image')) {
			$imageService = new ImageService;
            if ($agent->image) {
				$imageService->deleteImage($agent->image);
			}
			
			$imagePath = $imageService->uploadImage($request->file('image'), 'agents');
            $validated['image'] = $imagePath; 
        }

		$validated['name'] = $request->full_name;
		$validated['country'] = $request->country;
		$validated['city'] = $request->city;
        $agent->update($validated);
		
		return redirect()->route('profile')->with('success', 'User profile updated successfully!');
    }
	public function uploadProfileImg(Request $request)
    {
    
        $user = User::findOrFail($request->user_id);
		$validated = $request->validate([
			'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
		]);
		
        if ($request->hasFile('image')) {
			$imageService = new ImageService;
            if ($user->image) {
				$imageService->deleteImage($user->image);
			}
			
			$imagePath = $imageService->uploadImage($request->file('image'), 'agents');
            $validated['image'] = $imagePath; 
			$user->update($validated);
			return redirect()->route('profile')->with('success', 'User profile image upload successfully!');
        }else{
			return redirect()->route('profile')->with('error', 'Image cannot successfully!');
		}
    }
	
}
