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
        Schema::create('bill_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('area_setting_id')->nullable();
            $table->foreign('area_setting_id')->references('id')->on('area_settings');
            $table->unsignedBigInteger('bill_id')->nullable();
            $table->foreign('bill_id')->references('id')->on('bills');
            $table->unsignedBigInteger('bill_type_id')->nullable();
            $table->foreign('bill_type_id')->references('id')->on('bill_types');
            $table->bigInteger('default_price')->default(0);
            $table->bigInteger('price')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bill_details');
    }
};