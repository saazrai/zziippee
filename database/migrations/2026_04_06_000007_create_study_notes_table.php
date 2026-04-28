<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('study_notes')) {
            return;
        }

        Schema::create('study_notes', function (Blueprint $table) {
            $table->uuid('study_note_id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->string('slug', 255)->nullable()->unique();
            $table->string('title');
            $table->text('description')->nullable();

            $table->string('level')->default('beginner');

            $table->foreignId('creator_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedBigInteger('topic_id')->nullable();

            $table->unsignedInteger('estimated_read_time')->nullable();

            $table->json('tags')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);

            $table->text('ai_prompt')->nullable();
            $table->json('learn_objectives')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['topic_id']);
            $table->index(['topic_id', 'level']);
            $table->index('is_active');

            $table->foreign('topic_id')->references('id')->on('topics')->nullOnDelete();
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('study_notes')) {
            return;
        }

        Schema::dropIfExists('study_notes');
    }
};
