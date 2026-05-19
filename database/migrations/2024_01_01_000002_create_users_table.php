<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->nullable()->constrained()->onDelete('cascade'); // Nullable for Super Admins
            $table->string('name');
            $table->string('email');
            $table->string('password');
            $table->string('role')->default('customer'); // super_admin, tenant_admin, staff, customer
            $table->string('phone')->nullable();
            $table->string('avatar_url')->nullable();
            $table->rememberToken();
            $table->timestamps();
            
            // Unique email per tenant (Customers can exist in multiple tenants with same email)
            // But Super Admins/Tenant Admins might need global uniqueness logic handled in code.
            // For simplicity in this SaaS, we enforce unique email per tenant.
            $table->unique(['tenant_id', 'email']); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
