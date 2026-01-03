<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name')->nullable();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('mobile_no')->nullable();
            $table->enum('role', ['admin', 'seller'])->default('seller');
            $table->json('skills')->nullable();
            $table->rememberToken();
            $table->timestamps();

            // DON'T add foreign keys here yet - we'll add them in a separate migration
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};