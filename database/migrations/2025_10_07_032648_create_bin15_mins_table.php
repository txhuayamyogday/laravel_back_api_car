<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('bins_15min', function (Blueprint $table) {
            $table->id('bin_15min_id');
            $table->timestamp('start_ts');
            $table->timestamp('end_ts');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('bins_15min');
    }
};
