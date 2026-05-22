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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('driver_id')->nullable();
            $table->unsignedBigInteger('client_id');
            $table->float('pickupLatitude');
            $table->float('pickupLongitude');
            $table->string('pickupLocation');
            $table->float('dropoffLatitude')->nullable();
            $table->float('dropoffLongitude')->nullable();
            $table->string('dropoffLocation')->nullable();
            $table->string('orderStatus')->index();
            $table->string('ip');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
