<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('vacature', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branche_id')->constrained();
            $table->string('titel');
            $table->string('omschrijving');
            $table->integer('aantal_uur_per_week');
            $table->integer('minimumleeftijd');
            $table->integer('uurloon')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vacature');
    }
};
