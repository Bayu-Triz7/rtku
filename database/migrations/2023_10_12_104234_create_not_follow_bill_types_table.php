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
        Schema::create('not_follow_bill_types', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('bill_type_id')->nullable();
            $table->foreign('bill_type_id')->references('id')->on('bill_types');
            $table->unsignedBigInteger('folk_id')->nullable();
            $table->foreign('folk_id')->references('id')->on('folks');
            // $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('not_follow_bill_types');
    }
};