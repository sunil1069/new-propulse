<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\Permission;
use DB;
use Spatie\Permission\PermissionRegistrar;
class RoleController extends Controller
{
    public function __construct()
    {
       
		// $this->middleware('mongo.permission:role.list')->only('index');
		// $this->middleware('mongo.permission:role.add')->only(['create', 'store']);
		// $this->middleware('mongo.permission:role.edit')->only(['edit', 'update']);
		// $this->middleware('mongo.permission:role.delete')->only('destroy');

    }
    public function index()
    {
       
        //$roles = Role::with('permissions')->latest()->paginate(5);
		// echo "<pre>"; print_r($roles); die;
		 $roles = Role::select('id','name','guard_name')
		// ->where('name','Admin')
		 ->latest()->paginate(10);

		foreach ($roles as $role) {
			$permission_ids = DB::table('role_has_permissions')
								->where('role_id', $role->id) 
								->pluck('permission_id');
			$permissions = DB::table('permissions')
							 ->whereIn('id', $permission_ids)->select('id','name','guard_name','group_name','label')
							 ->get()->toArray();
			$role->permissions = $permissions;
		}
		
		//
        
		
        return view('admin.roles.index',compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $permissions = Permission::get()->groupBy('group_name');
        return view('admin.roles.create', compact('permissions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       // echo "<pre>role";print_r($request->all());die;
        $request->validate([
            'name' => 'required|unique:roles,name',
            'guard_name' => 'required|in:web,agent,customer,admin,partner',
            'permissions' => 'array',
        ]);

        $role = Role::create([
            'name' => $request->name,
            'guard_name' => $request->guard_name,
        ]);
        //echo"<pre>role";print_r($request->all());
         // Sync permissions only if they belong to the same guard as the role
        if ($request->has('permissions')) {
            // Filter permissions based on the guard_name
            //$permissions = Permission::whereIn('id', $request->permissions)
             //                         ->where('guard_name', $role->guard_name)
             //                         ->get();
			$permissionIds = Permission::whereIn('name', $request->permissions)
                               //->where('guard_name', $role->guard_name)
                               ->pluck('id');
							   //echo"<pre>permissionIds";print_r($permissionIds->toarray());
			foreach ($permissionIds as $permissionId) {
			$role_has_permissions =	DB::table('role_has_permissions')->insert([
					'permission_id' => $permissionId,
					'role_id' => $role->id,
				]);
				//echo"<pre>role_has_permissions";print_r($role_has_permissions->toarray());
			}//die;
            //$role->syncPermissions($permissions);
        }
			

        return redirect()->route('admin.roles.index')->with('success', 'Role created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Role $role)
    {
        	//echo"<pre>";print_r($role);die;
		$permissions = Permission::get()->groupBy('group_name');
		
        //$permissions = Permission::where('guard_name', $role->guard_name)->get();
		$permissionIds = DB::table('role_has_permissions')
			->where('role_id', $role->id)
			->pluck('permission_id')
			->toArray();
	
		// Step 2: Get permission documents
		$rolePermissions = Permission::whereIn('id', $permissionIds)->pluck('id')->toArray();
		//echo"<pre>";print_r($rolePermissions);die;
				//$rolePermissions = $role->permissions()->pluck('id')->toArray();
				return view('admin.roles.edit', compact('role','permissions','rolePermissions'));
			}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Role $role)
    { 
       // echo"<pre>";print_r($request->all());die;
        $request->validate([
            'name' => 'required|unique:roles,name,' . $role->id,
            'permissions' => 'array',
        ]);

        $role->update(['name' => $request->name]);

        if ($request->has('permissions')) {
        $permissions = Permission::whereIn('name', $request->permissions)
         //                         ->where('guard_name', $role->guard_name)
                                 ->pluck('id');
		// First, delete existing permissions for this role (optional, if you're updating)
			DB::table('role_has_permissions')->where('role_id', $role->id)->delete();

			// Then, insert new permissions
			foreach ($permissions as $permissionId) {
				DB::table('role_has_permissions')->insert([
					'permission_id' => $permissionId,
					'role_id' => $role->id,
				]);
			}
        //$role->syncPermissions($permissions);
       }
		
        
        return redirect()->route('admin.roles.index')->with('success', 'Role updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
       
        Role::where('id',$id)->delete();
		return response()->json(['status' =>'success', 'message' =>'Role deleted successfully!']);
        
    }
}
