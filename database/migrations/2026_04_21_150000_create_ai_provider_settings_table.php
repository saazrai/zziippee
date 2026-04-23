<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ai_provider_settings')) {
            return;
        }

        Schema::create('ai_provider_settings', function (Blueprint $table) {
            $table->id();
            $table->string('provider', 32)->unique(); // openai, anthropic, ollama
            $table->boolean('is_enabled')->default(false);
            $table->boolean('is_default')->default(false);
            $table->json('models')->nullable(); // ["gpt-4o", "gpt-4o-mini"]
            $table->json('task_models')->nullable(); // {"generate":"gpt-4o","regenerate":"gpt-4o"}
            $table->unsignedInteger('priority')->default(100);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('ai_provider_settings')) {
            return;
        }

        Schema::dropIfExists('ai_provider_settings');
    }
};
