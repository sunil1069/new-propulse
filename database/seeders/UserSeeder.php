<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Hash;
use DB;
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       
		DB::table('users')->insert([
            ['name' => 'Admin', 'email' => 'admin@admin.com','password' => Hash::make('12345678')],
           
        ]);
	 
    }
}
