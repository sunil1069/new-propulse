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
        Schema::table('properties', function (Blueprint $table) {
			  if (!Schema::hasColumn('properties', 'id')) {
					$table->id()->first(); 
			  }

			if (!Schema::hasColumn('properties','title')) {
				$table->string('title')->nullable();
			}
			if (!Schema::hasColumn('properties','user_id')) {
				$table->unsignedBigInteger('user_id')->nullable();
			}
			if (!Schema::hasColumn('properties','monthly_price')) {
				$table->decimal('monthly_price', 15, 2)->nullable();
			}
			if (!Schema::hasColumn('properties','commercial_type_id')) {
				$table->unsignedInteger('commercial_type_id')->nullable();
			}
			if (!Schema::hasColumn('properties','upload_floor_plan')) {
				$table->string('upload_floor_plan')->nullable();
			}
			if (!Schema::hasColumn('properties','publish')) {
				$table->boolean('publish')->default(0);
			}
			if (!Schema::hasColumn('properties','publish_date')) {
				$table->date('publish_date')->nullable();
			}
			if (!Schema::hasColumn('properties','zip_code')) {
				 $table->string('zip_code', 10)->nullable();
			}
			if (!Schema::hasColumn('properties','description')) {
				 $table->string('description')->nullable();
			}
			if (!Schema::hasColumn('properties','main_type')) {
				 $table->string('main_type')->nullable();
			}
			if (!Schema::hasColumn('properties','project_size')) {
				 $table->string('project_size')->nullable();
			}
			if (!Schema::hasColumn('properties','launch_date')) {
				 $table->date('launch_date')->nullable();
			}
			if (!Schema::hasColumn('properties','price_range')) {
				 $table->string('price_range')->nullable();
			}
			if (!Schema::hasColumn('properties','project_id')) {
				 $table->string('project_id')->nullable();
			}	
			if (!Schema::hasColumn('properties', 'review_status')) {
            $table->string('review_status')->default('pending'); 
        	}		
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            
        });
    }
};
