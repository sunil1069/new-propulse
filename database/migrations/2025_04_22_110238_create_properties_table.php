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
        Schema::create('properties', function (Blueprint $table) {
           // General Property Info  
            $table->string('property_code')->nullable();
            $table->string('property_name')->nullable();
            $table->unsignedInteger('district_id')->nullable();
            $table->unsignedInteger('country_id')->nullable();
            $table->string('plot_no')->nullable();
            $table->string('block_no')->nullable();
            $table->Integer('ownership_type_id')->nullable();
            $table->unsignedInteger('lease_term')->nullable();
            $table->string('volume_no')->nullable();
            $table->string('foil_number')->nullable();
            $table->string('title_number')->nullable();
            $table->decimal('area', 10, 2)->nullable(); // store in acres/hectares
            $table->string('area_unit')->nullable(); // acres or hectares
            // Property Details
            $table->unsignedInteger('property_type_id')->nullable();
            $table->text('location')->nullable();
            $table->unsignedInteger('unit_size')->default(0);
            $table->unsignedInteger('bedrooms')->default(0);
            $table->unsignedInteger('bathrooms')->default(0);
            $table->string('floor_unit_no')->nullable();
            $table->unsignedInteger('zoning_id')->nullable();
            $table->unsignedInteger('property_listing_type')->nullable();
            $table->unsignedInteger('availability_status_id')->nullable();
			$table->decimal('price', 15, 2)->nullable();
			$table->date('date_listed')->default(DB::raw('CURRENT_DATE'));
            $table->date('expiry_date')->nullable();
			$table->unsignedInteger('properties_amenities_id')->nullable();
			$table->unsignedInteger('properties_utilities_id')->nullable();
			$table->unsignedInteger('additional_features_id')->nullable();
            $table->unsignedInteger('parking_spaces')->nullable();
            $table->boolean('accessibility')->default(false);
            $table->boolean('photos_available')->default(false);
            $table->boolean('floor_plan_available')->default(false);
            $table->text('google_map_pin')->nullable();
            $table->text('virtual_tour_link')->nullable();
            // Commercial Space Details
            $table->unsignedInteger('commercial_type_id')->nullable();
            $table->decimal('total_floor_area', 10, 2)->nullable();
            $table->decimal('ceiling_height', 5, 2)->nullable();
            $table->enum('partitioning', ['Open Plan', 'Partitioned', 'Customizable'])->nullable();
            $table->string('current_use')->nullable();
            $table->string('ideal_for')->nullable();
           
            $table->string('power_backup')->nullable();
            $table->string('internet_providers')->nullable();
            $table->enum('air_conditioning', ['Split', 'Central', 'None'])->nullable();
            $table->decimal('service_charge', 10, 2)->nullable();
            $table->decimal('monthly_rent', 10, 2)->nullable();
            $table->decimal('deposit_required', 10, 2)->nullable();
            $table->string('commercial_lease_term')->nullable();
            $table->string('escalation_clause')->nullable();
            $table->string('vat_tax_details')->nullable();
            $table->boolean('fire_safety_compliance')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
