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
        Schema::create('area_settings', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('district_id');
            $table->bigInteger('village_id');
            $table->integer('rt');
            $table->integer('rw');
            $table->text('address');
            $table->boolean('status')->default(1);
            $table->date('active_date')->nullable();
            // $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('area_settings');
    }
};