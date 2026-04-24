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
        Schema::create('payments', function (Blueprint $table) {
            $table->increments('id');
            
            // Foreign key to members table
            $table->unsignedInteger('member_id');
            $table->foreign('member_id')->references('id')->on('members')->cascadeOnDelete();
            
            $table->decimal('amount', 10, 2);
            $table->dateTime('paid_at')->nullable();
            $table->enum('payment_method', ['cash', 'online', 'card', 'upi'])->default('cash');
            $table->string('transaction_id')->nullable();
            $table->enum('status', ['paid', 'pending', 'failed'])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
