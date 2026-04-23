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
            RolesAndPermissionsSeeder::class,           // Must come first - creates roles and permissions
        ]);

        // Seed admin users
        $this->call([
            AdminUserSeeder::class,              // Creates Saaz Rai as super-admin and other admin users
        ]);

        // Seed blooms taxonomy
        $this->call([
            BloomSeeder::class,
        ]);

        // Seed learning stages (foundation, intermediate, mastery)
        $this->call([
            LearningStagesSeeder::class,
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
            VendorSeeder::class,           // Creates cybersecurity certification vendors
            QuestionTypesSeeder::class,         // Creates question types
            UsageSeeder::class,       // Creates question usage tags
            CourseSeeder::class,           // Creates courses (depends on vendors)
            ProductSeeder::class,          // Creates products with pricing (depends on courses)
            ProductTypeSeeder::class,      // Creates product types
            ProductTypeLinksSeeder::class,  // Links products to product types
            DomainSeeder::class,          // Creates domains (depends on courses)
            TopicSeeder::class,           // Creates topics (depends on domains)
            Courses\CompTIA\Pentest\PentestSeeder::class,      // Creates PenTest+ course content (D1-D5)
        ]);

        // Seed PBQ assessments from public/data/pbq*.json files
        $this->call([
            PBQSeeder::class,           // Imports all PBQ JSON files into pbqs table
            ExamTypesSeeder::class,
            ExamSettingSeeder::class,
            AIProviderSettingsSeeder::class, // Seeds default AI providers/models (Ollama/OpenAI/Anthropic)
        ]);

        // Seed CISSP course structure (domains, lessons, topics with codes)
        $this->call([
            CISSPSeeder::class,
        ]);

        // TODO: StudyNotes seeders disabled — re-enable once study_notes schema is finalised
        // $this->call([
        //     StudyNotes\D1L1T1Seeder::class,    // Professional Ethics
        //     StudyNotes\D1L1T2Seeder::class,    // Organizational Code of Ethics
        //     StudyNotes\D1L2T1Seeder::class,    // Security Concepts
        //     StudyNotes\D1L3T1Seeder::class,    // Business Alignment
        //     StudyNotes\D1L3T2Seeder::class,    // Organizational Processes
        //     StudyNotes\D1L3T3Seeder::class,    // Policy Development
        //     StudyNotes\D1L3T4Seeder::class,
        //     StudyNotes\D1L3T5Seeder::class,
        //     StudyNotes\D1L4T1Seeder::class,    // Privacy & Data Protection
        //     StudyNotes\D1L4T2Seeder::class,    // IP & Trade Controls
        //     StudyNotes\D1L4T3Seeder::class,    // Import/Export Controls
        //     StudyNotes\D1L4T4Seeder::class,
        //     StudyNotes\D1L5T1Seeder::class,    // Risk Foundations
        //     StudyNotes\D1L6T1Seeder::class,    // Security Policy Development
        //     StudyNotes\D1L7T1Seeder::class,    // Business Impact Analysis
        //     StudyNotes\D1L8T1Seeder::class,    // Supply Chain Risk Management
        //     StudyNotes\D1L11T1Seeder::class,    // Security Awareness
        //     StudyNotes\D1L11T2Seeder::class,
        //     StudyNotes\D3L2T1Seeder::class,    // Gov/Military Models
        //     StudyNotes\D3L5T2Seeder::class,
        //     StudyNotes\D3L5T3Seeder::class,
        // ]);
    }
}
