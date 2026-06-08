<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_import_runs', function (Blueprint $table) {
            $table->integer('type_synced_count')->default(0)->after('price_updated_count');
        });
    }

    public function down(): void
    {
        Schema::table('product_import_runs', function (Blueprint $table) {
            $table->dropColumn('type_synced_count');
        });
    }
};
