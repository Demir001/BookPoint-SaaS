<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
            $table->json('name'); // Translatable: {"en": "Haircut", "es": "Corte de pelo"}
            $table->json('description')->nullable(); // Translatable
            $table->integer('duration_minutes')->default(30);
            $table->integer('buffer_minutes')->default(0); // Time needed after service for cleaning
            $table->decimal('price', 10, 2)->default(0.00);
            $table->string('color')->default('#3b82f6'); // For calendar display
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
