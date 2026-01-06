<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\DB;
class RoleAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       // Permissions for Agent
		DB::table('permissions')->insert([
			['name' => 'view agent dashboard', 'guard_name' => 'agent'],
			['name' => 'edit agent profile', 'guard_name' => 'agent'],
			['name' => 'manage agent content', 'guard_name' => 'agent'],
		]);

		// Agent Role
		DB::table('roles')->insert([
			['name' => 'Agent', 'guard_name' => 'agent'],
		]);

		// Agent Role Permissions (assign using role_id and permission_id)
		$agentRoleId = DB::table('roles')->where('name', 'Agent')->where('guard_name', 'agent')->value('id');
		$agentPermissions = DB::table('permissions')->whereIn('name', [
			'view agent dashboard',
			'edit agent profile',
			'manage agent content',
		])->where('guard_name', 'agent')->pluck('id');

		foreach ($agentPermissions as $permissionId) {
			DB::table('role_has_permissions')->insert([
				'permission_id' => $permissionId,
				'role_id' => $agentRoleId,
			]);
		}

		// Permissions for Customer
		DB::table('permissions')->insert([
			['name' => 'view customer dashboard', 'guard_name' => 'customer'],
			['name' => 'edit customer profile', 'guard_name' => 'customer'],
			['name' => 'create customer listing', 'guard_name' => 'customer'],
		]);

		// Customer Roles
		DB::table('roles')->insert([
			['name' => 'Buyer', 'guard_name' => 'customer'],
			['name' => 'Seller', 'guard_name' => 'customer'],
			['name' => 'Landlord', 'guard_name' => 'customer'],
			['name' => 'Tenant', 'guard_name' => 'customer'],
		]);

		// Assign Permissions to Customer Roles
		$customerRoles = ['Buyer', 'Seller', 'Landlord', 'Tenant'];
		foreach ($customerRoles as $roleName) {
			$roleId = DB::table('roles')->where('name', $roleName)->where('guard_name', 'customer')->value('id');
			$permissions = ['view customer dashboard', 'edit customer profile'];

			if (in_array($roleName, ['Seller', 'Landlord'])) {
				$permissions[] = 'create customer listing';
			}

			$permissionIds = DB::table('permissions')
				->whereIn('name', $permissions)
				->where('guard_name', 'customer')
				->pluck('id');

			foreach ($permissionIds as $permissionId) {
				DB::table('role_has_permissions')->insert([
					'permission_id' => $permissionId,
					'role_id' => $roleId,
				]);
			}
		}
    }
}
