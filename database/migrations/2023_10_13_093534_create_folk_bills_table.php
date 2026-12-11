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
        Schema::create('folk_bills', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('area_setting_id')->nullable();
            $table->foreign('area_setting_id')->references('id')->on('area_settings');
            $table->unsignedBigInteger('bill_id')->nullable();
            $table->foreign('bill_id')->references('id')->on('bills');
            $table->unsignedBigInteger('folk_id')->nullable();
            $table->foreign('folk_id')->references('id')->on('folks');
            $table->string('payment_status');
            $table->dateTime('payment_date')->nullable();
            $table->bigInteger('total_bill')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('folk_bills');
    }
};