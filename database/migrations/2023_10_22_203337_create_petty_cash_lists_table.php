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
        Schema::create('petty_cash_lists', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cash_id');
            $table->foreign('cash_id')->references('id')->on('cashes');
            $table->unsignedBigInteger('bill_type_id');
            $table->foreign('bill_type_id')->references('id')->on('bill_types');
            $table->bigInteger('value')->default(0);
            $table->softDeletes();
            // $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('petty_cash_lists');
    }
};
