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
        Schema::create('property_listings', function (Blueprint $table) {
             $table->unsignedBigInteger('property_id');
            $table->unsignedBigInteger('property_listing_type')->nullable();
            $table->unsignedBigInteger('availability_status_id')->nullable();
            $table->decimal('price', 15, 2)->nullable();
            $table->decimal('monthly_price', 15, 2)->nullable();
            $table->decimal('monthly_rent', 15, 2)->nullable();
            $table->decimal('deposit_required', 15, 2)->nullable();
            $table->decimal('service_charge', 10, 2)->nullable();
            $table->string('commercial_lease_term')->nullable();
            $table->string('escalation_clause')->nullable();
            $table->string('vat_tax_details')->nullable();
            $table->date('date_listed')->nullable();
            $table->date('expiry_date')->nullable();
            $table->boolean('publish')->default(0);
            $table->date('publish_date')->nullable();
            $table->string('review_status', 50)->nullable();
            $table->string('is_featured', 255)->nullable();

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
        Schema::dropIfExists('property_listings');
    }
};
