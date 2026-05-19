<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Business Name
            $table->string('domain')->unique()->nullable(); // Custom domain: booking.acme.com
            $table->string('subdomain')->unique(); // acme.bookpoint.com
            $table->string('plan_id')->default('basic'); // basic, pro, elite
            $table->json('settings')->nullable(); // Branding colors, logo, specific configs
            $table->boolean('is_active')->default(true);
            $table->timestamp('trial_ends_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};
