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
        $tables = [
            'users',
            'plans',
            'members',
            'payments',
            'attendances',
            'push_notifications',
            'device_tokens'
        ];

        foreach ($tables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                // Add gym_id, make it nullable for existing data transition, then enforce
                $table->unsignedInteger('gym_id')->nullable()->after('id');
                $table->foreign('gym_id')->references('id')->on('gyms')->cascadeOnDelete();
                $table->index('gym_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tables = [
            'device_tokens',
            'push_notifications',
            'attendances',
            'payments',
            'members',
            'plans',
            'users'
        ];

        foreach ($tables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropForeign(['gym_id']);
                $table->dropColumn('gym_id');
            });
        }
    }
};
