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
        Schema::create('user_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('subscription_id')->constrained('master_subscriptions')->onDelete('cascade');

            $table->date('subscribed_date')->nullable(); 
            $table->date('start_date');     
            $table->date('end_date');        

            $table->decimal('price', 10, 2)->nullable(); 
            $table->string('transaction_id')->nullable(); 
            $table->enum('razorpay_status', ['created', 'success', 'failed'])->default('created'); 
            $table->enum('status', ['active', 'inactive'])->default('active');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_subscriptions');
    }
};
