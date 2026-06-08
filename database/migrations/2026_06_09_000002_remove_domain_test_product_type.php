<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $id = DB::table('product_types')->where('slug', 'domain')->value('id');

        if ($id) {
            DB::table('product_product_type')->where('product_type_id', $id)->delete();
            DB::table('product_types')->where('id', $id)->delete();
        }
    }

    public function down(): void
    {
        DB::table('product_types')->insert(['name' => 'Domain Test', 'slug' => 'domain']);
    }
};
