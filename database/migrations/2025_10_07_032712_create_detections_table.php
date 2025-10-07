<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('detections', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->timestamp('ts');

            // FKs
            $table->unsignedBigInteger('camera_id');
            $table->foreign('camera_id')->references('camera_id')->on('cameras')->onDelete('cascade');

            $table->unsignedBigInteger('bin_15min_id')->nullable();
            $table->foreign('bin_15min_id')->references('bin_15min_id')->on('bins_15min')->onDelete('set null');

            // Detection details
            $table->integer('track_id');
            $table->string('vehicle_class', 50);
            $table->decimal('conf', 5, 4);
            $table->integer('x1');
            $table->integer('y1');
            $table->integer('x2');
            $table->integer('y2');
            $table->string('direction', 50)->nullable();
            $table->string('lane', 50)->nullable();
            $table->string('snapshot_path', 512)->nullable();

            $table->timestamps();

            $table->index(['ts', 'camera_id'], 'idx_detections_ts_camera_id');
        });
    }

    public function down(): void {
        Schema::dropIfExists('detections');
    }
};
