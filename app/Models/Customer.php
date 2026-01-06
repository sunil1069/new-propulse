<?php

namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles;
use App\Models\CustomerEmergencyContact;
use Illuminate\Notifications\Notifiable;
use DB;

class Customer extends Authenticatable
{
   use HasRoles, Notifiable; 
	protected $primaryKey = 'id';
    
    protected $fillable = [
        'full_name',
         'role_id',
         'image',
         'national_id',
         'phone_number',
         'email',
         'area_of_residency',
         'preferred_contact','password',
		'about_me',
		'profession',
		'destination',
		'uses_less_kill',
		'went_to_school',
		'spend_time',
		'languages',
		'live_place',
		'interests',
		'pets',
		'born_decade',
		'city',
		'district',
		'zipcode',
		'country',
		'address',
		'first_name',
		'phone_country_code',
		'last_seen',
		'',
		'',
		
    ];
	protected $casts = [
    'interests' => 'array',
	 'last_seen' => 'datetime',
	];
	   public function getAuthIdentifierName()
    {
        return 'id';
    }
	    public function username()
    {
        return 'email';
    }
	
public function getAuthPassword()
{
    return $this->password;
}
	// public function getPermissions()
    // {
	// 	$user_id = auth('customer')->id();
	// 	$model_has_role = DB::table('model_has_roles')->where('model_id', $user_id)->first();
		
	// 	$permission_ids = DB::table('role_has_permissions')->where('role_id', $model_has_role->role_id)->pluck('permission_id');
	// 	$permissions = DB::table('permissions')->select('id','name','guard_name','group_name','label')
	// 		->whereIn('id', $permission_ids)->get()->toarray();
		
	// 	return $permissions;
    // }
public function getPermissions()
{
    $user_id = auth('customer')->id();

    $model_has_role = DB::table('model_has_roles')
        ->where('model_type', 'App\\Models\\Customer')
        ->where('model_id', $user_id)
        ->first();

    if (!$model_has_role) {
        return [];
    }

    return DB::table('permissions')
        ->join('role_has_permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
        ->where('role_has_permissions.role_id', $model_has_role->role_id)
        ->where('permissions.guard_name', 'customer')   
        ->select('permissions.*')
        ->get()
        ->toArray();
}


	
	public function getRoles()
    {
		$user_id = auth('customer')->id();
		$model_has_role = DB::table('model_has_roles')->where('model_id', $user_id)->first();
		if (!$model_has_role) return [];
		$role = DB::table('roles')->select('id','name','guard_name')->where('id', $model_has_role->role_id)->first();
		return $role;
    }
	public function getCustomerRoleName()
    {
		$user_id = auth('customer')->id();
		$model_has_role = DB::table('model_has_roles')->where('model_id', $user_id)->first();
		if (!$model_has_role) return [];
		$role = DB::table('roles')->select('id','name','guard_name')->where('id', $model_has_role->role_id)->first();
		return $role->name;
    }
	public function hasPermission($permission){
		$permissions = self::getPermissions();

		$names = array_map(function ($perm) {
			return $perm->name;
		}, $permissions);

		return in_array($permission, $names);
	}
	public function savedSearches()
	{
		return $this->hasMany(SavedSearch::class);
	}


public function isOnline(){

    	return $this->last_seen && $this->last_seen > now()->subMinutes(3);
	}

	public function emergencyContact()
{
    return $this->hasOne(CustomerEmergencyContact::class);
}

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }



	
}
