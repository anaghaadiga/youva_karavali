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
        Schema::create('subscription_papers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subscription_id')
                  ->constrained('master_subscriptions')
                  ->onDelete('cascade');
            $table->string('pdf_path'); // path to the PDF file
            $table->tinyInteger('month'); // 1-12
            $table->year('year'); // YYYY
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscription_papers');
    }
};
