<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('study_note_block_stages', function (Blueprint $table) {
            $table->foreignId('study_note_block_id')->constrained('study_note_blocks')->onDelete('cascade');
            $table->foreignId('stage_id')->constrained('learning_stages');

            $table->primary(['study_note_block_id', 'stage_id']);
            $table->index('stage_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_note_block_stages');
    }
};
