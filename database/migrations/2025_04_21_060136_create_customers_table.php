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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('full_name'); // Mandatory
            $table->enum('role', ['Buyer', 'Seller', 'Landlord', 'Tenant']); // Dropdown
            $table->string('national_id'); // Mandatory
            $table->string('phone_number'); // Mandatory
            $table->string('email_address'); // Mandatory
            $table->string('area_of_residency')->nullable(); // Optional
            $table->enum('preferred_contact', ['Phone', 'Email', 'WhatsApp']); // Dropdown
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
