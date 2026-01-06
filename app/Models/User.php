<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

use DB;
class User extends Authenticatable
{
    
    use HasFactory, Notifiable,HasRoles;

   
    protected $fillable = [
        'name','email','password','phone_number','full_name','agency_company','national_id','company_reg_no',
		'office_address','years_of_experience','image','contact_person','website','properties_to_list',
		'ongoing_projects','type','parent_id','password_setup_expires_at','password_setup_token','city','country','zip_code','role',
    ];

	public function isOnline(){

    	return $this->last_seen && $this->last_seen > now()->subMinutes(3);
	}

protected $casts = [
    'last_seen' => 'datetime',
];
public function privacySetting()
{
    return $this->hasOne(\App\Models\UserPrivacySetting::class);
}

public function privacySettings(): HasOne
{
    return $this->hasOne(\App\Models\UserPrivacySetting::class);
}

public function paymentMethods()
{
    return $this->hasMany(\App\Models\PaymentMethod::class);
}

	public function sessions(): HasMany
    {
        return $this->hasMany(UserSession::class);
    }

    public function profile(): HasOne
    {
        return $this->hasOne(UserProfile::class);
    }

    public function identityDocument(): HasOne
    {
        return $this->hasOne(UserIdentityDocument::class);
    }

    public function emergencyContact(): HasOne
    {
        return $this->hasOne(UserEmergencyContact::class);
    }

    public function settings(): HasOne
    {
        return $this->hasOne(UserSetting::class);
    }

    public function paymentSettings(): HasOne
    {
        return $this->hasOne(UserPaymentSetting::class);
    }

    /**
     * Legacy alias used by some controllers.
     */
    public function paymentSetting(): HasOne
    {
        return $this->paymentSettings();
    }

    public function payoutMethods(): HasMany
    {
        return $this->hasMany(PayoutMethod::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
    protected $hidden = [
        'password',
        'remember_token',
    ];
 public function notificationPreferences(): HasMany
    {
        return $this->hasMany(UserNotificationPreference::class);
    }
    
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
	public function parent()
	{
		return $this->belongsTo(User::class, 'parent_id');
	}

	public function children()
	{
		return $this->hasMany(User::class, 'parent_id');
	}
	public function getPermissions()
    {
		$user_id = auth()->user()->id;
		$model_has_role = DB::table('model_has_roles')->where('model_id', $user_id)->first();
		 if (!$model_has_role) {
        
        return [];
    }
		$permission_ids = DB::table('role_has_permissions')->where('role_id', $model_has_role->role_id)->pluck('permission_id');
		$permissions = DB::table('permissions')->select('id','name','guard_name','group_name','label')
			->whereIn('id', $permission_ids)->get()->toarray();
		
		return $permissions;
    }
	
	public function getRoles()
    {
		$user_id = auth()->user()->id;
		$model_has_role = DB::table('model_has_roles')->where('model_id', $user_id)->first();
		if (!$model_has_role) return [];
		$role = DB::table('roles')->select('id','name','guard_name')->where('id', $model_has_role->role_id)->first();
		return $role;
    }
	// public function getRoleName()
    // {
	// 	$user_id = auth()->user()->id;
	// 	$model_has_role = DB::table('model_has_roles')->where('model_id', $user_id)->first();
	// 	if (!$model_has_role) return [];
	// 	$role = DB::table('roles')->select('id','name','guard_name')->where('id', $model_has_role->role_id)->first();
	// 	return $role->name ?? '';
    // }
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
	public function purchases()
{
    return $this->hasMany(UserService::class);
}
}
