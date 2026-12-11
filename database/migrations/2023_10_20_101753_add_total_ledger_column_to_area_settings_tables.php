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
        Schema::table('area_settings', function (Blueprint $table) {
            $table->bigInteger('total_ledger')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('area_settings', function (Blueprint $table) {
            $table->dropColumn('total_ledger');
        });
    }
};
