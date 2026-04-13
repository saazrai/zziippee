<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Seeder;

class CourseLevelsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('course_levels')->insert([
            [
                'name' => 'Foundational',
                'code' => 'L1',
                'description' => 'Introduces core concepts, no prior experience required. Provides basic IT literacy.',
                'min_experience' => 0,
                'skill_level' => 'Beginner',
                'job_roles' => json_encode([
                    'IT Support Assistant',
                    'Student',
                    'Intern',
                    'Trainee',
                ]),
                'style' => json_encode(['color' => 'gray', 'icon' => '🧠']),
                'max_bloom_level' => 2,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Entry-Level',
                'code' => 'L2',
                'description' => 'Entry-level practitioner, able to perform basic operational tasks and support IT systems.',
                'min_experience' => 1,
                'skill_level' => 'Associate',
                'job_roles' => json_encode([
                    'Junior Security Analyst',
                    'IT Technician',
                    'SOC Tier 1 Analyst',
                    'Technical Support Engineer',
                    'DevOps/Cloud Engineer',
                ]),
                'style' => json_encode(['color' => 'blue', 'icon' => '🔐']),
                'max_bloom_level' => 3,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Intermediate',
                'code' => 'L3',
                'description' => 'Hands-on professional, capable of implementing and maintaining systems/security functions.',
                'min_experience' => 2,
                'skill_level' => 'Practitioner',
                'job_roles' => json_encode([
                    'Security Analyst',
                    'Penetration Tester',
                    'Incident Responder',
                    'Threat Hunter',
                    'Systems Administrator',
                ]),
                'style' => json_encode(['color' => 'orange', 'icon' => '🛡️']),
                'max_bloom_level' => 4,
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Professional',
                'code' => 'L4',
                'description' => 'Managerial/strategic role, leading teams, or designing complex solutions. Requires specialized knowledge.',
                'min_experience' => 3,
                'skill_level' => 'Manager',
                'job_roles' => json_encode([
                    'Security Manager',
                    'Cybersecurity Project Manager',
                    'Senior Analyst',
                    'IT Risk Manager',
                    'BC/DR Coordinator',
                ]),
                'style' => json_encode(['color' => 'purple', 'icon' => '🏗️']),
                'max_bloom_level' => 5,
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Expert',
                'code' => 'L5',
                'description' => 'Possesses deep expertise, drives architectural decisions, sets strategic direction, or provides highly specialized technical leadership.',
                'min_experience' => 5,
                'skill_level' => 'Strategist / Leader',
                'job_roles' => json_encode([
                    'Chief Information Security Officer',
                    'Security VP',
                    'Chief Security Officer',
                    'Security Architect',
                    'Principal Security Engineer',
                    'Security Director',
                    'GRC Leader',
                    'Incident Commander',
                ]),
                'style' => json_encode(['color' => 'red', 'icon' => '🧩']),
                'max_bloom_level' => 6,
                'sort_order' => 5,
                'is_active' => true,
            ],
        ]);
    }
}
