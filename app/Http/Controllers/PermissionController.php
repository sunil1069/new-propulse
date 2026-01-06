<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Permission;

class PermissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {	$search = request('search');
        $permissions = Permission::latest()
		->when($search, function ($query, $search) {
			$query->where(function ($q) use ($search) {
				$q->where('name', 'like', "%{$search}%")
				  ->orWhere('guard_name', 'like', "%{$search}%")
				  ->orWhere('group_name', 'like', "%{$search}%");
			});
		})->paginate(10); 
        return view('permissions.index', compact('permissions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('permissions.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:permissions,name',
            'guard_name' => 'required',
            'label' => 'required',
            'group_name' => 'required',
        ]);

        Permission::create($request->only('name', 'guard_name','label','group_name'));

        return redirect()->route('permissions.index')->with('success', 'Permission created successfully.');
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
    public function edit(Permission $permission)
    {
         return view('permissions.edit', compact('permission'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Permission $permission)
    {
        $request->validate([
            'name' => 'required|unique:permissions,name,' . $permission->id,
			'guard_name' => 'required',
			'label' => 'required',
            'group_name' => 'required',
        ]);

        $permission->update([
		'name'=>$request->name,
		'guard_name'=>$request->guard_name,
		'label'=>$request->label,
		'group_name'=>$request->group_name,
		]);

        return redirect()->route('permissions.index')->with('success', 'Permission updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    
	public function destroy($id)
    {
        Permission::where('id',$id)->delete();
		return response()->json(['status' =>'success', 'message' =>'Permission deleted successfully!']);
    }
}
