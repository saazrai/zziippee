<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TopicSeeder extends Seeder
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
            'SECPLUS' => Course::where('code', 'SY0-701')->value('id')
                ?? Course::where('code', 'SECPLUS')->value('id'),
            'CYSA' => Course::where('code', 'CS0-003')->value('id')
                ?? Course::where('code', 'CYSA')->value('id'),
            'CASP' => Course::where('code', 'CAS-004')->value('id')
                ?? Course::where('code', 'CASP')->value('id'),
            'PENTEST' => Course::where('code', 'PT0-002')->value('id')
                ?? Course::where('code', 'PENTEST')->value('id'),
            'CISM' => Course::where('code', 'CISM')->value('id'),
            'CISA' => Course::where('code', 'CISA')->value('id'),
            'CRISC' => Course::where('code', 'CRISC')->value('id'),
            'CEH' => Course::where('code', '312-50')->value('id')
                ?? Course::where('code', 'CEH')->value('id'),
        ];

        $topics = [];

        // CISSP - Security and Risk Management topics
        $srmDomainId = DB::table('domains')->where('course_id', $courseCodes['CISSP'])->where('slug', 'security-and-risk-management')->value('id');
        if ($srmDomainId) {
            $topics[] = ['domain_id' => $srmDomainId, 'name' => 'Security governance principles', 'slug' => 'security-governance-principles', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $srmDomainId, 'name' => 'Compliance and legal requirements', 'slug' => 'compliance-and-legal-requirements', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $srmDomainId, 'name' => 'Professional ethics and code of conduct', 'slug' => 'professional-ethics-and-code-of-conduct', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $srmDomainId, 'name' => 'Risk management concepts and frameworks', 'slug' => 'risk-management-concepts-and-frameworks', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $srmDomainId, 'name' => 'Threat modelling methodologies', 'slug' => 'threat-modelling-methodologies', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $srmDomainId, 'name' => 'Business continuity planning', 'slug' => 'business-continuity-planning', 'created_at' => now(), 'updated_at' => now()];
        }

        // CISSP - Asset Security topics
        $asDomainId = DB::table('domains')->where('course_id', $courseCodes['CISSP'])->where('slug', 'asset-security')->value('id');
        if ($asDomainId) {
            $topics[] = ['domain_id' => $asDomainId, 'name' => 'Data classification and ownership', 'slug' => 'data-classification-and-ownership', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $asDomainId, 'name' => 'Data retention and destruction policies', 'slug' => 'data-retention-and-destruction-policies', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $asDomainId, 'name' => 'Privacy protection requirements', 'slug' => 'privacy-protection-requirements', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $asDomainId, 'name' => 'Asset handling requirements', 'slug' => 'asset-handling-requirements', 'created_at' => now(), 'updated_at' => now()];
        }

        // CISSP - Security Architecture and Engineering topics
        $saeDomainId = DB::table('domains')->where('course_id', $courseCodes['CISSP'])->where('slug', 'security-architecture-and-engineering')->value('id');
        if ($saeDomainId) {
            $topics[] = ['domain_id' => $saeDomainId, 'name' => 'Security models and frameworks', 'slug' => 'security-models-and-frameworks', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $saeDomainId, 'name' => 'Cryptography principles and algorithms', 'slug' => 'cryptography-principles-and-algorithms', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $saeDomainId, 'name' => 'Physical security controls', 'slug' => 'physical-security-controls', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $saeDomainId, 'name' => 'Secure design principles', 'slug' => 'secure-design-principles', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $saeDomainId, 'name' => 'Vulnerabilities in web and mobile systems', 'slug' => 'vulnerabilities-in-web-and-mobile-systems', 'created_at' => now(), 'updated_at' => now()];
        }

        // CISSP - Communication and Network Security topics
        $cnsDomainId = DB::table('domains')->where('course_id', $courseCodes['CISSP'])->where('slug', 'communication-and-network-security')->value('id');
        if ($cnsDomainId) {
            $topics[] = ['domain_id' => $cnsDomainId, 'name' => 'Network protocols and architecture', 'slug' => 'network-protocols-and-architecture', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $cnsDomainId, 'name' => 'Secure network components', 'slug' => 'secure-network-components', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $cnsDomainId, 'name' => 'Wireless network security', 'slug' => 'wireless-network-security', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $cnsDomainId, 'name' => 'Secure communication channels', 'slug' => 'secure-communication-channels', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $cnsDomainId, 'name' => 'Network attacks and countermeasures', 'slug' => 'network-attacks-and-countermeasures', 'created_at' => now(), 'updated_at' => now()];
        }

        // CISSP - Identity and Access Management topics
        $iamDomainId = DB::table('domains')->where('course_id', $courseCodes['CISSP'])->where('slug', 'identity-and-access-management')->value('id');
        if ($iamDomainId) {
            $topics[] = ['domain_id' => $iamDomainId, 'name' => 'Identification, authentication and authorisation', 'slug' => 'identification-authentication-and-authorisation', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $iamDomainId, 'name' => 'Identity management implementation', 'slug' => 'identity-management-implementation', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $iamDomainId, 'name' => 'Access control attacks and mitigations', 'slug' => 'access-control-attacks-and-mitigations', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $iamDomainId, 'name' => 'Identity federation and SSO', 'slug' => 'identity-federation-and-sso', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $iamDomainId, 'name' => 'Privileged access management', 'slug' => 'privileged-access-management', 'created_at' => now(), 'updated_at' => now()];
        }

        // CISSP - Security Assessment and Testing topics
        $satDomainId = DB::table('domains')->where('course_id', $courseCodes['CISSP'])->where('slug', 'security-assessment-and-testing')->value('id');
        if ($satDomainId) {
            $topics[] = ['domain_id' => $satDomainId, 'name' => 'Assessment and test strategies', 'slug' => 'assessment-and-test-strategies', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $satDomainId, 'name' => 'Security control testing techniques', 'slug' => 'security-control-testing-techniques', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $satDomainId, 'name' => 'Vulnerability assessment and penetration testing', 'slug' => 'vulnerability-assessment-and-penetration-testing', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $satDomainId, 'name' => 'Log reviews and security audits', 'slug' => 'log-reviews-and-security-audits', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $satDomainId, 'name' => 'Software testing', 'slug' => 'software-testing', 'created_at' => now(), 'updated_at' => now()];
        }

        // CISSP - Security Operations topics
        $soDomainId = DB::table('domains')->where('course_id', $courseCodes['CISSP'])->where('slug', 'security-operations')->value('id');
        if ($soDomainId) {
            $topics[] = ['domain_id' => $soDomainId, 'name' => 'Investigations and forensics', 'slug' => 'investigations-and-forensics', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $soDomainId, 'name' => 'Incident response and management', 'slug' => 'incident-response-and-management', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $soDomainId, 'name' => 'Disaster recovery and business continuity', 'slug' => 'disaster-recovery-and-business-continuity', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $soDomainId, 'name' => 'Personnel security controls', 'slug' => 'personnel-security-controls', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $soDomainId, 'name' => 'Physical and environmental security', 'slug' => 'physical-and-environmental-security', 'created_at' => now(), 'updated_at' => now()];
        }

        // CISSP - Software Development Security topics
        $sdDomainId = DB::table('domains')->where('course_id', $courseCodes['CISSP'])->where('slug', 'software-development-security')->value('id');
        if ($sdDomainId) {
            $topics[] = ['domain_id' => $sdDomainId, 'name' => 'SDLC and DevSecOps', 'slug' => 'sdlc-and-devsecops', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $sdDomainId, 'name' => 'Application security controls', 'slug' => 'application-security-controls', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $sdDomainId, 'name' => 'Secure coding guidelines', 'slug' => 'secure-coding-guidelines', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $sdDomainId, 'name' => 'Database security', 'slug' => 'database-security', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $sdDomainId, 'name' => 'Assessing software security effectiveness', 'slug' => 'assessing-software-security-effectiveness', 'created_at' => now(), 'updated_at' => now()];
        }

        // Security+ - General Security Concepts topics
        $gscDomainId = DB::table('domains')->where('course_id', $courseCodes['SECPLUS'])->where('slug', 'general-security-concepts')->value('id');
        if ($gscDomainId) {
            $topics[] = ['domain_id' => $gscDomainId, 'name' => 'Security controls categories and types', 'slug' => 'security-controls-categories-and-types', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $gscDomainId, 'name' => 'Basic cryptography concepts', 'slug' => 'basic-cryptography-concepts', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $gscDomainId, 'name' => 'Public Key Infrastructure', 'slug' => 'public-key-infrastructure', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $gscDomainId, 'name' => 'Authentication protocols', 'slug' => 'authentication-protocols', 'created_at' => now(), 'updated_at' => now()];
        }

        // Security+ - Threats, Vulnerabilities, and Mitigations topics
        $tvDomainId = DB::table('domains')->where('course_id', $courseCodes['SECPLUS'])->where('slug', 'threats-vulnerabilities-and-mitigations')->value('id');
        if ($tvDomainId) {
            $topics[] = ['domain_id' => $tvDomainId, 'name' => 'Malware types and indicators', 'slug' => 'malware-types-and-indicators', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $tvDomainId, 'name' => 'Social engineering techniques', 'slug' => 'social-engineering-techniques', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $tvDomainId, 'name' => 'Application and cloud vulnerabilities', 'slug' => 'application-and-cloud-vulnerabilities', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $tvDomainId, 'name' => 'Threat intelligence sources', 'slug' => 'threat-intelligence-sources', 'created_at' => now(), 'updated_at' => now()];
        }

        // Security+ - Security Architecture topics
        $saDomainId = DB::table('domains')->where('course_id', $courseCodes['SECPLUS'])->where('slug', 'security-architecture')->value('id');
        if ($saDomainId) {
            $topics[] = ['domain_id' => $saDomainId, 'name' => 'Enterprise security architecture', 'slug' => 'enterprise-security-architecture', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $saDomainId, 'name' => 'Infrastructure and cloud security design', 'slug' => 'infrastructure-and-cloud-security-design', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $saDomainId, 'name' => 'Network segmentation and zero trust', 'slug' => 'network-segmentation-and-zero-trust', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $saDomainId, 'name' => 'Resilience and recovery design', 'slug' => 'resilience-and-recovery-design', 'created_at' => now(), 'updated_at' => now()];
        }

        // Security+ - Security Operations topics
        $soSecDomainId = DB::table('domains')->where('course_id', $courseCodes['SECPLUS'])->where('slug', 'security-operations')->value('id');
        if ($soSecDomainId) {
            $topics[] = ['domain_id' => $soSecDomainId, 'name' => 'Identity and access management operations', 'slug' => 'identity-and-access-management-operations', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $soSecDomainId, 'name' => 'Alert and monitoring tools', 'slug' => 'alert-and-monitoring-tools', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $soSecDomainId, 'name' => 'Incident response procedures', 'slug' => 'incident-response-procedures', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $soSecDomainId, 'name' => 'Digital forensics techniques', 'slug' => 'digital-forensics-techniques', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $soSecDomainId, 'name' => 'Endpoint and application hardening', 'slug' => 'endpoint-and-application-hardening', 'created_at' => now(), 'updated_at' => now()];
        }

        // Security+ - Security Program Management and Oversight topics
        $spmDomainId = DB::table('domains')->where('course_id', $courseCodes['SECPLUS'])->where('slug', 'security-program-management-and-oversight')->value('id');
        if ($spmDomainId) {
            $topics[] = ['domain_id' => $spmDomainId, 'name' => 'Risk management processes', 'slug' => 'risk-management-processes', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $spmDomainId, 'name' => 'Compliance and privacy regulations', 'slug' => 'compliance-and-privacy-regulations', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $spmDomainId, 'name' => 'Data governance concepts', 'slug' => 'data-governance-concepts', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $spmDomainId, 'name' => 'Security awareness and training', 'slug' => 'security-awareness-and-training', 'created_at' => now(), 'updated_at' => now()];
        }

        // CISM - Information Security Governance topics
        $iscgDomainId = DB::table('domains')->where('course_id', $courseCodes['CISM'])->where('slug', 'information-security-governance')->value('id');
        if ($iscgDomainId) {
            $topics[] = ['domain_id' => $iscgDomainId, 'name' => 'Security strategy development and alignment', 'slug' => 'security-strategy-development-and-alignment', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $iscgDomainId, 'name' => 'Governance frameworks', 'slug' => 'governance-frameworks', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $iscgDomainId, 'name' => 'Roles and responsibilities', 'slug' => 'roles-and-responsibilities', 'created_at' => now(), 'updated_at' => now()];
        }

        // CISM - Information Security Risk Management topics
        $isrmDomainId = DB::table('domains')->where('course_id', $courseCodes['CISM'])->where('slug', 'information-security-risk-management')->value('id');
        if ($isrmDomainId) {
            $topics[] = ['domain_id' => $isrmDomainId, 'name' => 'Risk assessment methodologies', 'slug' => 'risk-assessment-methodologies', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $isrmDomainId, 'name' => 'Risk treatment options', 'slug' => 'risk-treatment-options', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $isrmDomainId, 'name' => 'Third-party risk management', 'slug' => 'third-party-risk-management', 'created_at' => now(), 'updated_at' => now()];
        }

        // CISM - Information Security Program topics
        $ispDomainId = DB::table('domains')->where('course_id', $courseCodes['CISM'])->where('slug', 'information-security-program')->value('id');
        if ($ispDomainId) {
            $topics[] = ['domain_id' => $ispDomainId, 'name' => 'Program resources and budget management', 'slug' => 'program-resources-and-budget-management', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $ispDomainId, 'name' => 'Security awareness and training programs', 'slug' => 'security-awareness-and-training-programs', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $ispDomainId, 'name' => 'Security metrics and reporting', 'slug' => 'security-metrics-and-reporting', 'created_at' => now(), 'updated_at' => now()];
        }

        // CISM - Incident Management topics
        $imDomainId = DB::table('domains')->where('course_id', $courseCodes['CISM'])->where('slug', 'incident-management')->value('id');
        if ($imDomainId) {
            $topics[] = ['domain_id' => $imDomainId, 'name' => 'Incident classification and escalation', 'slug' => 'incident-classification-and-escalation', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $imDomainId, 'name' => 'Investigation and evidence handling', 'slug' => 'investigation-and-evidence-handling', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $imDomainId, 'name' => 'Business continuity and recovery plans', 'slug' => 'business-continuity-and-recovery-plans', 'created_at' => now(), 'updated_at' => now()];
        }

        // CISA - Information System Auditing Process topics
        $isapDomainId = DB::table('domains')->where('course_id', $courseCodes['CISA'])->where('slug', 'information-system-auditing-process')->value('id');
        if ($isapDomainId) {
            $topics[] = ['domain_id' => $isapDomainId, 'name' => 'Audit standards, guidelines and codes of ethics', 'slug' => 'audit-standards-guidelines-and-codes-of-ethics', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $isapDomainId, 'name' => 'Risk-based audit planning', 'slug' => 'risk-based-audit-planning', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $isapDomainId, 'name' => 'Audit evidence collection and evaluation', 'slug' => 'audit-evidence-collection-and-evaluation', 'created_at' => now(), 'updated_at' => now()];
        }

        // CISA - Governance and Management of IT topics
        $gmtDomainId = DB::table('domains')->where('course_id', $courseCodes['CISA'])->where('slug', 'governance-and-management-of-it')->value('id');
        if ($gmtDomainId) {
            $topics[] = ['domain_id' => $gmtDomainId, 'name' => 'IT governance frameworks', 'slug' => 'it-governance-frameworks', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $gmtDomainId, 'name' => 'IT strategy and policy management', 'slug' => 'it-strategy-and-policy-management', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $gmtDomainId, 'name' => 'IT performance monitoring', 'slug' => 'it-performance-monitoring', 'created_at' => now(), 'updated_at' => now()];
        }

        // CISA - IS Acquisition, Development and Implementation topics
        $isadiDomainId = DB::table('domains')->where('course_id', $courseCodes['CISA'])->where('slug', 'information-systems-acquisition-development-and-implementation')->value('id');
        if ($isadiDomainId) {
            $topics[] = ['domain_id' => $isadiDomainId, 'name' => 'Project governance and management controls', 'slug' => 'project-governance-and-management-controls', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $isadiDomainId, 'name' => 'System development lifecycle controls', 'slug' => 'system-development-lifecycle-controls', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $isadiDomainId, 'name' => 'Change management controls', 'slug' => 'change-management-controls', 'created_at' => now(), 'updated_at' => now()];
        }

        // CISA - IS Operations and Business Resilience topics
        $isobrDomainId = DB::table('domains')->where('course_id', $courseCodes['CISA'])->where('slug', 'information-systems-operations-and-business-resilience')->value('id');
        if ($isobrDomainId) {
            $topics[] = ['domain_id' => $isobrDomainId, 'name' => 'IT service management', 'slug' => 'it-service-management', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $isobrDomainId, 'name' => 'Database management controls', 'slug' => 'database-management-controls', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $isobrDomainId, 'name' => 'Backup and recovery controls', 'slug' => 'backup-and-recovery-controls', 'created_at' => now(), 'updated_at' => now()];
        }

        // CISA - Protection of Information Assets topics
        $piaDomainId = DB::table('domains')->where('course_id', $courseCodes['CISA'])->where('slug', 'protection-of-information-assets')->value('id');
        if ($piaDomainId) {
            $topics[] = ['domain_id' => $piaDomainId, 'name' => 'Information asset security frameworks', 'slug' => 'information-asset-security-frameworks', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $piaDomainId, 'name' => 'Network and infrastructure security', 'slug' => 'network-and-infrastructure-security', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $piaDomainId, 'name' => 'Access control management', 'slug' => 'access-control-management', 'created_at' => now(), 'updated_at' => now()];
        }

        // CRISC - Organizational Governance topics
        $ogDomainId = DB::table('domains')->where('course_id', $courseCodes['CRISC'])->where('slug', 'organizational-governance')->value('id');
        if ($ogDomainId) {
            $topics[] = ['domain_id' => $ogDomainId, 'name' => 'Governance frameworks and principles', 'slug' => 'governance-frameworks-and-principles', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $ogDomainId, 'name' => 'Organizational structure and roles', 'slug' => 'organizational-structure-and-roles', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $ogDomainId, 'name' => 'Enterprise risk management', 'slug' => 'enterprise-risk-management', 'created_at' => now(), 'updated_at' => now()];
        }

        // CRISC - IT Risk Assessment topics
        $itraDomainId = DB::table('domains')->where('course_id', $courseCodes['CRISC'])->where('slug', 'it-risk-assessment')->value('id');
        if ($itraDomainId) {
            $topics[] = ['domain_id' => $itraDomainId, 'name' => 'Risk identification techniques', 'slug' => 'risk-identification-techniques', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $itraDomainId, 'name' => 'Risk analysis and evaluation', 'slug' => 'risk-analysis-and-evaluation', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $itraDomainId, 'name' => 'Risk register management', 'slug' => 'risk-register-management', 'created_at' => now(), 'updated_at' => now()];
        }

        // CRISC - Risk Response and Reporting topics
        $rfrDomainId = DB::table('domains')->where('course_id', $courseCodes['CRISC'])->where('slug', 'risk-response-and-reporting')->value('id');
        if ($rfrDomainId) {
            $topics[] = ['domain_id' => $rfrDomainId, 'name' => 'Risk response options', 'slug' => 'risk-response-options', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $rfrDomainId, 'name' => 'Control design and implementation', 'slug' => 'control-design-and-implementation', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $rfrDomainId, 'name' => 'Risk reporting and communication', 'slug' => 'risk-reporting-and-communication', 'created_at' => now(), 'updated_at' => now()];
        }

        // CRISC - Information Technology and Security topics
        $itsDomainId = DB::table('domains')->where('course_id', $courseCodes['CRISC'])->where('slug', 'information-technology-and-security')->value('id');
        if ($itsDomainId) {
            $topics[] = ['domain_id' => $itsDomainId, 'name' => 'IT infrastructure controls', 'slug' => 'it-infrastructure-controls', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $itsDomainId, 'name' => 'Information security concepts', 'slug' => 'information-security-concepts', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $itsDomainId, 'name' => 'Business continuity management', 'slug' => 'business-continuity-management', 'created_at' => now(), 'updated_at' => now()];
        }

        // ── CCSP ──────────────────────────────────────────────────────────────
        $d = DB::table('domains')->where('course_id', $courseCodes['CCSP'])->where('slug', 'cloud-concepts-architecture-and-design')->value('id');
        if ($d) {
            $topics[] = ['domain_id' => $d, 'name' => 'Cloud service models (IaaS, PaaS, SaaS)', 'slug' => 'cloud-service-models', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Cloud deployment models', 'slug' => 'cloud-deployment-models', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Cloud reference architectures', 'slug' => 'cloud-reference-architectures', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Cloud security design principles', 'slug' => 'cloud-security-design-principles', 'created_at' => now(), 'updated_at' => now()];
        }
        $d = DB::table('domains')->where('course_id', $courseCodes['CCSP'])->where('slug', 'cloud-data-security')->value('id');
        if ($d) {
            $topics[] = ['domain_id' => $d, 'name' => 'Data classification in the cloud', 'slug' => 'data-classification-in-the-cloud', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Cloud storage architectures', 'slug' => 'cloud-storage-architectures', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Encryption and key management', 'slug' => 'encryption-and-key-management', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Data discovery and rights management', 'slug' => 'data-discovery-and-rights-management', 'created_at' => now(), 'updated_at' => now()];
        }
        $d = DB::table('domains')->where('course_id', $courseCodes['CCSP'])->where('slug', 'cloud-platform-and-infrastructure-security')->value('id');
        if ($d) {
            $topics[] = ['domain_id' => $d, 'name' => 'Cloud infrastructure components', 'slug' => 'cloud-infrastructure-components', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Virtualisation security', 'slug' => 'virtualisation-security', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Cloud network security', 'slug' => 'cloud-network-security', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Management plane security', 'slug' => 'management-plane-security', 'created_at' => now(), 'updated_at' => now()];
        }
        $d = DB::table('domains')->where('course_id', $courseCodes['CCSP'])->where('slug', 'cloud-application-security')->value('id');
        if ($d) {
            $topics[] = ['domain_id' => $d, 'name' => 'Secure software development lifecycle', 'slug' => 'secure-software-development-lifecycle', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Cloud application architecture', 'slug' => 'cloud-application-architecture', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Identity and access management for applications', 'slug' => 'iam-for-applications', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'API security', 'slug' => 'api-security', 'created_at' => now(), 'updated_at' => now()];
        }
        $d = DB::table('domains')->where('course_id', $courseCodes['CCSP'])->where('slug', 'cloud-security-operations')->value('id');
        if ($d) {
            $topics[] = ['domain_id' => $d, 'name' => 'Security operations in the cloud', 'slug' => 'security-operations-in-the-cloud', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Monitoring and logging', 'slug' => 'monitoring-and-logging', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Incident management in the cloud', 'slug' => 'incident-management-in-the-cloud', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Business continuity and disaster recovery', 'slug' => 'business-continuity-and-disaster-recovery', 'created_at' => now(), 'updated_at' => now()];
        }
        $d = DB::table('domains')->where('course_id', $courseCodes['CCSP'])->where('slug', 'legal-risk-and-compliance')->value('id');
        if ($d) {
            $topics[] = ['domain_id' => $d, 'name' => 'Legal frameworks and privacy laws', 'slug' => 'legal-frameworks-and-privacy-laws', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Audit and compliance in the cloud', 'slug' => 'audit-and-compliance-in-the-cloud', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Risk management in the cloud', 'slug' => 'risk-management-in-the-cloud', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Contracts and SLA management', 'slug' => 'contracts-and-sla-management', 'created_at' => now(), 'updated_at' => now()];
        }

        // ── SSCP ──────────────────────────────────────────────────────────────
        $d = DB::table('domains')->where('course_id', $courseCodes['SSCP'])->where('slug', 'security-operations-and-administration')->value('id');
        if ($d) {
            $topics[] = ['domain_id' => $d, 'name' => 'Security policies, standards and procedures', 'slug' => 'security-policies-standards-and-procedures', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Asset management', 'slug' => 'asset-management', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Change management', 'slug' => 'change-management', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Security awareness training', 'slug' => 'security-awareness-training', 'created_at' => now(), 'updated_at' => now()];
        }
        $d = DB::table('domains')->where('course_id', $courseCodes['SSCP'])->where('slug', 'access-controls')->value('id');
        if ($d) {
            $topics[] = ['domain_id' => $d, 'name' => 'Access control models and frameworks', 'slug' => 'access-control-models-and-frameworks', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Authentication mechanisms', 'slug' => 'authentication-mechanisms', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Authorisation and accountability', 'slug' => 'authorisation-and-accountability', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Identity lifecycle management', 'slug' => 'identity-lifecycle-management', 'created_at' => now(), 'updated_at' => now()];
        }
        $d = DB::table('domains')->where('course_id', $courseCodes['SSCP'])->where('slug', 'risk-identification-monitoring-and-analysis')->value('id');
        if ($d) {
            $topics[] = ['domain_id' => $d, 'name' => 'Risk identification and assessment', 'slug' => 'risk-identification-and-assessment', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Security monitoring and analysis', 'slug' => 'security-monitoring-and-analysis', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Threat intelligence', 'slug' => 'threat-intelligence', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Vulnerability scanning', 'slug' => 'vulnerability-scanning', 'created_at' => now(), 'updated_at' => now()];
        }
        $d = DB::table('domains')->where('course_id', $courseCodes['SSCP'])->where('slug', 'incident-response-and-recovery')->value('id');
        if ($d) {
            $topics[] = ['domain_id' => $d, 'name' => 'Incident detection and triage', 'slug' => 'incident-detection-and-triage', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Incident handling and escalation', 'slug' => 'incident-handling-and-escalation', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Forensic investigation basics', 'slug' => 'forensic-investigation-basics', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Recovery procedures', 'slug' => 'recovery-procedures', 'created_at' => now(), 'updated_at' => now()];
        }
        $d = DB::table('domains')->where('course_id', $courseCodes['SSCP'])->where('slug', 'cryptography')->value('id');
        if ($d) {
            $topics[] = ['domain_id' => $d, 'name' => 'Cryptographic concepts and algorithms', 'slug' => 'cryptographic-concepts-and-algorithms', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Symmetric and asymmetric encryption', 'slug' => 'symmetric-and-asymmetric-encryption', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'PKI and certificate management', 'slug' => 'pki-and-certificate-management', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Hashing and message integrity', 'slug' => 'hashing-and-message-integrity', 'created_at' => now(), 'updated_at' => now()];
        }
        $d = DB::table('domains')->where('course_id', $courseCodes['SSCP'])->where('slug', 'network-and-communications-security')->value('id');
        if ($d) {
            $topics[] = ['domain_id' => $d, 'name' => 'Network architecture and protocols', 'slug' => 'network-architecture-and-protocols', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Network access controls', 'slug' => 'network-access-controls', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Wireless security', 'slug' => 'wireless-security', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Secure remote access', 'slug' => 'secure-remote-access', 'created_at' => now(), 'updated_at' => now()];
        }
        $d = DB::table('domains')->where('course_id', $courseCodes['SSCP'])->where('slug', 'systems-and-application-security')->value('id');
        if ($d) {
            $topics[] = ['domain_id' => $d, 'name' => 'Endpoint security', 'slug' => 'endpoint-security', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Virtualisation security', 'slug' => 'virtualisation-security', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Web and application security', 'slug' => 'web-and-application-security', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Database and storage security', 'slug' => 'database-and-storage-security', 'created_at' => now(), 'updated_at' => now()];
        }

        // ── CySA+ ─────────────────────────────────────────────────────────────
        $d = DB::table('domains')->where('course_id', $courseCodes['CYSA'])->where('slug', 'security-operations')->value('id');
        if ($d) {
            $topics[] = ['domain_id' => $d, 'name' => 'Security tools and technologies', 'slug' => 'security-tools-and-technologies', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Threat intelligence analysis', 'slug' => 'threat-intelligence-analysis', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'SIEM operations', 'slug' => 'siem-operations', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Security orchestration and automation', 'slug' => 'security-orchestration-and-automation', 'created_at' => now(), 'updated_at' => now()];
        }
        $d = DB::table('domains')->where('course_id', $courseCodes['CYSA'])->where('slug', 'vulnerability-management')->value('id');
        if ($d) {
            $topics[] = ['domain_id' => $d, 'name' => 'Vulnerability scanning techniques', 'slug' => 'vulnerability-scanning-techniques', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Patch management', 'slug' => 'patch-management', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Risk prioritisation and remediation', 'slug' => 'risk-prioritisation-and-remediation', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Compliance scanning', 'slug' => 'compliance-scanning', 'created_at' => now(), 'updated_at' => now()];
        }
        $d = DB::table('domains')->where('course_id', $courseCodes['CYSA'])->where('slug', 'incident-response-and-management')->value('id');
        if ($d) {
            $topics[] = ['domain_id' => $d, 'name' => 'Incident lifecycle management', 'slug' => 'incident-lifecycle-management', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Communication and coordination', 'slug' => 'communication-and-coordination', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Evidence preservation', 'slug' => 'evidence-preservation', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Post-incident analysis', 'slug' => 'post-incident-analysis', 'created_at' => now(), 'updated_at' => now()];
        }
        $d = DB::table('domains')->where('course_id', $courseCodes['CYSA'])->where('slug', 'reporting-and-communication')->value('id');
        if ($d) {
            $topics[] = ['domain_id' => $d, 'name' => 'Vulnerability reporting formats', 'slug' => 'vulnerability-reporting-formats', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Security metrics and KPIs', 'slug' => 'security-metrics-and-kpis', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Stakeholder communication', 'slug' => 'stakeholder-communication', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Regulatory reporting requirements', 'slug' => 'regulatory-reporting-requirements', 'created_at' => now(), 'updated_at' => now()];
        }

        // ── CASP+ ─────────────────────────────────────────────────────────────
        $d = DB::table('domains')->where('course_id', $courseCodes['CASP'])->where('slug', 'security-architecture')->value('id');
        if ($d) {
            $topics[] = ['domain_id' => $d, 'name' => 'Enterprise security architecture frameworks', 'slug' => 'enterprise-security-architecture-frameworks', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Hybrid cloud and network integration', 'slug' => 'hybrid-cloud-and-network-integration', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Zero trust architecture', 'slug' => 'zero-trust-architecture', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Security reference models', 'slug' => 'security-reference-models', 'created_at' => now(), 'updated_at' => now()];
        }
        $d = DB::table('domains')->where('course_id', $courseCodes['CASP'])->where('slug', 'security-operations')->value('id');
        if ($d) {
            $topics[] = ['domain_id' => $d, 'name' => 'Threat hunting and intelligence', 'slug' => 'threat-hunting-and-intelligence', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Advanced incident response', 'slug' => 'advanced-incident-response', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Security automation and orchestration', 'slug' => 'security-automation-and-orchestration', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Continuous monitoring strategies', 'slug' => 'continuous-monitoring-strategies', 'created_at' => now(), 'updated_at' => now()];
        }
        $d = DB::table('domains')->where('course_id', $courseCodes['CASP'])->where('slug', 'security-engineering-and-cryptography')->value('id');
        if ($d) {
            $topics[] = ['domain_id' => $d, 'name' => 'Cryptographic implementations', 'slug' => 'cryptographic-implementations', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'PKI design and management', 'slug' => 'pki-design-and-management', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Secure hardware technologies', 'slug' => 'secure-hardware-technologies', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Application security engineering', 'slug' => 'application-security-engineering', 'created_at' => now(), 'updated_at' => now()];
        }
        $d = DB::table('domains')->where('course_id', $courseCodes['CASP'])->where('slug', 'governance-risk-and-compliance')->value('id');
        if ($d) {
            $topics[] = ['domain_id' => $d, 'name' => 'Risk management frameworks', 'slug' => 'risk-management-frameworks', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Compliance requirements', 'slug' => 'compliance-requirements', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Security policy development', 'slug' => 'security-policy-development', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Third-party risk management', 'slug' => 'third-party-risk-management', 'created_at' => now(), 'updated_at' => now()];
        }

        // ── PenTest+ ──────────────────────────────────────────────────────────
        $d = DB::table('domains')->where('course_id', $courseCodes['PENTEST'])->where('slug', 'planning-and-scoping')->value('id');
        if ($d) {
            $topics[] = ['domain_id' => $d, 'name' => 'Legal and compliance considerations', 'slug' => 'legal-and-compliance-considerations', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Rules of engagement', 'slug' => 'rules-of-engagement', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Scope definition and boundaries', 'slug' => 'scope-definition-and-boundaries', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Methodology and standards', 'slug' => 'methodology-and-standards', 'created_at' => now(), 'updated_at' => now()];
        }
        $d = DB::table('domains')->where('course_id', $courseCodes['PENTEST'])->where('slug', 'information-gathering-and-vulnerability-scanning')->value('id');
        if ($d) {
            $topics[] = ['domain_id' => $d, 'name' => 'Passive and active reconnaissance', 'slug' => 'passive-and-active-reconnaissance', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'OSINT techniques', 'slug' => 'osint-techniques', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Automated and manual vulnerability scanning', 'slug' => 'automated-and-manual-vulnerability-scanning', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Service enumeration', 'slug' => 'service-enumeration', 'created_at' => now(), 'updated_at' => now()];
        }
        $d = DB::table('domains')->where('course_id', $courseCodes['PENTEST'])->where('slug', 'attacks-and-exploits')->value('id');
        if ($d) {
            $topics[] = ['domain_id' => $d, 'name' => 'Network attacks and exploitation', 'slug' => 'network-attacks-and-exploitation', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Web application attacks', 'slug' => 'web-application-attacks', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Social engineering attacks', 'slug' => 'social-engineering-attacks', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Post-exploitation techniques', 'slug' => 'post-exploitation-techniques', 'created_at' => now(), 'updated_at' => now()];
        }
        $d = DB::table('domains')->where('course_id', $courseCodes['PENTEST'])->where('slug', 'reporting-and-communication')->value('id');
        if ($d) {
            $topics[] = ['domain_id' => $d, 'name' => 'Report writing and structure', 'slug' => 'report-writing-and-structure', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Technical and executive findings', 'slug' => 'technical-and-executive-findings', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Remediation recommendations', 'slug' => 'remediation-recommendations', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Presentation of results', 'slug' => 'presentation-of-results', 'created_at' => now(), 'updated_at' => now()];
        }
        $d = DB::table('domains')->where('course_id', $courseCodes['PENTEST'])->where('slug', 'tools-and-code-analysis')->value('id');
        if ($d) {
            $topics[] = ['domain_id' => $d, 'name' => 'Penetration testing toolkits', 'slug' => 'penetration-testing-toolkits', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Scripting for automation', 'slug' => 'scripting-for-automation', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Code review for vulnerabilities', 'slug' => 'code-review-for-vulnerabilities', 'created_at' => now(), 'updated_at' => now()];
            $topics[] = ['domain_id' => $d, 'name' => 'Custom exploit development', 'slug' => 'custom-exploit-development', 'created_at' => now(), 'updated_at' => now()];
        }

        DB::table('topics')->insertOrIgnore($topics);
    }
}
