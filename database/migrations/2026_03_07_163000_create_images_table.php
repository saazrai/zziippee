<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('images', function (Blueprint $table) {
            $table->id();
            $table->morphs('imageable'); // Creates imageable_id and imageable_type with proper indexing
            $table->string('path');
            $table->string('alt_text')->nullable(); // For accessibility
            $table->string('title')->nullable(); // Optional title/caption
            $table->string('mime_type')->nullable(); // Store file type
            $table->json('metadata')->nullable(); // Store additional metadata (dimensions, etc.)
            $table->boolean('is_featured')->default(false); // Mark primary/featured image
            $table->timestamps();
            $table->softDeletes();

            // Additional indexes for better performance
            $table->index(['imageable_type', 'imageable_id', 'is_featured']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('images');
    }
};
