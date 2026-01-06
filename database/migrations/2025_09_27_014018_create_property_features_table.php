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
        Schema::create('property_features', function (Blueprint $table) {
            $table->unsignedBigInteger('property_id');
            $table->unsignedBigInteger('properties_amenities_id')->nullable();
            $table->unsignedBigInteger('properties_utilities_id')->nullable();
            $table->unsignedBigInteger('additional_features_id')->nullable();
            $table->unsignedInteger('parking_spaces')->nullable();
            $table->boolean('accessibility')->default(0);
            $table->boolean('photos_available')->default(0);
            $table->boolean('floor_plan_available')->default(0);
            $table->text('google_map_pin')->nullable();
            $table->text('virtual_tour_link')->nullable();
            $table->boolean('fire_safety_compliance')->default(0);
            $table->string('power_backup')->nullable();
            $table->string('internet_providers')->nullable();
            $table->enum('air_conditioning', ['Split','Central','None'])->nullable();
            $table->string('upload_floor_plan')->nullable();

            $table->primary('property_id');
            $table->foreign('property_id')
                ->references('id')->on('properties')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('property_features');
    }
};
