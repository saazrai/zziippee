<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DomainsSeeder extends Seeder
{
    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        // Get the PenTest+ course
        $pentestCourse = Course::where('code', 'PENTEST')->first();

        if (! $pentestCourse) {
            $this->command->error('PenTest+ course not found. Run CourseSeeder first.');

            return;
        }

        // CompTIA PenTest+ PT0-003 Exam Objectives Domains
        $domains = [
            [
                'course_id' => $pentestCourse->id,
                'name' => 'Attacks and Vulnerabilities',
                'slug' => 'attacks-and-vulnerabilities',
                'description' => 'Identify and analyze various types of attacks, vulnerabilities, and threat actor techniques. Understand network attacks, application attacks, cloud/web attacks, social engineering, malware, and physical security threats.',
                'weight_percentage' => 30,
                'number' => 1,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'course_id' => $pentestCourse->id,
                'name' => 'Tools and Techniques',
                'slug' => 'tools-and-techniques',
                'description' => 'Utilize command-line tools, scripting, OSINT, vulnerability scanners, proxy tools, password cracking tools, and other techniques for effective penetration testing.',
                'weight_percentage' => 25,
                'number' => 2,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'course_id' => $pentestCourse->id,
                'name' => 'Reporting and Communication',
                'slug' => 'reporting-and-communication',
                'description' => 'Create various types of security reports, communicate findings to stakeholders, handle evidence properly, and ensure compliance with legal and regulatory requirements.',
                'weight_percentage' => 15,
                'number' => 3,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'course_id' => $pentestCourse->id,
                'name' => 'Vulnerability Management',
                'slug' => 'vulnerability-management',
                'description' => 'Manage vulnerability scanning, triage findings, reduce false positives, and verify remediation efforts.',
                'weight_percentage' => 10,
                'number' => 4,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'course_id' => $pentestCourse->id,
                'name' => 'Legal and Compliance',
                'slug' => 'legal-and-compliance',
                'description' => 'Understand privacy laws, regulations, industry standards, and organizational policies relevant to penetration testing.',
                'weight_percentage' => 10,
                'number' => 5,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'course_id' => $pentestCourse->id,
                'name' => 'Penetration Testing Process',
                'slug' => 'penetration-testing-process',
                'description' => 'Execute the penetration testing process including planning, reconnaissance, exploitation, post-exploitation, and reporting.',
                'weight_percentage' => 10,
                'number' => 6,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('domains')->insert($domains);
    }
}
