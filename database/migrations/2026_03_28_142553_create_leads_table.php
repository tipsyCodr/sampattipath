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
        Schema::create('leads', function (Blueprint $table) {
            $table->id();

            $table->foreignId('solution_id')->constrained()->cascadeOnDelete();
            $table->foreignId('plan_id')->nullable()->constrained()->nullOnDelete();

            // Common fields
            $table->string('name');
            $table->string('mobile');
            $table->string('email')->nullable();
            $table->string('whatsapp')->nullable();
            $table->string('pincode')->nullable();

            // Dynamic fields (VERY IMPORTANT)
            $table->json('extra_data')->nullable();

            // Status tracking
            $table->enum('status', ['pending', 'contacted', 'converted'])->default('pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
