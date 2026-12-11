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
        Schema::create('folks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('area_setting_id')->nullable();
            $table->foreign('area_setting_id')->references('id')->on('area_settings');
            $table->string('name');
            $table->string('type');
            $table->string('gender');
            $table->string('place_birth');
            $table->date('date_birth');
            $table->integer('kk')->nullable();
            $table->integer('nik')->nullable();
            $table->string('citizen_status');
            $table->integer('house_number');
            $table->string('phone')->nullable();
            $table->string('whatsapp')->nullable();
            $table->softDeletes();
            // $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('folks');
    }
};