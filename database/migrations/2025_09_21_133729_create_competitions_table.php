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
        Schema::create('competitions', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();

            // competition type: essay, drawing, story, etc.
            $table->string('type')->nullable();

            // target roles: above_puc, below_puc, or both
            $table->enum('target_role', ['above_puc', 'below_puc', 'both'])->default('both');

            // publish status
            $table->enum('status', ['active', 'inactive'])->default('inactive');

            // submission status (controls file uploads)
            $table->enum('submission_status', ['open', 'closed'])->default('closed');

            // competition duration
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();

            $table->timestamps();
        });

        Schema::create('competition_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competition_id')->constrained('competitions')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();

            // file info
            $table->string('file_path'); // stored path
            $table->string('file_type')->nullable(); // pdf, image
            $table->integer('file_size')->nullable();
            $table->date('submitted_date')->nullable();


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('competitions');
    }
};
