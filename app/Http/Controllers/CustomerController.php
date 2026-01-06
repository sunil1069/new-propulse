<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Role;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StoreCustomerRequest;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use DB;
use App\Services\ImageService;
use App\Exports\CustomersExport;
use Maatwebsite\Excel\Facades\Excel;
class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
		$search = request('search');
		$imageService = new ImageService;
		$customers = DB::table('customers')
		->when($search, function ($query, $search) {
			$query->where(function ($q) use ($search) {
				$q->where('full_name', 'like', "%{$search}%")
				  ->orWhere('email_address', 'like', "%{$search}%");
			});
		})
			->orderBy('id', 'desc')
			->paginate(5);

		foreach ($customers as $customer) {
			
			$customer->roles = DB::table('roles')->where('id', $customer->role_id)->first();
			$customer->image_url = @$customer->image ? $imageService->getImageUrl(@$customer->image) : asset('images/default.png');
		}

        $customerCount = Customer::count();
        return view('customers.list',compact('customers','customerCount'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
		
        $roles = Role::where('guard_name','customer')->get();
        return view('customers.add',compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCustomerRequest $request)
	{
		//echo '<pre>';print_r($request->all());die;
		$validated = $request->validated();
		if ($request->hasFile('image')) {
			$imageService = new ImageService;
			$imagePath = $imageService->uploadImage($request->file('image'), 'customers');
			$validated['image'] = $imagePath;
		}


    $customer = Customer::create($validated);

    $role = Role::find($validated['role_id']);
	 		
		if ($role) {
			   
			DB::table('model_has_roles')->insert([
				'role_id' => $role->id,  
				'model_type' => get_class($customer), 
				'model_id' => $customer->id,  
			]);
       
		}
   
		$name = $request->full_name;
		$email = $request->email_address;
		$replaceData = [
				'{customer_name}' => $name,
				'{link}' => "https://dev.proppulse.io/customer/set-password/$customer->id",
			];
		$email_slug = 'add_customer';
		$this->sendmail($email_slug, $replaceData, $email, $name);
	
    return redirect()->route('customers.index')->with('success', 'Customer created successfully!');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $customer = Customer::findOrFail($id);
        $roles = Role::where('guard_name','customer')->get();
		$imageService = new ImageService;
		$customer->image_url = $customer->image ? $imageService->getImageUrl($customer->image) : '';
       
	   return view('customers.details', compact('customer','roles'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $customer = Customer::findOrFail($id);
        $roles = Role::where('guard_name','customer')->get();
		$imageService = new ImageService;
		$customer->image_url = $customer->image ? $imageService->getImageUrl($customer->image) : '';
       //echo"<pre>";print_r($customer->image);die;
	   return view('customers.edit', compact('customer','roles'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
    
        $customer = Customer::findOrFail($id);
		$validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'role_id' => 'required|exists:roles,id',
            'national_id' => 'nullable|string|max:50',
            'phone_number' => 'required|string|max:20',
            'email_address' => 'required|email|max:255|unique:customers,email_address,' . $customer->id,
            'area_of_residency' => 'nullable|string|max:255',
            'preferred_contact' => 'required|in:Phone,Email,WhatsApp',
            //'role' => 'required|in:Buyer,Seller,Landlord,Tenant', 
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
		$role = Role::find($validated['role_id']);
		if ($role) {
			DB::table('model_has_roles')->where('model_id', $customer->id)->update(['role_id' => $role->id]);
		}
		return redirect()->route('customers.index')->with('success', 'Customer updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $customer = Customer::where('id',$id)->first();
		if ($customer->image) {
				$imageService = new ImageService;
				$imageService->deleteImage($customer->image);
			}
		$customer = Customer::where('id',$id)->delete();	
        return response()->json(['status' =>'success', 'message' =>'Customer deleted successfully!']);
    }
	public function deleteCustomerImage(Request $request)
	{
		$customer = Customer::where('id',$request->id)->first();
		
		if ($customer->image) {
				$imageService = new ImageService;
				$imageService->deleteImage($customer->image);
			}
		$customer->image = null;
		$customer->save();
		return response()->json(['status' =>'success','message' => 'Image deleted successfully']);
	}
	public function customerSetPassword(Request $request)
	{
		$validated = $request->validate([
			'password' => [
				'required',
				'string',
				'min:8',
				'confirmed', // this compares with 'password_confirmation'
				'regex:/[A-Z]/',       // at least one uppercase letter
				'regex:/[a-z]/',       // at least one lowercase letter
				'regex:/[0-9]/',       // at least one digit
				'regex:/[@$!%*?&]/',   // at least one special character
			],
			'password_confirmation'       => 'required|string|max:255',
		], [
			'password.required' => 'New password is required.',
			'password.confirmed' => 'New password and confirm password must match.',
			'password.min' => 'New password must be at least 8 characters long.',
			'password.regex' => 'New password must contain at least one uppercase letter, one lowercase letter, one number, and one special symbol.',
			'password_confirmation.required' => 'confirm password is required.',
			'password_confirmation.min' => 'Confirm password must be at least 8 characters long.',
		]);
		
        $customer = Customer::findOrFail($request->customer_id);
        $customer->password = Hash::make($validated['password']);
        $customer->save();
		return response()->json(['status' =>'success','message' => 'Password set successfully']);
	}
	public function exportCustomers(Request $request){
		
		return Excel::download(new CustomersExport, 'customers.xlsx');
	}
}
