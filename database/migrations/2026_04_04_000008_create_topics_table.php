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
            $table->foreignId('domain_id')->constrained()->cascadeOnDelete()->index();
            $table->unsignedBigInteger('objective_id')->nullable();
            $table->foreign('objective_id', 'topics_objective_id_foreign')
                ->references('id')
                ->on('objectives')
                ->nullOnDelete();
            $table->index('objective_id');
            $table->string('name')->index();
            $table->string('slug');
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('order')->default(0);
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
    }

    public function down(): void
    {
        Schema::dropIfExists('topics');
    }
};
