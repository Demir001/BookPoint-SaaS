<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
            $table->foreignId('customer_id')->constrained('users'); // The user booking
            $table->foreignId('staff_id')->constrained('staff');
            $table->foreignId('service_id')->constrained('services');
            
            $table->dateTime('start_at');
            $table->dateTime('end_at');
            
            $table->string('status')->default('pending'); // pending, confirmed, cancelled, completed, no_show
            $table->text('notes')->nullable(); // Customer notes
            $table->text('staff_notes')->nullable(); // Internal notes
            
            $table->timestamps();
            $table->softDeletes();

            // Index for faster availability lookups
            $table->index(['tenant_id', 'staff_id', 'start_at', 'end_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
