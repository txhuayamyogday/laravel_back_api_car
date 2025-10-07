<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('counts', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('bin_15min_id');
            $table->foreign('bin_15min_id')->references('bin_15min_id')->on('bins_15min')->onDelete('cascade');

            $table->unsignedBigInteger('camera_id');
            $table->foreign('camera_id')->references('camera_id')->on('cameras')->onDelete('cascade');

            // 5 grouped count columns
            $table->integer('motorcycle_tuk_tuk')->default(0);
            $table->integer('sedan_pickup_suv')->default(0);
            $table->integer('van')->default(0);
            $table->integer('minibus_bus')->default(0);
            $table->integer('truck6_truck10_trailer')->default(0);

            $table->timestamps();

            $table->unique(['bin_15min_id', 'camera_id']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('counts');
    }
};
