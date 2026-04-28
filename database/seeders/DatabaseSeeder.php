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

         // Seed vendors/courses/domains/topics
         $this->call([
            VendorSeeder::class,            // Creates cybersecurity certification vendors
            QuestionTypesSeeder::class,          // Creates question types
            UsageSeeder::class,        // Creates question usage tags
            CourseSeeder::class,            // Creates courses (depends on vendors)
            ProductSeeder::class,           // Creates products with pricing (depends on courses)
            ProductTypeSeeder::class,       // Creates product types
            ProductTypeLinksSeeder::class,   // Links products to product types
            DomainSeeder::class,           // Creates domains (depends on courses)
            TopicSeeder::class,            // Creates topics (depends on domains)
            Courses\CompTIA\Pentest\PentestSeeder::class,       // Creates PenTest+ course content (D1-D5)
         ]);

         // Seed PBQ assessments from public/data/pbq*.json files
         $this->call([
            PBQSeeder::class,            // Imports all PBQ JSON files into pbqs table
            ExamTypesSeeder::class,
            ExamSettingSeeder::class,
            AIProviderSettingsSeeder::class, // Seeds default AI providers/models (Ollama/OpenAI/Anthropic)
         ]);

         // Seed CISSP course structure (domains, lessons, topics with codes)
         $this->call([
            CISSPSeeder::class,
            SecurityPlusSeeder::class,
         ]);
    }
}
