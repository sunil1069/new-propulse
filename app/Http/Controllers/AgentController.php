<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use App\Models\Country;
use App\Models\District;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StoreAgentRequest;
use Carbon\Carbon;
use Illuminate\Support\Str;
use App\Services\ImageService;
use DB;
use Illuminate\Support\Facades\Hash;
use App\Exports\AgentsExport;
use Maatwebsite\Excel\Facades\Excel;
class AgentController extends Controller
{
    public function __construct()
    {
		$this->middleware('mongo.permission:agent.list')->only('index');
		$this->middleware('mongo.permission:agent.add')->only(['create', 'store']);
		$this->middleware('mongo.permission:agent.edit')->only(['edit', 'update']);
		$this->middleware('mongo.permission:agent.delete')->only('destroy');
    }
    public function index(Request $request)
    {	
		$user_id = auth()->user()->id;
		$type = auth()->user()->type;
		$sortBy = $request->get('sort_by', 'created_at'); // default sort field
		$sortOrder = $request->get('sort_order', 'desc'); // default sort order
		$search = request('search');
        $agentsQuery = User::where('type','agent')
		->when($search, function ($query, $search) {
			$query->where(function ($q) use ($search) {
				$q->where('name', 'like', "%{$search}%")
				  ->orWhere('full_name', 'like', "%{$search}%")
				  ->orWhere('email', 'like', "%{$search}%");
			});
		});
		// if ($type !== 'admin') {
		// 	$agentsQuery->where('user_id', $user_id);
		// }
		
		$agents = $agentsQuery->orderBy($sortBy, $sortOrder)->latest()->paginate(10);
        $usersQuery = User::where('type','agent');
		// if ($type !== 'admin') {
		// 	$usersQuery->where('user_id', $user_id);
		// }
		$agentCount = $usersQuery->count();
		$imageService = new ImageService;
		foreach($agents as $agent){
			$agent->image_url = $agent->image ? $imageService->getImageUrl($agent->image) : asset('images/default.png');
        }
		
		return view('agents.list',compact('agents','agentCount','sortBy','sortOrder'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
		$countries = Country::get();
		$districts = District::get();
        return view('agents.add',compact('countries','districts'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAgentRequest $request)
    {
		//echo '<pre>';print_r($request->all());die;
		$validated = $request->validated();
		
        if ($request->hasFile('image')) {
			$imageService = new ImageService;
			$imagePath = $imageService->uploadImage($request->file('image'), 'agents');
			$validated['image'] = $imagePath;
		}
		$token = Str::random(30);
		$validated['name'] = $request->full_name;
		$validated['type'] = 'agent';
		$validated['password_setup_expires_at'] = Carbon::now()->addHours(24);
		$validated['password_setup_token'] = $token;
		$validated['parent_id'] = auth()->user()->id;
		
		$agent = User::create($validated);
		$role = Role::where('name','Agent')->where('guard_name','agent')->first();
		if ($role) {
			DB::table('model_has_roles')->insert([
				'role_id' => $role->id,  
				'model_type' => get_class($agent), 
				'model_id' => $agent->id,  
			]);
        }
		$name = $request->full_name;
		$email = $request->email;
		$replaceData = [
				'{agent_name}' => $name,
				'{link}' => "https://dev.proppulse.io/set-password/$token",
			];
		$email_slug = 'add_agent';
		$this->sendmail($email_slug, $replaceData, $email, $name);
		return redirect()->route('agents.index')->with('success', 'Agent added successfully!');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $agent = User::findOrFail($id);
		$imageService = new ImageService;
		$agent->image_url = $agent->image ? $imageService->getImageUrl($agent->image) : asset('images/default.png');
		$countries = Country::get();
		$districts = District::get();
        return view('agents.details', compact('agent','countries','districts'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $agent = User::findOrFail($id);
		$imageService = new ImageService;
		$agent->image_url = $agent->image ? $imageService->getImageUrl($agent->image) : '';
		$countries = Country::get();
		$districts = District::get();
        return view('agents.edit', compact('agent','countries','districts'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    { 
        $agent = User::findOrFail($id);
		$validated = $request->validate([
			'full_name'            => 'required|string|max:255',
			'agency_company'       => 'required|string|max:255',
			'national_id'          => 'required|string|max:50',
			'company_reg_no'       => 'required|string|max:50',
			'phone_number'         => 'required|string|max:20',
			'email'                 => 'required|email|max:255|unique:users,email,' . $id,
			'office_address'       => 'nullable|string',
			'years_of_experience'  => 'nullable|integer|min:0',
			'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
			//'city'            => 'required|string|max:255',
			//'country'            => 'required|string|max:255',
			'zip_code'            => 'required|string|max:255',
			//'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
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
		$validated['city'] = $request->city;
		$validated['country'] = $request->country;
        $agent->update($validated);
		$role = Role::where('name','Agent')->where('guard_name','agent')->first();
		if ($role) {
			DB::table('model_has_roles')->where('model_id', $agent->id)->update(['role_id' => $role->id]);
		}
        return redirect()->route('agents.index')->with('success', 'Agent updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
		$agent = User::where('id',$id)->first();
		
		if ($agent->image) {
				$imageService = new ImageService;
				$imageService->deleteImage($agent->image);
			}
		$agent = User::where('id',$id)->delete();
		return response()->json(['status' =>'success', 'message' =>'Agent deleted successfully!']);
    }
	public function deleteAgentImage(Request $request)
	{
		$user = User::where('id',$request->id)->first();
		
		if ($user->image) {
				$imageService = new ImageService;
				$imageService->deleteImage($user->image);
			}
		$user->image = null;
		$user->save();
		return response()->json(['status' =>'success','message' => 'Image deleted successfully']);
	}
	public function agentSetPassword(Request $request)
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
		
        $user = User::findOrFail($request->agent_id);
        $user->password = Hash::make($validated['password']);
        $user->save();
		return response()->json(['status' =>'success','message' => 'Password set successfully']);
	}
	public function exportAgents(Request $request){
		
		return Excel::download(new AgentsExport, 'agents.xlsx');
	}
	
}
