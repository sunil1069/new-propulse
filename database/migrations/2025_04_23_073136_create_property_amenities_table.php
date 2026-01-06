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
        if (!Schema::hasTable('property_amenities')) {
            Schema::create('property_amenities', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('property_id')->nullable();
                $table->unsignedInteger('amenity_id')->nullable();
                $table->timestamps();
            });
        }  
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('property_amenities');
    }
};
