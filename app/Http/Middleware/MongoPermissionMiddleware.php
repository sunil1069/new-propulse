<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use DB;
class MongoPermissionMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
   
	public function handle(Request $request, Closure $next, $permission)
    {
        $user = Auth::user();
         if (!$user) {
                abort(403, 'Unauthorized: User not logged in');
            }
		// $model_has_role = DB::table('model_has_roles')->where('model_id', $user->id)->first();
        
		// $permission_ids = DB::table('role_has_permissions')->where('role_id', $model_has_role->role_id)->pluck('permission_id');
		// $permissions = DB::table('permissions')->select('id','name','guard_name','group_name','label')
		// 	->whereIn('id', $permission_ids)->get()->toarray();
		// $names = array_map(function ($perm) {
		// 	return $perm->name;
		// }, $permissions);
		
        // //Check if user is logged in and has the permission in their MongoDB "permissions" array
        // if (!$user || !in_array($permission, $names ?? [])) {
        //     abort(403, 'Unauthorized: Missing permission ' . $permission);
        // }

        return $next($request);
    }
}
