<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('learning_stages', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('display_name', 100);
            $table->unsignedInteger('stage_order')->unique();
            $table->integer('min_score_to_advance')->default(70);
            $table->string('color_hex', 7)->nullable();
            $table->timestamps();

            $table->index('stage_order');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('learning_stages');
    }
};
