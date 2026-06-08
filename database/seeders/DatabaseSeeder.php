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

        // Seed PBQ assessments from public/data/pbq*.json files
        $this->call([
            PBQSeeder::class,            // Imports all PBQ JSON files into pbqs table
            ExamTypesSeeder::class,
            ExamSettingSeeder::class,
            AIProviderSettingsSeeder::class, // Seeds default AI providers/models (Ollama/OpenAI/Anthropic)
        ]);

    }
}
