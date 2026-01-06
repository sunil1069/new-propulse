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
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
			$table->unsignedBigInteger('property_id')->nullable();
			$table->string('name');
            $table->string('mobile_code')->nullable();
            $table->string('phone_number')->nullable();
            $table->string('email')->nullable();
            $table->text('message')->nullable();
            $table->string('contact_type')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
