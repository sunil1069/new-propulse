<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
			if (!Schema::hasColumn('users','parent_id')) {
				$table->unsignedBigInteger('parent_id')->nullable();
			}
			if (!Schema::hasColumn('users','type')) {
				$table->string('type')->nullable();
			}
			if (!Schema::hasColumn('users','status')) {
				$table->string('status')->nullable();
			}
			if (!Schema::hasColumn('users','contact_person')) { 
				$table->string('contact_person')->nullable();
			}
			if (!Schema::hasColumn('users','website')) {
				$table->string('website')->nullable();
			}				
			if (!Schema::hasColumn('users','properties_to_list')) {
				$table->unsignedInteger('properties_to_list')->default(0);
			}
			if (!Schema::hasColumn('users','ongoing_projects')) {
				$table->unsignedInteger('ongoing_projects')->default(0);
			}
		
			if (!Schema::hasColumn('users','password_setup_token')) {
				$table->string('password_setup_token')->nullable();
			}
			if (!Schema::hasColumn('users','password_setup_expires_at')) {
				$table->string('password_setup_expires_at')->nullable();
			}
			if (!Schema::hasColumn('users','city')) {
				$table->string('city')->nullable();
			}
			if (!Schema::hasColumn('users','country')) {
				$table->string('country')->nullable();
			}
			if (!Schema::hasColumn('users','zip_code')) {
				$table->string('zip_code')->nullable();
			}
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
