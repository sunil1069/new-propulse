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
if (!Schema::hasTable('districts')) {
            Schema::create('districts', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->unsignedInteger('country_id')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('ownership_types')) {
            Schema::create('ownership_types', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('property_types')) {
            Schema::create('property_types', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('zonings')) {
            Schema::create('zonings', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('property_listing_types')) {
            Schema::create('property_listing_types', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('availability_statuses')) {
            Schema::create('availability_statuses', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->timestamps();
            });
        }



        if (!Schema::hasTable('additional_features')) {
            Schema::create('additional_features', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('commercial_types')) {
            Schema::create('commercial_types', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commercial_types');
        Schema::dropIfExists('additional_features');
        Schema::dropIfExists('property_utilities');
        Schema::dropIfExists('property_amenities');
        Schema::dropIfExists('availability_statuses');
        Schema::dropIfExists('property_listing_types');
        Schema::dropIfExists('zonings');
        Schema::dropIfExists('property_types');
        Schema::dropIfExists('ownership_types');
        Schema::dropIfExists('districts');
    }
};
