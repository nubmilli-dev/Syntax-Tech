<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('software_consultations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained()->onDelete('cascade');
            $table->string('organization_type'); // e.g., 'Business', 'Government', 'NGO', 'Startup', 'Individual'
            $table->text('problem_description');
            $table->text('current_process')->nullable();
            $table->text('desired_outcome');
            $table->string('estimated_users')->nullable();
            $table->string('timeline')->nullable();
            $table->string('budget_range')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('software_consultations');
    }
};
