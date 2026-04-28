<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DomainSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courseCodes = [
            'CISSP' => Course::where('code', 'CISSP (2024)')->value('id')
                ?? Course::where('code', 'CISSP')->value('id'),
            'CCSP' => Course::where('code', 'CCSP (2022)')->value('id')
                ?? Course::where('code', 'CCSP')->value('id'),
            'SSCP' => Course::where('code', 'SSCP')->value('id'),
            'CC' => Course::where('code', 'CC')->value('id'),
            'SECPLUS' => Course::where('code', 'SY0-701')->value('id')
                ?? Course::where('code', 'SECPLUS')->value('id'),
            'CYSA' => Course::where('code', 'CS0-003')->value('id')
                ?? Course::where('code', 'CYSA')->value('id'),
            'CASP' => Course::where('code', 'CAS-004')->value('id')
                ?? Course::where('code', 'CASP')->value('id'),
            'PENTEST' => Course::where('code', 'PT0-002')->value('id')
                ?? Course::where('code', 'PENTEST')->value('id'),
            'NETPLUS' => Course::where('code', 'NETPLUS')->value('id'),
            'CISM' => Course::where('code', 'CISM')->value('id'),
            'CISA' => Course::where('code', 'CISA')->value('id'),
            'CRISC' => Course::where('code', 'CRISC')->value('id'),
            'CGEIT' => Course::where('code', 'CGEIT')->value('id'),
            'CDPSE' => Course::where('code', 'CDPSE')->value('id'),
            'CEH' => Course::where('code', '312-50')->value('id')
                ?? Course::where('code', 'CEH')->value('id'),
            'CHFI' => Course::where('code', 'CHFI')->value('id'),
        ];

        $domains = [];

        // CISSP domains
        $domains[] = ['course_id' => $courseCodes['CISSP'], 'name' => 'Security and Risk Management', 'slug' => 'security-and-risk-management', 'weight_percentage' => 16, 'number' => 1, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['CISSP'], 'name' => 'Asset Security', 'slug' => 'asset-security', 'weight_percentage' => 10, 'number' => 2, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['CISSP'], 'name' => 'Security Architecture and Engineering', 'slug' => 'security-architecture-and-engineering', 'weight_percentage' => 13, 'number' => 3, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['CISSP'], 'name' => 'Communication and Network Security', 'slug' => 'communication-and-network-security', 'weight_percentage' => 13, 'number' => 4, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['CISSP'], 'name' => 'Identity and Access Management', 'slug' => 'identity-and-access-management', 'weight_percentage' => 13, 'number' => 5, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['CISSP'], 'name' => 'Security Assessment and Testing', 'slug' => 'security-assessment-and-testing', 'weight_percentage' => 12, 'number' => 6, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['CISSP'], 'name' => 'Security Operations', 'slug' => 'security-operations', 'weight_percentage' => 13, 'number' => 7, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['CISSP'], 'name' => 'Software Development Security', 'slug' => 'software-development-security', 'weight_percentage' => 10, 'number' => 8, 'created_at' => now(), 'updated_at' => now()];

        // CCSP domains
        $domains[] = ['course_id' => $courseCodes['CCSP'], 'name' => 'Cloud Concepts, Architecture and Design', 'slug' => 'cloud-concepts-architecture-and-design', 'weight_percentage' => 17, 'number' => 1, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['CCSP'], 'name' => 'Cloud Data Security', 'slug' => 'cloud-data-security', 'weight_percentage' => 20, 'number' => 2, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['CCSP'], 'name' => 'Cloud Platform and Infrastructure Security', 'slug' => 'cloud-platform-and-infrastructure-security', 'weight_percentage' => 17, 'number' => 3, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['CCSP'], 'name' => 'Cloud Application Security', 'slug' => 'cloud-application-security', 'weight_percentage' => 17, 'number' => 4, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['CCSP'], 'name' => 'Cloud Security Operations', 'slug' => 'cloud-security-operations', 'weight_percentage' => 16, 'number' => 5, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['CCSP'], 'name' => 'Legal, Risk and Compliance', 'slug' => 'legal-risk-and-compliance', 'weight_percentage' => 13, 'number' => 6, 'created_at' => now(), 'updated_at' => now()];

        // SSCP domains
        $domains[] = ['course_id' => $courseCodes['SSCP'], 'name' => 'Security Operations and Administration', 'slug' => 'security-operations-and-administration', 'weight_percentage' => 16, 'number' => 1, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['SSCP'], 'name' => 'Access Controls', 'slug' => 'access-controls', 'weight_percentage' => 15, 'number' => 2, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['SSCP'], 'name' => 'Risk Identification, Monitoring and Analysis', 'slug' => 'risk-identification-monitoring-and-analysis', 'weight_percentage' => 15, 'number' => 3, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['SSCP'], 'name' => 'Incident Response and Recovery', 'slug' => 'incident-response-and-recovery', 'weight_percentage' => 13, 'number' => 4, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['SSCP'], 'name' => 'Cryptography', 'slug' => 'cryptography', 'weight_percentage' => 10, 'number' => 5, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['SSCP'], 'name' => 'Network and Communications Security', 'slug' => 'network-and-communications-security', 'weight_percentage' => 16, 'number' => 6, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['SSCP'], 'name' => 'Systems and Application Security', 'slug' => 'systems-and-application-security', 'weight_percentage' => 15, 'number' => 7, 'created_at' => now(), 'updated_at' => now()];

        // CC domains
        $domains[] = ['course_id' => $courseCodes['CC'], 'name' => 'Security Principles', 'slug' => 'security-principles', 'weight_percentage' => 26, 'number' => 1, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['CC'], 'name' => 'Business Continuity, Disaster Recovery and Incident Response', 'slug' => 'business-continuity-disaster-recovery-and-incident-response', 'weight_percentage' => 10, 'number' => 2, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['CC'], 'name' => 'Access Controls', 'slug' => 'access-controls', 'weight_percentage' => 22, 'number' => 3, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['CC'], 'name' => 'Network Security', 'slug' => 'network-security', 'weight_percentage' => 24, 'number' => 4, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['CC'], 'name' => 'Security Operations', 'slug' => 'security-operations', 'weight_percentage' => 18, 'number' => 5, 'created_at' => now(), 'updated_at' => now()];

        // Security+ domains
        $domains[] = ['course_id' => $courseCodes['SECPLUS'], 'name' => 'General Security Concepts', 'slug' => 'general-security-concepts', 'weight_percentage' => 12, 'number' => 1, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['SECPLUS'], 'name' => 'Threats, Vulnerabilities, and Mitigations', 'slug' => 'threats-vulnerabilities-and-mitigations', 'weight_percentage' => 22, 'number' => 2, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['SECPLUS'], 'name' => 'Security Architecture', 'slug' => 'security-architecture', 'weight_percentage' => 18, 'number' => 3, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['SECPLUS'], 'name' => 'Security Operations', 'slug' => 'security-operations', 'weight_percentage' => 28, 'number' => 4, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['SECPLUS'], 'name' => 'Security Program Management and Oversight', 'slug' => 'security-program-management-and-oversight', 'weight_percentage' => 20, 'number' => 5, 'created_at' => now(), 'updated_at' => now()];

        // CySA+ domains
        $domains[] = ['course_id' => $courseCodes['CYSA'], 'name' => 'Security Operations', 'slug' => 'security-operations', 'weight_percentage' => 33, 'number' => 1, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['CYSA'], 'name' => 'Vulnerability Management', 'slug' => 'vulnerability-management', 'weight_percentage' => 30, 'number' => 2, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['CYSA'], 'name' => 'Incident Response and Management', 'slug' => 'incident-response-and-management', 'weight_percentage' => 22, 'number' => 3, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['CYSA'], 'name' => 'Reporting and Communication', 'slug' => 'reporting-and-communication', 'weight_percentage' => 15, 'number' => 4, 'created_at' => now(), 'updated_at' => now()];

        // CASP+ domains
        $domains[] = ['course_id' => $courseCodes['CASP'], 'name' => 'Security Architecture', 'slug' => 'security-architecture', 'weight_percentage' => 29, 'number' => 1, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['CASP'], 'name' => 'Security Operations', 'slug' => 'security-operations', 'weight_percentage' => 30, 'number' => 2, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['CASP'], 'name' => 'Security Engineering and Cryptography', 'slug' => 'security-engineering-and-cryptography', 'weight_percentage' => 26, 'number' => 3, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['CASP'], 'name' => 'Governance, Risk, and Compliance', 'slug' => 'governance-risk-and-compliance', 'weight_percentage' => 15, 'number' => 4, 'created_at' => now(), 'updated_at' => now()];

        // PenTest+ domains
        $domains[] = ['course_id' => $courseCodes['PENTEST'], 'name' => 'Planning and Scoping', 'slug' => 'planning-and-scoping', 'weight_percentage' => 14, 'number' => 1, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['PENTEST'], 'name' => 'Information Gathering and Vulnerability Scanning', 'slug' => 'information-gathering-and-vulnerability-scanning', 'weight_percentage' => 22, 'number' => 2, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['PENTEST'], 'name' => 'Attacks and Exploits', 'slug' => 'attacks-and-exploits', 'weight_percentage' => 30, 'number' => 3, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['PENTEST'], 'name' => 'Reporting and Communication', 'slug' => 'reporting-and-communication', 'weight_percentage' => 18, 'number' => 4, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['PENTEST'], 'name' => 'Tools and Code Analysis', 'slug' => 'tools-and-code-analysis', 'weight_percentage' => 16, 'number' => 5, 'created_at' => now(), 'updated_at' => now()];

        // Network+ domains
        $domains[] = ['course_id' => $courseCodes['NETPLUS'], 'name' => 'Networking Concepts', 'slug' => 'networking-concepts', 'weight_percentage' => 23, 'number' => 1, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['NETPLUS'], 'name' => 'Network Implementation', 'slug' => 'network-implementation', 'weight_percentage' => 20, 'number' => 2, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['NETPLUS'], 'name' => 'Network Operations', 'slug' => 'network-operations', 'weight_percentage' => 17, 'number' => 3, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['NETPLUS'], 'name' => 'Network Security', 'slug' => 'network-security', 'weight_percentage' => 20, 'number' => 4, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['NETPLUS'], 'name' => 'Network Troubleshooting', 'slug' => 'network-troubleshooting', 'weight_percentage' => 20, 'number' => 5, 'created_at' => now(), 'updated_at' => now()];

        // CISM domains
        $domains[] = ['course_id' => $courseCodes['CISM'], 'name' => 'Information Security Governance', 'slug' => 'information-security-governance', 'weight_percentage' => 17, 'number' => 1, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['CISM'], 'name' => 'Information Security Risk Management', 'slug' => 'information-security-risk-management', 'weight_percentage' => 20, 'number' => 2, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['CISM'], 'name' => 'Information Security Program', 'slug' => 'information-security-program', 'weight_percentage' => 33, 'number' => 3, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['CISM'], 'name' => 'Incident Management', 'slug' => 'incident-management', 'weight_percentage' => 30, 'number' => 4, 'created_at' => now(), 'updated_at' => now()];

        // CISA domains
        $domains[] = ['course_id' => $courseCodes['CISA'], 'name' => 'Information System Auditing Process', 'slug' => 'information-system-auditing-process', 'weight_percentage' => 21, 'number' => 1, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['CISA'], 'name' => 'Governance and Management of IT', 'slug' => 'governance-and-management-of-it', 'weight_percentage' => 17, 'number' => 2, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['CISA'], 'name' => 'Information Systems Acquisition, Development and Implementation', 'slug' => 'information-systems-acquisition-development-and-implementation', 'weight_percentage' => 12, 'number' => 3, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['CISA'], 'name' => 'Information Systems Operations and Business Resilience', 'slug' => 'information-systems-operations-and-business-resilience', 'weight_percentage' => 23, 'number' => 4, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['CISA'], 'name' => 'Protection of Information Assets', 'slug' => 'protection-of-information-assets', 'weight_percentage' => 27, 'number' => 5, 'created_at' => now(), 'updated_at' => now()];

        // CRISC domains
        $domains[] = ['course_id' => $courseCodes['CRISC'], 'name' => 'Organizational Governance', 'slug' => 'organizational-governance', 'weight_percentage' => 26, 'number' => 1, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['CRISC'], 'name' => 'IT Risk Assessment', 'slug' => 'it-risk-assessment', 'weight_percentage' => 20, 'number' => 2, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['CRISC'], 'name' => 'Risk Response and Reporting', 'slug' => 'risk-response-and-reporting', 'weight_percentage' => 32, 'number' => 3, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['CRISC'], 'name' => 'Information Technology and Security', 'slug' => 'information-technology-and-security', 'weight_percentage' => 22, 'number' => 4, 'created_at' => now(), 'updated_at' => now()];

        // CGEIT domains
        $domains[] = ['course_id' => $courseCodes['CGEIT'], 'name' => 'Governance of Enterprise IT', 'slug' => 'governance-of-enterprise-it', 'weight_percentage' => 40, 'number' => 1, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['CGEIT'], 'name' => 'IT Resources', 'slug' => 'it-resources', 'weight_percentage' => 15, 'number' => 2, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['CGEIT'], 'name' => 'Benefits Realization', 'slug' => 'benefits-realization', 'weight_percentage' => 26, 'number' => 3, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['CGEIT'], 'name' => 'Risk Optimization', 'slug' => 'risk-optimization', 'weight_percentage' => 10, 'number' => 4, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['CGEIT'], 'name' => 'Resource Optimization', 'slug' => 'resource-optimization', 'weight_percentage' => 9, 'number' => 5, 'created_at' => now(), 'updated_at' => now()];

        // CDPSE domains
        $domains[] = ['course_id' => $courseCodes['CDPSE'], 'name' => 'Privacy Governance', 'slug' => 'privacy-governance', 'weight_percentage' => 34, 'number' => 1, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['CDPSE'], 'name' => 'Privacy Architecture', 'slug' => 'privacy-architecture', 'weight_percentage' => 36, 'number' => 2, 'created_at' => now(), 'updated_at' => now()];
        $domains[] = ['course_id' => $courseCodes['CDPSE'], 'name' => 'Data Lifecycle', 'slug' => 'data-lifecycle', 'weight_percentage' => 30, 'number' => 3, 'created_at' => now(), 'updated_at' => now()];

        // CEH domains
        for ($i = 1; $i <= 20; $i++) {
            $domainNames = [
                1 => 'Introduction to Ethical Hacking',
                2 => 'Footprinting and Reconnaissance',
                3 => 'Scanning Networks',
                4 => 'Enumeration',
                5 => 'Vulnerability Analysis',
                6 => 'System Hacking',
                7 => 'Malware Threats',
                8 => 'Sniffing',
                9 => 'Social Engineering',
                10 => 'Denial-of-Service',
                11 => 'Session Hijacking',
                12 => 'Evading IDS, Firewalls and Honeypots',
                13 => 'Hacking Web Servers',
                14 => 'Hacking Web Applications',
                15 => 'SQL Injection',
                16 => 'Hacking Wireless Networks',
                17 => 'Hacking Mobile Platforms',
                18 => 'IoT and OT Hacking',
                19 => 'Cloud Computing',
                20 => 'Cryptography',
            ];
            $weight = ($i <= 20) ? 6 : (($i <= 18) ? 6 : 3);
            if ($i >= 19) {
                $weight = 3;
            }
            $domains[] = ['course_id' => $courseCodes['CEH'], 'name' => $domainNames[$i], 'slug' => str()->slug($domainNames[$i]), 'weight_percentage' => $weight, 'number' => $i, 'created_at' => now(), 'updated_at' => now()];
        }

        // CHFI domains
        $chfiNames = [
            1 => 'Computer Forensics in Today\'s World',
            2 => 'Computer Forensics Investigation Process',
            3 => 'Understanding Hard Disks and File Systems',
            4 => 'Data Acquisition and Duplication',
            5 => 'Defeating Anti-Forensics Techniques',
            6 => 'Windows Forensics',
            7 => 'Linux and Mac Forensics',
            8 => 'Network Forensics',
            9 => 'Malware Forensics',
            10 => 'Dark Web and Cloud Forensics',
        ];
        for ($i = 1; $i <= 10; $i++) {
            $weight = ($i <= 8) ? 10 : 5;
            $domains[] = ['course_id' => $courseCodes['CHFI'], 'name' => $chfiNames[$i], 'slug' => str()->slug($chfiNames[$i]), 'weight_percentage' => $weight, 'number' => $i, 'created_at' => now(), 'updated_at' => now()];
        }

        // Filter out domains with null course_id (courses that don't exist yet)
        $domains = array_filter($domains, function ($domain) {
            return $domain['course_id'] !== null;
        });

        DB::table('domains')->insert($domains);
    }
}
