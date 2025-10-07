<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('cameras', function (Blueprint $table) {
            $table->id('camera_id');
            $table->string('name', 255);
            $table->string('source_path', 512)->nullable();
            $table->jsonb('roi_json')->nullable(); // PostgreSQL jsonb
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('cameras');
    }
};
