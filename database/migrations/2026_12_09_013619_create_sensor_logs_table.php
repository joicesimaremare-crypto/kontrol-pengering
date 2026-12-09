<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sensor_logs', function (Blueprint $table) {

            $table->id();

            $table->float('temperature')->nullable();
            $table->float('humidity')->nullable();

            $table->boolean('heater')->default(false);
            $table->boolean('fan')->default(false);
            $table->boolean('exhaust')->default(false);

            $table->string('mode')->default('adaptive');

            $table->float('set_point')->nullable();

            $table->integer('wifi_rssi')->nullable();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sensor_logs');
    }
};