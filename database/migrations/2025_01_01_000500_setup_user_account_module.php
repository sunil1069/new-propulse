<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /**
         * Extra security fields on users
         */
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_active')->default(true);
            $table->timestamp('deactivated_at')->nullable();
        });

        /**
         * User profiles
         */
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Personal
            $table->string('legal_name')->nullable();
            $table->string('preferred_first_name')->nullable();
            $table->string('email')->nullable(); // can mirror users.email or override
            $table->string('phone_country_code', 10)->nullable(); // +91
            $table->string('phone_number', 30)->nullable();
            $table->string('avatar_path')->nullable(); // profile photo

            // Residential address
            $table->string('country')->nullable();
            $table->string('district')->nullable(); // state / prefecture
            $table->string('city')->nullable();
            $table->string('zipcode', 20)->nullable();
            $table->string('address_line')->nullable();

            $table->timestamps();
        });

        /**
         * User identity documents
         */
        Schema::create('user_identity_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('type'); // 'passport','aadhaar','driver_license'
            $table->string('document_number')->nullable();
            $table->string('photo_path')->nullable(); // uploaded ID image
            $table->date('expiry_date')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');

            $table->timestamps();
        });

        /**
         * User emergency contacts
         */
        Schema::create('user_emergency_contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('name');
            $table->string('relationship')->nullable();
            $table->string('email')->nullable();
            $table->string('phone_country_code', 10)->nullable();
            $table->string('phone_number', 30)->nullable();
            $table->string('preferred_language')->nullable();

            $table->timestamps();
        });

        /**
         * User sessions (devices)
         */
        Schema::create('user_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->string('device_name')->nullable();
            $table->timestamp('last_used_at')->nullable();

            $table->timestamps();
        });

        /**
         * Social accounts (OAuth)
         */
        Schema::create('social_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('provider'); // 'google','facebook'
            $table->string('provider_user_id');
            $table->string('email')->nullable();
            $table->boolean('connected')->default(true);

            $table->timestamps();

            $table->unique(['provider', 'provider_user_id']);
        });

        /**
         * User privacy settings
         */
        Schema::create('user_privacy_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->boolean('show_profile_to_public')->default(true);
            $table->boolean('show_last_seen')->default(true);
            $table->boolean('share_activity_with_hosts')->default(true);
            $table->boolean('share_activity_with_guests')->default(true);

            $table->timestamps();
        });

        /**
         * Notification categories (master)
         */
        Schema::create('notification_categories', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique(); // 'recognition_achievements'
            $table->string('name');
            $table->timestamps();
        });

        /**
         * User notification preferences (pivot)
         */
        Schema::create('user_notification_preferences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('notification_category_id')
                ->constrained()->cascadeOnDelete();

            $table->boolean('email')->default(false);
            $table->boolean('sms')->default(false);
            $table->boolean('phone_call')->default(false);

            $table->timestamps();

            $table->unique(['user_id', 'notification_category_id']);
        });
    }

    public function down(): void
    {
        // Drop in reverse order of creation (and FK dependencies)
        Schema::dropIfExists('user_notification_preferences');
        Schema::dropIfExists('notification_categories');
        Schema::dropIfExists('user_privacy_settings');
        Schema::dropIfExists('social_accounts');
        Schema::dropIfExists('user_sessions');
        Schema::dropIfExists('user_emergency_contacts');
        Schema::dropIfExists('user_identity_documents');
        Schema::dropIfExists('user_profiles');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['is_active', 'deactivated_at']);
        });
    }
};
