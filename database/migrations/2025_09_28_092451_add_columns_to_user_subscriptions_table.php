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
        Schema::table('user_subscriptions', function (Blueprint $table) {
            $table->foreignId('referred_by_id')->constrained('users')->cascadeOnDelete()->nullable()->after('subscription_id');
            $table->string('referral_code')->nullable()->after('referred_by_id');
            $table->enum('refer_type', ['offline','online'])->default('offline')->nullable()->after('status');
            $table->enum('register_type',['self','referred'])->default('self')->after('refer_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_subscriptions', function (Blueprint $table) {
            //
        });
    }
};
