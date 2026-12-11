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
        Schema::create('deposit_funds', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('folk_bill_id')->nullable();
            $table->foreign('folk_bill_id')->references('id')->on('folk_bills');
            $table->unsignedBigInteger('folk_id')->nullable();
            $table->foreign('folk_id')->references('id')->on('folks');
            $table->bigInteger('value')->default(0);
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deposit_funds');
    }
};