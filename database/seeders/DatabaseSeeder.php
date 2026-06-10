<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed roles and permissions first
        $this->call([
            RolesAndPermissionsSeeder::class,            // Must come first - creates roles and permissions
        ]);

        // Seed admin users
        $this->call([
            AdminUserSeeder::class,               // Creates Saaz Rai as super-admin and other admin users
        ]);

        // Seed blooms taxonomy
        $this->call([
            BloomSeeder::class,
        ]);

        // Seed difficulty levels (must come before PBQs as they are referenced)
        $this->call([
            DifficultyLevelsSeeder::class,
        ]);

        // Seed course levels (must come before courses as they are referenced)
        $this->call([
            CourseLevelsSeeder::class,
        ]);

        // Seed master/lookup data
        $this->call([
            QuestionTypesSeeder::class,
            UsageSeeder::class,
            ProductTypeSeeder::class,
        ]);

        // Seed exam configuration
        // ExamSettingSeeder silently skips when no courses exist.
        // Run `php artisan db:seed --class=ExamSettingSeeder` after Google Sync.
        $this->call([
            ExamTypesSeeder::class,
            ExamSettingSeeder::class,
        ]);

        // Vendors, Courses, Products, Curriculum (PBQs), and Questions
        // are populated via Google Sync: http://localhost:8000/admin/sync

    }
}
