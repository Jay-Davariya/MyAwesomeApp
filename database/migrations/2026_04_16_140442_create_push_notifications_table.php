<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('push_notifications', function (Blueprint $table) {
            $table->increments('id');

            $table->string('title');
            $table->text('message');
            $table->string('image_url')->nullable();

            // general | promotional | transactional | alert
            $table->string('type')->default('general');

            // pending | sent | failed | scheduled
            $table->string('status')->default('pending');

            // Target audience: all | specific
            $table->string('target')->default('all');

            // Optional: comma-separated user IDs for targeted sends
            $table->text('target_user_ids')->nullable();

            // Scheduling
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('sent_at')->nullable();

            // Stats
            $table->unsignedInteger('sent_count')->default(0);
            $table->unsignedInteger('failed_count')->default(0);

            // Error log for failed sends
            $table->text('error_log')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('push_notifications');
    }
};
