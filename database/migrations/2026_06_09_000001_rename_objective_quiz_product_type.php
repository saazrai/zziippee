<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('product_types')
            ->whereIn('slug', ['objective', 'objective-quiz'])
            ->update(['name' => 'Practice Quiz', 'slug' => 'practice-quiz']);
    }

    public function down(): void
    {
        DB::table('product_types')
            ->where('slug', 'practice-quiz')
            ->update(['name' => 'Objective Quiz', 'slug' => 'objective-quiz']);
    }
};
