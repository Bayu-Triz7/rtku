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
        Schema::create('close_books', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('area_setting_id')->nullable();
            $table->foreign('area_setting_id')->references('id')->on('area_settings');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->foreign('created_by')->references('id')->on('users');
            $table->string('month_year');
            $table->text('list_kas_id');
            $table->bigInteger('saldo_awal')->default(0);
            $table->bigInteger('saldo_akhir')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('close_books');
    }
};
