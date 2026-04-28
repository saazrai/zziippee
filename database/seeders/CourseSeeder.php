<?php

namespace Database\Seeders;

use App\Models\CourseLevel;
use App\Models\Vendor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        $vendorCodes = [
            'ISC2' => Vendor::where('code', 'ISC2')->value('id'),
            'COMPTIA' => Vendor::where('code', 'COMPTIA')->value('id'),
            'ISACA' => Vendor::where('code', 'ISACA')->value('id'),
            'ECCOUN' => Vendor::where('code', 'ECCOUN')->value('id'),
        ];

        // Map skill levels to course_level_id
        $skillLevelIds = CourseLevel::query()
            ->select('id', 'skill_level')
            ->get()
            ->keyBy('skill_level')
            ->mapWithKeys(function ($level) {
                return [$level->skill_level => $level->id];
            })
            ->all();

        $courseLevelMap = [
            'Beginner' => $skillLevelIds['Beginner'],
            'Associate' => $skillLevelIds['Associate'],
            'Practitioner' => $skillLevelIds['Practitioner'],
            'Manager' => $skillLevelIds['Manager'],
            'Strategist / Leader' => $skillLevelIds['Strategist / Leader'],
        ];

        $courses = [
            // ISC2 courses
            [
                'vendor_id' => $vendorCodes['ISC2'],
                'name' => 'Certified Information Systems Security Professional',
                'slug' => 'certified-information-systems-security-professional',
                'code' => 'CISSP (2024)',
                'description' => 'Industry-leading certification for senior-level information security professionals',
                'course_level_id' => $courseLevelMap['Manager'],
                'exam_duration_minutes' => 180,
                'passing_score' => 700,
                'total_questions' => 125,
                'is_active' => true,
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'vendor_id' => $vendorCodes['ISC2'],
                'name' => 'Certified Cloud Security Professional',
                'slug' => 'certified-cloud-security-professional',
                'code' => 'CCSP (2022)',
                'description' => 'Cloud security expert certification',
                'course_level_id' => $courseLevelMap['Manager'],
                'exam_duration_minutes' => 180,
                'passing_score' => 700,
                'total_questions' => 125,
                'is_active' => true,
                'sort_order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'vendor_id' => $vendorCodes['ISC2'],
                'name' => 'Systems Security Certified Practitioner',
                'slug' => 'systems-security-certified-practitioner',
                'code' => 'SSCP',
                'description' => 'Technical security professional certification',
                'course_level_id' => $courseLevelMap['Practitioner'],
                'exam_duration_minutes' => 180,
                'passing_score' => 700,
                'total_questions' => 125,
                'is_active' => true,
                'sort_order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // CompTIA courses
            [
                'vendor_id' => $vendorCodes['COMPTIA'],
                'name' => 'CompTIA Security+',
                'slug' => 'comptia-security',
                'code' => 'SY0-701',
                'description' => 'Foundational cybersecurity certification',
                'course_level_id' => $courseLevelMap['Associate'],
                'exam_duration_minutes' => 90,
                'passing_score' => 750,
                'total_questions' => 90,
                'is_active' => true,
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'vendor_id' => $vendorCodes['COMPTIA'],
                'name' => 'CompTIA CySA+',
                'slug' => 'comptia-cysa',
                'code' => 'CS0-003',
                'description' => 'Cybersecurity Analyst certification',
                'course_level_id' => $courseLevelMap['Practitioner'],
                'exam_duration_minutes' => 165,
                'passing_score' => 750,
                'total_questions' => 85,
                'is_active' => true,
                'sort_order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'vendor_id' => $vendorCodes['COMPTIA'],
                'name' => 'CompTIA CASP+',
                'slug' => 'comptia-casp',
                'code' => 'CAS-004',
                'description' => 'Advanced-level cybersecurity practitioner certification',
                'course_level_id' => $courseLevelMap['Strategist / Leader'],
                'exam_duration_minutes' => 165,
                'passing_score' => 750,
                'total_questions' => 90,
                'is_active' => true,
                'sort_order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'vendor_id' => $vendorCodes['COMPTIA'],
                'name' => 'CompTIA PenTest+',
                'slug' => 'comptia-pentest',
                'code' => 'PT0-002',
                'description' => 'Hands-on penetration testing certification',
                'course_level_id' => $courseLevelMap['Practitioner'],
                'exam_duration_minutes' => 165,
                'passing_score' => 750,
                'total_questions' => 85,
                'is_active' => true,
                'sort_order' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // ISACA courses
            [
                'vendor_id' => $vendorCodes['ISACA'],
                'name' => 'Certified Information Security Manager',
                'slug' => 'certified-information-security-manager',
                'code' => 'CISM',
                'description' => 'Information security management certification',
                'course_level_id' => $courseLevelMap['Manager'],
                'exam_duration_minutes' => 240,
                'passing_score' => 450,
                'total_questions' => 150,
                'is_active' => true,
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'vendor_id' => $vendorCodes['ISACA'],
                'name' => 'Certified Information Systems Auditor',
                'slug' => 'certified-information-systems-auditor',
                'code' => 'CISA',
                'description' => 'Information systems auditing certification',
                'course_level_id' => $courseLevelMap['Manager'],
                'exam_duration_minutes' => 240,
                'passing_score' => 450,
                'total_questions' => 150,
                'is_active' => true,
                'sort_order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'vendor_id' => $vendorCodes['ISACA'],
                'name' => 'Certified in Risk and Information Systems Control',
                'slug' => 'certified-in-risk-and-information-systems-control',
                'code' => 'CRISC',
                'description' => 'IT risk management certification',
                'course_level_id' => $courseLevelMap['Manager'],
                'exam_duration_minutes' => 240,
                'passing_score' => 450,
                'total_questions' => 150,
                'is_active' => true,
                'sort_order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // EC-Council courses
            [
                'vendor_id' => $vendorCodes['ECCOUN'],
                'name' => 'Certified Ethical Hacker',
                'slug' => 'certified-ethical-hacker',
                'code' => '312-50',
                'description' => 'Ethical hacking and penetration testing certification',
                'course_level_id' => $courseLevelMap['Manager'],
                'exam_duration_minutes' => 240,
                'passing_score' => 70,
                'total_questions' => 125,
                'is_active' => true,
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('courses')->insert($courses);
    }
}
