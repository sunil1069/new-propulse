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
        Schema::create('property_specs', function (Blueprint $table) {
            $table->unsignedBigInteger('property_id');
            $table->decimal('area', 10, 2)->nullable();
            $table->string('area_unit', 50)->nullable();
            $table->unsignedInteger('unit_size')->default(0);
            $table->unsignedInteger('bedrooms')->default(0);
            $table->unsignedInteger('bathrooms')->default(0);
            $table->string('floor_unit_no')->nullable();
            $table->unsignedBigInteger('zoning_id')->nullable();
            $table->decimal('total_floor_area', 10, 2)->nullable();
            $table->decimal('ceiling_height', 5, 2)->nullable();
            $table->enum('partitioning', ['Open Plan','Partitioned','Customizable'])->nullable();
            $table->string('current_use')->nullable();
            $table->string('ideal_for')->nullable();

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
        Schema::dropIfExists('property_specs');
    }
};
