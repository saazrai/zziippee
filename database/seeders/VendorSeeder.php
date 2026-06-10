<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VendorSeeder extends Seeder
{
    public function run(): void
    {
        $vendors = [
            ['name' => 'ISC2',        'slug' => 'isc2',        'code' => 'ISC2',       'sort_order' => 1],
            ['name' => 'CompTIA',     'slug' => 'comptia',     'code' => 'COMPTIA',    'sort_order' => 2],
            ['name' => 'ISACA',       'slug' => 'isaca',       'code' => 'ISACA',      'sort_order' => 3],
            ['name' => 'EC-Council',  'slug' => 'ec-council',  'code' => 'EC-COUNCIL', 'sort_order' => 4],
        ];

        foreach ($vendors as $vendor) {
            DB::table('vendors')->updateOrInsert(
                ['code' => $vendor['code']],
                array_merge($vendor, ['is_active' => true, 'created_at' => now(), 'updated_at' => now()])
            );
        }
    }
}
