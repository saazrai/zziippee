<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('topics', function (Blueprint $table) {
            $table->id();
             $table->foreignId('domain_id')->cascadeOnDelete()->index();
            $table->foreignId('lesson_id')->nullable()->after('domain_id')->cascadeOnDelete()->index();
            $table->string('name')->index();
            $table->string('code')->nullable();
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->text('instructional_guidance')->nullable();
            $table->text('exam_refs')->nullable();
            $table->text('objectives')->nullable();
            $table->unsignedTinyInteger('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['domain_id', 'slug']);
            $table->index('order', 'topics_order_index');
            $table->index(['domain_id', 'order'], 'topics_domain_id_order_index');
            $table->index('is_active');
            $table->index(['is_active', 'deleted_at']);
            $table->index('deleted_at');
        });

        Schema::table('study_notes', function (Blueprint $table) {
            $table->foreign('topic_id')->references('id')->on('topics')->nullOnDelete();
        });
    }

    public function down(): void
    {
        if (Schema::hasTable('study_notes')) {
            Schema::table('study_notes', function (Blueprint $table) {
                $table->dropForeign(['topic_id']);
            });
        }

        Schema::dropIfExists('topics');
    }
};
