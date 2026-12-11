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
        Schema::table('folk_bills', function (Blueprint $table) {
            $table->renameColumn('sub_total_bill', 'paid_bill');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('folk_bills', function (Blueprint $table) {
            $table->renameColumn('paid_bill', 'sub_total_bill');
        });
    }
};