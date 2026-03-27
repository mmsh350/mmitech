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
        Schema::create('leads', function (Blueprint $col) {
            $col->id();
            $col->string('name');
            $col->string('phone');
            $col->string('location');
            $col->json('devices');
            $col->integer('total_load');
            $col->integer('daily_consumption');
            $col->string('recommended_inverter');
            $col->integer('solar_panels');
            $col->integer('battery');
            $col->string('estimated_cost');
            $col->string('status')->default('new');
            $col->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
