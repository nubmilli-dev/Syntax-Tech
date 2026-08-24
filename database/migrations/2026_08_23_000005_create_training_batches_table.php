<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_course_id')->constrained()->onDelete('cascade');
            $table->string('name'); // e.g., 'Morning Batch - Sep 2026'
            $table->date('start_date');
            $table->string('schedule'); // e.g., 'Mon/Wed/Fri - 9:00 AM to 12:00 PM'
            $table->enum('status', ['upcoming', 'ongoing', 'completed', 'cancelled'])->default('upcoming');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_batches');
    }
};
