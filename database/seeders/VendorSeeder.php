<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VendorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Seed vendors
        $vendors = [
            [
                'name' => 'ISC2',
                'slug' => 'isc2',
                'code' => 'ISC2',
                'description' => 'International Information System Security Certification Consortium',
                'website' => 'https://www.isc2.org',
                'logo_url' => '/images/vendors/isc2.png',
                'is_active' => true,
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'CompTIA',
                'slug' => 'comptia',
                'code' => 'COMPTIA',
                'description' => 'The leading IT certification vendor',
                'website' => 'https://www.comptia.org',
                'logo_url' => '/images/vendors/comptia.jpeg',
                'is_active' => true,
                'sort_order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'ISACA',
                'slug' => 'isaca',
                'code' => 'ISACA',
                'description' => 'Information Systems Audit and Control Association',
                'website' => 'https://www.isaca.org',
                'logo_url' => '/images/vendors/isaca.png',
                'is_active' => true,
                'sort_order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'EC-Council',
                'slug' => 'ec-council',
                'code' => 'EC-COUNCIL',
                'description' => 'Global leader in cybersecurity certification',
                'website' => 'https://www.eccouncil.org',
                'logo_url' => null,
                'is_active' => true,
                'sort_order' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Update existing vendors
        foreach ($vendors as $vendorData) {
            DB::table('vendors')->updateOrInsert(
                ['code' => $vendorData['code']],
                $vendorData
            );
        }
    }
}
