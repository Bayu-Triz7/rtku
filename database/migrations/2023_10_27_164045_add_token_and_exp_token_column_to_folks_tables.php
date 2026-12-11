<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('folks', function (Blueprint $table) {
            $table->text('token')->nullable();
            $table->time('exp_token')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('folks', function (Blueprint $table) {
            $table->dropColumn(['token', 'exp_token']);
        });
    }
};
