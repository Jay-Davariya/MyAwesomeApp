<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Adds OTP and email verification fields to the users table.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // OTP code (6-digit string)
            $table->string('otp_code', 10)->nullable()->after('remember_token');

            // OTP expiry timestamp
            $table->timestamp('otp_expires_at')->nullable()->after('otp_code');

            // Whether the user's email/phone is verified via OTP
            $table->boolean('is_otp_verified')->default(false)->after('otp_expires_at');

            // Soft deletes (optional but recommended)
            $table->softDeletes()->after('updated_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['otp_code', 'otp_expires_at', 'is_otp_verified']);
            $table->dropSoftDeletes();
        });
    }
};
