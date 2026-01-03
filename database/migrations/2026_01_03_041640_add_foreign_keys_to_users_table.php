<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Add foreign keys AFTER the tables exist
            $table->foreignId('country_id')->nullable()->after('mobile_no')->constrained('countries')->onDelete('set null');
            $table->foreignId('state_id')->nullable()->after('country_id')->constrained('states')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['country_id']);
            $table->dropForeign(['state_id']);
            $table->dropColumn(['country_id', 'state_id']);
        });
    }
};