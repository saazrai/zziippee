<?php

namespace Database\Seeders\StudyNotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D1L8T1_SupplyChainRiskManagementSeeder extends Seeder
{
    /**
     * Domain 1, Lesson 8, Topic 1: Supply Chain Security
     *
     * Comprehensive coverage of supply chain risk management including vendor/contractor controls,
     * hardware/software supply chain security, third-party dependencies, and supply chain attack vectors.
     * Progressive disclosure covering beginner to advanced concepts with real-world examples.
     * All quiz blocks use proper justifications and correct_options format.
     */
    public function run(): void
    {
        $this->command->info('Seeding Domain 1, Lesson 8, Topic 1: Supply Chain Security...');

        // Find the topic by its natural identifier (topic code)
        $topicId = $this->getTopicIdByCode('Supply Chain Risk Management');
        if (! $topicId) {
            $this->command->error('❌ Topic Supply Chain Risk Management not found. Please run CISSPSeeder first.');

            return;
        }

        // Create or get the study note for this topic
        $studyNoteId = $this->createStudyNote($topicId, 'Supply Chain Security', 'Master comprehensive supply chain risk management including vendor controls, hardware/software security, third-party dependencies, and supply chain attack vectors to protect organizational assets from end-to-end supply chain threats.');

        // Study Note Blocks - Comprehensive content with visual learning and progressive disclosure
        $studyNoteBlocks = [
            // 1. Introduction with Learning Objectives (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => '# Supply Chain Security: Protecting End-to-End Dependencies

## Learning Objectives

By the end of this topic, you will be able to:

🎯 **Learning Goals:**
- **Define** supply chain security and its critical importance in modern organizations
- **Identify** various types of supply chain risks and attack vectors
- **Analyze** vendor, consultant, and contractor control requirements
- **Evaluate** hardware and software supply chain vulnerabilities
- **Apply** supply chain risk assessment methodologies
- **Create** comprehensive supply chain security management programs

---

## Why Supply Chain Security Matters

🔗 **The Connected Reality**: Modern organizations depend on complex networks of suppliers, vendors, and third-party services

### 📊 **The Scale of Supply Chain Risk**

**Global Impact Statistics:**
- 💰 **Economic Impact**: Supply chain attacks cost organizations an average of $4.46 million per incident
- 📈 **Growth Rate**: Supply chain attacks increased by 742% between 2019-2021
- 🎯 **Target Scope**: 98% of organizations have relationships with vendors that have experienced breaches
- ⏱️ **Detection Time**: Average time to detect supply chain compromises: 287 days

### 🚨 **Recent High-Profile Supply Chain Attacks**

**SolarWinds (2020):**
- 🏢 **Scope**: 18,000+ organizations affected including US government agencies
- 💻 **Method**: Compromised software updates from trusted vendor
- ⏰ **Duration**: Undetected for months before discovery
- 💸 **Impact**: Estimated billions in damages and remediation costs

**Kaseya (2021):**
- 🌐 **Scope**: 1,500+ downstream companies affected through single MSP compromise
- 🔒 **Method**: Ransomware deployed through managed service provider
- 📊 **Scale**: Demonstrates cascading effect of supply chain dependencies

### 🎨 **Visual: The Supply Chain Ecosystem**

```
                    🏢 YOUR ORGANIZATION
                           ↓
        ┌─────────────────────────────────────────────────┐
        │             SUPPLY CHAIN LAYERS                 │
        │                                                 │
        │ 🏭 TIER 1     │ 🔧 TIER 2      │ ⚙️ TIER 3       │
        │ Direct        │ Suppliers to   │ Sub-suppliers   │
        │ Suppliers     │ Suppliers      │ & Components    │
        └─────────────────────────────────────────────────┘
                           ↓
        ┌─────────────────────────────────────────────────┐
        │                RISK FACTORS                     │
        │                                                 │
        │ 🎯 Attack      │ 🔍 Visibility │ 📋 Compliance   │
        │ Vectors        │ Gaps          │ Requirements    │
        └─────────────────────────────────────────────────┘
                           ↓
        ┌─────────────────────────────────────────────────┐
        │               CONTROL AREAS                     │
        │                                                 │
        │ 📝 Contracts   │ 🔒 Technical  │ 👀 Monitoring    │
        │ & Legal        │ Controls      │ & Assessment    │
        └─────────────────────────────────────────────────┘
```

---

## What Makes Supply Chain Security Critical

### 🔍 **Traditional vs. Supply Chain Threats**

**Traditional Security Model:**
- 🏰 **Perimeter Defense**: Focus on protecting organizational boundaries
- 🎯 **Direct Control**: Security measures applied to owned assets
- 👀 **Visibility**: Full visibility into internal systems and processes

**Supply Chain Security Reality:**
- 🌐 **Extended Perimeter**: Security depends on external parties beyond direct control
- 🤝 **Shared Responsibility**: Security effectiveness requires third-party cooperation
- 🔍 **Limited Visibility**: Incomplete view of third-party security practices
- 📈 **Cascading Risk**: Single supplier compromise can affect multiple organizations

### 🎯 **Key Supply Chain Security Principles**

#### 🛡️ **Zero Trust for Supply Chain**
- **Verify Everything**: Assume no supplier is inherently trustworthy
- **Continuous Validation**: Ongoing assessment rather than point-in-time approval
- **Least Privilege**: Minimum necessary access for each supplier relationship
- **Monitoring**: Continuous oversight of supplier activities and behaviors',
                ]),
                'type' => 'text',
                'sort_order' => 1,
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 2. Supply Chain Risk Types (Beginner to Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => '## Types of Supply Chain Risks

### 🏭 **Supplier Categories and Risk Profiles**

#### 📦 **Hardware Suppliers**
**Risk Areas:**
- **Counterfeit Components**: Fake or substandard hardware components
- **Hardware Implants**: Malicious chips or modifications during manufacturing
- **Quality Control**: Defective components leading to system failures
- **End-of-Life**: Discontinued support creating security vulnerabilities

**Examples:**
- 🔧 **Network Equipment**: Routers, switches, firewalls from various manufacturers
- 💻 **Computing Hardware**: Servers, workstations, mobile devices
- 🎛️ **Industrial Control**: SCADA systems, IoT devices, sensors

#### 💾 **Software Suppliers**
**Risk Areas:**
- **Malicious Code**: Intentionally inserted backdoors or malware
- **Vulnerable Code**: Unintentional security flaws in software
- **Licensing Violations**: Unlicensed software creating legal and security risks
- **Update Mechanisms**: Compromised software update processes

**Examples:**
- 🖥️ **Operating Systems**: Windows, Linux distributions, mobile OS
- 📊 **Applications**: Business software, productivity tools, specialized applications
- 🔧 **Development Tools**: Compilers, libraries, frameworks

#### 🌐 **Service Providers**
**Risk Areas:**
- **Data Access**: Inappropriate access to sensitive organizational data
- **Service Availability**: Disruption of critical business services
- **Compliance Gaps**: Failure to meet regulatory requirements
- **Personnel Security**: Inadequate background checks for service provider staff

**Examples:**
- ☁️ **Cloud Services**: AWS, Azure, Google Cloud Platform
- 🏢 **Managed Services**: IT support, security monitoring, help desk
- 🔧 **Professional Services**: Consultants, contractors, temporary staff

### 🎯 **Supply Chain Attack Vectors**

#### 🦠 **Malware Injection**
**Method**: Inserting malicious code into legitimate software or hardware
**Examples**:
- **Software Updates**: Compromising legitimate update mechanisms
- **Manufacturing**: Hardware implants during production process
- **Distribution**: Infecting software during distribution channels

#### 🎭 **Social Engineering**
**Method**: Manipulating supplier personnel to gain unauthorized access
**Examples**:
- **Supplier Impersonation**: Attackers posing as legitimate suppliers
- **Employee Compromise**: Targeting supplier employees with access to customer systems
- **Business Email Compromise**: Fraudulent invoices and payment redirections

#### 🔓 **Access Abuse**
**Method**: Legitimate supplier access used for malicious purposes
**Examples**:
- **Credential Misuse**: Using authorized access beyond intended scope
- **Data Exfiltration**: Stealing sensitive data during legitimate access
- **Lateral Movement**: Using supplier access as entry point for broader network compromise',
                ]),
                'type' => 'text',
                'sort_order' => 2,
                'difficulty_levels' => json_encode(['beginner', 'intermediate']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 3. Checkpoint Quiz - Basic Supply Chain Concepts
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'What is the primary difference between traditional security and supply chain security?',
                    'options' => [
                        'Traditional security focuses on external threats while supply chain security focuses on internal threats',
                        'Traditional security protects owned assets while supply chain security extends to third-party dependencies',
                        'Traditional security uses technical controls while supply chain security uses administrative controls',
                        'Traditional security is reactive while supply chain security is proactive',
                    ],
                    'correct_options' => ['Traditional security protects owned assets while supply chain security extends to third-party dependencies'],
                    'justifications' => [
                        'Wrong! Both traditional and supply chain security address both internal and external threats, but the scope differs.',
                        'Correct! Traditional security focuses on protecting assets under direct organizational control, while supply chain security extends protection to include third-party suppliers, vendors, and service providers beyond direct control.',
                        'Wrong! Both approaches use a combination of technical, administrative, and physical controls.',
                        'Wrong! Both approaches can be proactive or reactive - the key difference is scope of control and visibility.',
                    ],
                ]),
                'type' => 'quiz',
                'sort_order' => 3,
                'difficulty_levels' => json_encode(['beginner']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 4. Vendor, Consultant, and Contractor Controls (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => '## Vendor, Consultant, and Contractor Controls

### 📋 **Due Diligence and Assessment**

#### 🔍 **Pre-Engagement Assessment**
**Security Questionnaires:**
- **Technical Controls**: Encryption, access controls, vulnerability management
- **Administrative Controls**: Policies, procedures, training programs
- **Physical Controls**: Facility security, environmental protections
- **Compliance Status**: Certifications, audit results, regulatory compliance

**Financial and Legal Review:**
- **Financial Stability**: Creditworthiness and business continuity capability
- **Insurance Coverage**: Cyber liability, errors and omissions, general liability
- **Legal Standing**: Litigation history, regulatory violations, licensing status
- **Reference Checks**: Customer references and reputation verification

**Technical Assessment Methods:**
- **Penetration Testing**: Authorized testing of vendor security controls
- **Vulnerability Scans**: Network and application security assessment
- **Code Review**: Analysis of custom software or configurations
- **Facility Audits**: Physical security and operational reviews

#### 📊 **Risk Classification System**

**High Risk Vendors:**
- Access to sensitive data (PII, PHI, financial data)
- Critical business functions (core systems, essential services)
- Extensive network access (privileged accounts, administrative access)
- Regulatory compliance requirements (SOX, HIPAA, PCI DSS)

**Medium Risk Vendors:**
- Limited data access (non-sensitive business data)
- Standard business functions (general IT support, office services)
- Restricted network access (user-level accounts, specific systems)
- General compliance requirements (standard business practices)

**Low Risk Vendors:**
- No data access (physical supplies, equipment maintenance)
- Non-critical functions (landscaping, cleaning services)
- No network access (offline services, manual processes)
- Minimal compliance impact (routine business relationships)

### 📝 **Contract Requirements and Legal Controls**

#### 🔒 **Security Requirements Clauses**

**Data Protection:**
```
VENDOR shall implement and maintain appropriate technical, administrative, 
and physical safeguards to protect CUSTOMER data, including but not limited to:

1. Encryption of data in transit and at rest using industry-standard algorithms
2. Access controls limiting data access to authorized personnel only
3. Regular security assessments and vulnerability management
4. Incident response procedures with notification requirements
5. Data retention and secure disposal procedures
```

**Access Control Requirements:**
- **Principle of Least Privilege**: Minimum necessary access for job functions
- **Multi-Factor Authentication**: Required for all privileged accounts
- **Regular Access Reviews**: Quarterly verification of access appropriateness
- **Immediate Termination**: Access removal upon contract termination

**Audit and Monitoring Rights:**
- **Right to Audit**: Periodic security audits by customer or third party
- **Logging Requirements**: Comprehensive activity logging and retention
- **Monitoring Acceptance**: Consent to security monitoring during access
- **Reporting Obligations**: Regular security status and incident reporting

#### ⚖️ **Liability and Indemnification**

**Security Breach Liability:**
- **Notification Requirements**: Timeline and method for breach notification
- **Forensic Cooperation**: Assistance with incident investigation and response
- **Cost Responsibility**: Allocation of breach response and notification costs
- **Damages**: Liability limits and calculation methods

**Indemnification Clauses:**
- **Customer Protection**: Vendor indemnification for security failures
- **Scope of Coverage**: Data breaches, regulatory fines, third-party claims
- **Insurance Requirements**: Minimum coverage amounts and policy types
- **Legal Defense**: Vendor responsibility for legal defense costs

### 👥 **Personnel Security Controls**

#### 🔍 **Background Verification**
**Screening Requirements:**
- **Criminal Background**: Comprehensive criminal history checks
- **Employment Verification**: Confirmation of employment history and references
- **Education Verification**: Validation of claimed educational credentials
- **Financial Screening**: Credit checks for positions with financial access

**Ongoing Monitoring:**
- **Periodic Re-screening**: Annual or bi-annual background updates
- **Continuous Monitoring**: Real-time criminal record monitoring services
- **Security Clearance**: Government clearance requirements for sensitive work
- **Foreign Influence**: Additional screening for international personnel

#### 📚 **Training and Awareness**
**Security Training Requirements:**
- **Initial Training**: Comprehensive security orientation program
- **Annual Refresher**: Regular updates on security policies and procedures
- **Role-Specific Training**: Specialized training for different access levels
- **Incident Response**: Training on proper incident detection and response

**Compliance Training:**
- **Regulatory Requirements**: Training on applicable compliance standards
- **Policy Acknowledgment**: Formal acknowledgment of security policies
- **Confidentiality Agreements**: Legal obligations for data protection
- **Code of Conduct**: Ethical and professional behavior standards',
                ]),
                'type' => 'text',
                'sort_order' => 4,
                'difficulty_levels' => json_encode(['intermediate', 'advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 5. Supply Chain Risk Assessment (Intermediate to Advanced)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Supply Chain Risk Assessment Methodology

### 📊 **Risk Assessment Framework**

#### 🎯 **NIST Supply Chain Risk Management (SCRM) Framework**

**Phase 1: Foundation**
- **Organizational Context**: Business objectives, risk tolerance, regulatory requirements
- **Supply Chain Mapping**: Identification of all suppliers and dependencies
- **Risk Categories**: Technical, operational, business, and compliance risks
- **Assessment Criteria**: Likelihood and impact measurement scales

**Phase 2: Assessment**
- **Threat Identification**: Potential attack vectors and threat actors
- **Vulnerability Analysis**: Weaknesses in supplier security controls
- **Impact Analysis**: Business impact of supplier security failures
- **Risk Calculation**: Likelihood × Impact = Risk Level

**Phase 3: Response**
- **Risk Treatment**: Accept, avoid, mitigate, or transfer decisions
- **Control Implementation**: Technical and administrative safeguards
- **Monitoring Plan**: Ongoing oversight and performance measurement
- **Contingency Planning**: Alternative suppliers and response procedures

#### 🔍 **Supply Chain Mapping and Discovery**

**Tier 1 Suppliers (Direct):**
- **Hardware Providers**: Computer equipment, network infrastructure, mobile devices
- **Software Vendors**: Operating systems, applications, cloud services
- **Service Providers**: Managed services, professional services, consultants

**Tier 2 Suppliers (Suppliers' Suppliers):**
- **Component Manufacturers**: Processors, memory, storage devices
- **Software Libraries**: Third-party code libraries and frameworks
- **Hosting Providers**: Data centers, cloud infrastructure providers

**Tier 3+ Suppliers (Extended Supply Chain):**
- **Raw Materials**: Semiconductor foundries, rare earth element suppliers
- **Manufacturing Equipment**: Fabrication tools, testing equipment
- **Logistics Providers**: Shipping, warehousing, distribution networks

### 🔬 **Technical Risk Assessment**

#### 💻 **Software Supply Chain Analysis**

**Software Bill of Materials (SBOM):**
```
Component Analysis:
├── Direct Dependencies
│   ├── Application Framework (React v18.2.0)
│   ├── Database Driver (PostgreSQL v14.7)
│   └── Authentication Library (OAuth 2.0)
├── Transitive Dependencies
│   ├── Utility Libraries (Lodash, Moment.js)
│   ├── Cryptographic Functions (OpenSSL)
│   └── Network Communication (curl, HTTP libraries)
└── Development Dependencies
    ├── Build Tools (Webpack, Babel)
    ├── Testing Frameworks (Jest, Cypress)
    └── Code Quality Tools (ESLint, Prettier)
```

**Vulnerability Assessment:**
- **Known Vulnerabilities**: CVE database searches for all components
- **License Compliance**: Legal compatibility of all software licenses
- **Update Frequency**: Vendor patching cadence and support lifecycle
- **Dependency Depth**: Risk assessment of transitive dependencies

#### 🔧 **Hardware Supply Chain Analysis**

**Hardware Provenance:**
- **Manufacturer Verification**: Authentic vendor sourcing and documentation
- **Chain of Custody**: Complete tracking from production to deployment
- **Component Authentication**: Verification of genuine components vs. counterfeits
- **Manufacturing Location**: Geopolitical risk assessment of production facilities

**Hardware Integrity:**
- **Physical Inspection**: Visual examination for unauthorized modifications
- **Firmware Verification**: Cryptographic validation of firmware integrity
- **Supply Chain Attestation**: Vendor certificates and compliance documentation
- **Testing Protocols**: Functional and security testing of hardware components

### 📋 **Continuous Monitoring and Assessment**

#### 📊 **Key Performance Indicators (KPIs)**

**Security Metrics:**
- **Incident Rate**: Security incidents per supplier per time period
- **Response Time**: Average time to resolve security issues
- **Compliance Score**: Percentage compliance with security requirements
- **Vulnerability Exposure**: Number and severity of unpatched vulnerabilities

**Operational Metrics:**
- **Service Availability**: Uptime and performance statistics
- **Change Management**: Number and success rate of approved changes
- **Access Management**: Frequency and appropriateness of access reviews
- **Training Completion**: Percentage of supplier personnel completing security training

**Business Metrics:**
- **Cost of Risk**: Total cost of supply chain security measures
- **Risk Reduction**: Quantitative improvement in risk posture
- **Business Impact**: Effect of security measures on business operations
- **ROI on Security**: Return on investment for supply chain security controls

#### 🚨 **Automated Monitoring Solutions**

**Threat Intelligence Integration:**
- **Vendor Monitoring**: Real-time monitoring of supplier security incidents
- **Dark Web Monitoring**: Detection of compromised supplier credentials
- **Vulnerability Scanning**: Automated assessment of supplier-facing systems
- **Reputation Monitoring**: Tracking of supplier security reputation and news

**Technical Monitoring:**
- **Network Traffic Analysis**: Monitoring of supplier network connections
- **Privileged Access Monitoring**: Real-time oversight of supplier access
- **Data Loss Prevention**: Monitoring for unauthorized data access or transfer
- **Configuration Management**: Automated detection of unauthorized changes",
                ]),
                'type' => 'text',
                'sort_order' => 5,
                'difficulty_levels' => json_encode(['intermediate', 'advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 6. Checkpoint Quiz - Vendor Controls
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'Which vendor risk classification would be appropriate for a cloud service provider that stores customer financial data and requires administrative access to production systems?',
                    'options' => [
                        'Low risk - cloud services are inherently secure',
                        'Medium risk - standard cloud service with business data',
                        'High risk - sensitive data access with privileged system access',
                        'No classification needed - cloud providers are pre-approved',
                    ],
                    'correct_options' => ['High risk - sensitive data access with privileged system access'],
                    'justifications' => [
                        'Wrong! Cloud services are not inherently secure and require the same risk assessment as other vendors.',
                        'Wrong! This scenario involves sensitive financial data and privileged access, which exceeds medium risk criteria.',
                        'Correct! A vendor with access to sensitive financial data and administrative/privileged system access meets the criteria for high-risk classification, requiring enhanced due diligence and stronger controls.',
                        'Wrong! All vendors require risk classification regardless of their type - cloud providers need thorough assessment like any other vendor.',
                    ],
                ]),
                'type' => 'quiz',
                'sort_order' => 6,
                'difficulty_levels' => json_encode(['intermediate']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 7. Hardware and Software Supply Chain Security (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Hardware and Software Supply Chain Security

### 🔧 **Hardware Supply Chain Threats**

#### 🎯 **Nation-State Hardware Attacks**

**Case Study: Supermicro Controversy (2018)**
- **Alleged Method**: Tiny malicious chips inserted during manufacturing
- **Target Scope**: Major tech companies including Apple and Amazon
- **Detection Challenge**: Hardware implants difficult to detect through standard testing
- **Response**: Controversy highlighted need for hardware supply chain verification

**Hardware Implant Types:**
- **Passive Implants**: Data collection without network communication
- **Active Implants**: Real-time communication with external controllers
- **Logic Bombs**: Activated under specific conditions or timeframes
- **Firmware Modifications**: Alterations to device firmware or BIOS

#### 🏭 **Manufacturing Security Controls**

**Trusted Foundry Programs:**
- **Government Certification**: Vetted semiconductor manufacturing facilities
- **Security Requirements**: Physical security, personnel screening, process controls
- **Supply Chain Verification**: Complete component traceability and authentication
- **Quality Assurance**: Enhanced testing and validation procedures

**Hardware Verification Techniques:**
- **X-Ray Inspection**: Detection of unauthorized components or modifications
- **Electron Microscopy**: Detailed analysis of chip architecture and components
- **Functional Testing**: Comprehensive validation of hardware behavior
- **Statistical Analysis**: Comparison against known-good hardware samples

### 💾 **Software Supply Chain Security**

#### 🔍 **Software Composition Analysis (SCA)**

**Open Source Risk Management:**
```
Risk Assessment Matrix:
┌─────────────────┬──────────────┬─────────────────┐
│   Component     │ Risk Level   │ Mitigation      │
├─────────────────┼──────────────┼─────────────────┤
│ Core Framework  │ High         │ Vendor Support  │
│ Utility Library │ Medium       │ Regular Updates │
│ Dev Dependency  │ Low          │ Isolated Use    │
│ Legacy Code     │ Critical     │ Replace/Update  │
└─────────────────┴──────────────┴─────────────────┘
```

**License Compliance Management:**
- **Copyleft Licenses**: GPL, AGPL requiring source code disclosure
- **Permissive Licenses**: MIT, Apache allowing commercial use
- **Proprietary Licenses**: Commercial software with usage restrictions
- **License Conflicts**: Incompatible license combinations in same application

#### 🛡️ **Secure Software Development Lifecycle (SSDLC)**

**Supplier SSDLC Requirements:**
- **Secure Coding Standards**: OWASP guidelines and industry best practices
- **Code Review Process**: Mandatory peer review and automated analysis
- **Security Testing**: Static analysis, dynamic testing, penetration testing
- **Vulnerability Management**: Rapid response to security vulnerabilities

**Software Bill of Materials (SBOM) Implementation:**
- **Component Inventory**: Complete list of all software components
- **Version Tracking**: Specific versions and update history
- **Vulnerability Mapping**: Known vulnerabilities in each component
- **License Documentation**: License terms and compliance requirements

### 🌐 **Cloud and SaaS Supply Chain Security**

#### ☁️ **Cloud Service Provider Assessment**

**Shared Responsibility Model:**
```
Cloud Security Responsibilities:
┌─────────────────────────────────────────────────┐
│                CUSTOMER                         │
│ • Data Classification & Protection              │
│ • Identity & Access Management                  │
│ • Application-Level Controls                    │
│ • Network Security Configuration                │
└─────────────────────────────────────────────────┘
┌─────────────────────────────────────────────────┐
│                 SHARED                          │
│ • Patch Management (varies by service)         │
│ • Configuration Management                      │
│ • Awareness & Training                          │
└─────────────────────────────────────────────────┘
┌─────────────────────────────────────────────────┐
│                PROVIDER                         │
│ • Physical Security of Data Centers             │
│ • Infrastructure & Network Controls             │
│ • Service Availability & Recovery               │
│ • Compliance Certifications                     │
└─────────────────────────────────────────────────┘
```

**Cloud Security Assessment Criteria:**
- **Compliance Certifications**: SOC 2, ISO 27001, FedRAMP, PCI DSS
- **Data Residency**: Geographic location and legal jurisdiction of data
- **Encryption Capabilities**: Data encryption in transit and at rest
- **Access Controls**: Multi-factor authentication and privileged access management
- **Incident Response**: Provider's incident detection and response capabilities

#### 🔒 **Multi-Cloud and Hybrid Environments**

**Complexity Challenges:**
- **Vendor Proliferation**: Multiple cloud providers with different security models
- **Integration Risks**: Security gaps between different cloud services
- **Visibility Challenges**: Inconsistent monitoring across multiple platforms
- **Compliance Complexity**: Different regulatory requirements per jurisdiction

**Risk Mitigation Strategies:**
- **Standardized Security Requirements**: Consistent security standards across all providers
- **Centralized Monitoring**: Unified security monitoring and log aggregation
- **Cloud Access Security Brokers (CASB)**: Intermediate security layer for cloud services
- **Zero Trust Architecture**: Verification of all access regardless of cloud provider

### 🔄 **Supply Chain Incident Response**

#### 🚨 **Incident Detection and Classification**

**Supply Chain Incident Types:**
- **Vendor Breach**: Security incident at supplier affecting customer data
- **Software Compromise**: Malicious code in legitimate software updates
- **Hardware Tampering**: Physical modification of hardware components
- **Service Disruption**: Availability impact from supplier operational issues

**Detection Methods:**
- **Vendor Notifications**: Direct communication from affected suppliers
- **Threat Intelligence**: External intelligence about supplier compromises
- **Technical Monitoring**: Automated detection of suspicious supplier activity
- **User Reports**: End-user identification of unusual system behavior

#### 🔧 **Response and Recovery Procedures**

**Immediate Response:**
1. **Isolation**: Disconnection of affected supplier connections
2. **Assessment**: Rapid evaluation of potential impact scope
3. **Communication**: Notification of internal stakeholders and customers
4. **Evidence Preservation**: Protection of forensic evidence for investigation

**Recovery and Lessons Learned:**
- **Alternative Suppliers**: Activation of backup supplier relationships
- **System Restoration**: Recovery from known-good backups or configurations
- **Control Enhancement**: Implementation of additional security measures
- **Supplier Reevaluation**: Assessment of continuing supplier relationship",
                ]),
                'type' => 'text',
                'sort_order' => 7,
                'difficulty_levels' => json_encode(['advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 8. Third-Party Dependencies and Management (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Third-Party Dependencies and Management

### 🔗 **Dependency Mapping and Visualization**

#### 📊 **Dependency Analysis Framework**

**Direct Dependencies:**
- **First-Party Relationships**: Contracts directly managed by organization
- **Service Level Agreements**: Formal commitments for availability and performance
- **Data Processing Agreements**: Legal frameworks for data handling
- **Business Continuity Dependencies**: Critical services required for operations

**Indirect Dependencies:**
- **Supplier's Suppliers**: Second and third-tier vendor relationships
- **Shared Infrastructure**: Common platforms used by multiple suppliers
- **Geographic Dependencies**: Regional infrastructure and regulatory environments
- **Technology Dependencies**: Underlying platforms and frameworks

#### 🎯 **Criticality Assessment Matrix**

```
Business Impact Assessment:
┌─────────────────┬─────────────┬──────────────┬─────────────────┐
│  Dependency     │ Business    │ Alternatives │ Criticality     │
│                 │ Impact      │ Available    │ Rating          │
├─────────────────┼─────────────┼──────────────┼─────────────────┤
│ Payment Processor│ Critical    │ Limited      │ High            │
│ Email Service   │ High        │ Multiple     │ Medium          │
│ Office Supplies │ Low         │ Many         │ Low             │
│ Cloud Platform  │ Critical    │ Few          │ Critical        │
└─────────────────┴─────────────┴──────────────┴─────────────────┘
```

**Criticality Factors:**
- **Business Impact**: Effect on revenue, operations, or customer service
- **Replacement Difficulty**: Availability and quality of alternative suppliers
- **Switching Costs**: Time and resources required to change suppliers
- **Regulatory Requirements**: Compliance dependencies on specific suppliers

### 🏗️ **Supplier Lifecycle Management**

#### 📋 **Onboarding Process**

**Phase 1: Initial Assessment**
- **Business Requirements**: Clear definition of services and deliverables
- **Security Assessment**: Comprehensive evaluation of security controls
- **Financial Evaluation**: Credit checks and financial stability analysis
- **Reference Verification**: Customer references and reputation assessment

**Phase 2: Contract Negotiation**
- **Security Requirements**: Mandatory security clauses and standards
- **Performance Metrics**: Service level agreements and key performance indicators
- **Liability Terms**: Risk allocation and indemnification provisions
- **Termination Clauses**: Exit procedures and data return requirements

**Phase 3: Implementation**
- **Access Provisioning**: Secure setup of system access and permissions
- **Integration Testing**: Validation of technical integration and security controls
- **Training Delivery**: Security awareness and procedural training
- **Go-Live Support**: Monitoring and support during initial deployment

#### 🔄 **Ongoing Management**

**Regular Assessment Activities:**
- **Quarterly Reviews**: Performance against SLAs and security requirements
- **Annual Assessments**: Comprehensive security and business review
- **Incident Analysis**: Post-incident reviews and control improvements
- **Market Analysis**: Competitive landscape and alternative supplier evaluation

**Continuous Monitoring:**
- **Performance Dashboards**: Real-time visibility into supplier performance
- **Security Monitoring**: Ongoing assessment of supplier security posture
- **Financial Monitoring**: Credit monitoring and financial health tracking
- **Compliance Monitoring**: Regulatory compliance status and audit results

#### 📤 **Offboarding and Transition**

**Planned Transition:**
- **Notice Period**: Adequate time for orderly transition to new supplier
- **Data Migration**: Secure transfer of data to new supplier or internal systems
- **Knowledge Transfer**: Documentation and training for replacement services
- **Access Termination**: Complete removal of all system access and permissions

**Emergency Termination:**
- **Immediate Access Revocation**: Rapid termination of all system access
- **Data Recovery**: Emergency procedures for data retrieval and protection
- **Alternative Activation**: Immediate activation of backup suppliers or internal capabilities
- **Incident Documentation**: Complete documentation of termination reasons and actions

### 🎛️ **Supply Chain Resilience and Continuity**

#### 🔄 **Business Continuity Planning**

**Supplier Risk Scenarios:**
- **Natural Disasters**: Geographic disruption affecting supplier operations
- **Cyber Attacks**: Security incidents impacting supplier service delivery
- **Financial Distress**: Supplier bankruptcy or significant financial difficulties
- **Regulatory Changes**: New regulations affecting supplier operations or compliance

**Continuity Strategies:**
- **Multi-Sourcing**: Multiple suppliers for critical services
- **Geographic Diversification**: Suppliers in different geographic locations
- **Hot Standby**: Immediately available backup suppliers
- **In-House Capabilities**: Internal backup for critical functions

#### 📊 **Supply Chain Risk Tolerance**

**Risk Appetite Framework:**
```
Risk Tolerance Levels:
┌─────────────────┬─────────────────┬───────────────────┐
│ Service Type    │ Acceptable Risk │ Required Controls │
├─────────────────┼─────────────────┼───────────────────┤
│ Critical Systems│ Very Low        │ Redundant Suppliers│
│ Core Business   │ Low             │ Backup Plans      │
│ Support Services│ Moderate        │ Standard SLAs     │
│ Non-Essential   │ High            │ Basic Contracts   │
└─────────────────┴─────────────────┴───────────────────┘
```

**Decision Framework:**
- **Cost-Benefit Analysis**: Security investment versus business risk
- **Regulatory Requirements**: Mandatory risk management for compliance
- **Industry Standards**: Best practices for similar organizations
- **Board Risk Appetite**: Executive leadership risk tolerance statements

### 🔍 **Emerging Supply Chain Security Trends**

#### 🤖 **AI and Machine Learning in Supply Chain Security**

**Automated Risk Assessment:**
- **Predictive Analytics**: Forecasting supplier risk based on historical data
- **Anomaly Detection**: Identification of unusual supplier behavior patterns
- **Sentiment Analysis**: Analysis of news and social media for supplier reputation
- **Natural Language Processing**: Automated analysis of supplier security documentation

**Enhanced Monitoring:**
- **Real-Time Threat Intelligence**: Automated correlation of threat data with supplier risk
- **Behavioral Analytics**: Detection of unusual supplier access patterns
- **Network Analysis**: Mapping of complex supplier relationship networks
- **Risk Scoring**: Dynamic risk scores based on multiple data sources

#### 🔗 **Blockchain and Supply Chain Transparency**

**Immutable Audit Trails:**
- **Provenance Tracking**: Complete history of component manufacturing and handling
- **Smart Contracts**: Automated enforcement of security requirements
- **Cryptographic Verification**: Tamper-evident records of supplier activities
- **Distributed Verification**: Multiple parties validating supplier compliance

**Implementation Challenges:**
- **Scalability**: Performance limitations for large-scale supply chains
- **Interoperability**: Standardization across different blockchain platforms
- **Privacy**: Balancing transparency with confidentiality requirements
- **Adoption**: Industry-wide adoption required for maximum effectiveness

#### 🌐 **Zero Trust Supply Chain Architecture**

**Never Trust, Always Verify:**
- **Supplier Identity Verification**: Continuous authentication of supplier identity
- **Access Validation**: Real-time verification of access appropriateness
- **Transaction Monitoring**: Comprehensive monitoring of all supplier interactions
- **Micro-Segmentation**: Isolation of supplier access to minimize potential impact

**Implementation Approach:**
- **Policy-Based Controls**: Automated enforcement of security policies
- **Continuous Assessment**: Real-time evaluation of supplier trustworthiness
- **Dynamic Access**: Just-in-time access based on current risk assessment
- **Assume Breach**: Design assuming supplier compromise is inevitable",
                ]),
                'type' => 'text',
                'sort_order' => 8,
                'difficulty_levels' => json_encode(['advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 9. Final Checkpoint Quiz - Advanced Supply Chain Concepts
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'In a Zero Trust supply chain architecture, what is the fundamental principle that differentiates it from traditional supplier trust models?',
                    'options' => [
                        'Suppliers are classified into trusted and untrusted categories',
                        'All suppliers are continuously verified regardless of previous trust establishment',
                        'Only government-certified suppliers are permitted access',
                        'Trust is established once through comprehensive initial assessment',
                    ],
                    'correct_options' => ['All suppliers are continuously verified regardless of previous trust establishment'],
                    'justifications' => [
                        'Wrong! Zero Trust does not classify suppliers into trusted/untrusted categories - it treats all suppliers as requiring continuous verification.',
                        'Correct! Zero Trust supply chain architecture operates on "never trust, always verify" - continuous verification of all suppliers regardless of previous trust establishment or relationship history.',
                        'Wrong! Zero Trust is not limited to government-certified suppliers - it applies continuous verification principles to all suppliers.',
                        'Wrong! Zero Trust specifically rejects the concept of establishing trust once - it requires ongoing, continuous verification.',
                    ],
                ]),
                'type' => 'quiz',
                'sort_order' => 9,
                'difficulty_levels' => json_encode(['advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 10. Summary and Key Takeaways
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Summary: Supply Chain Security Excellence

### 🎯 **Critical Success Factors**

#### 🏗️ **Foundation Elements**
**1. Comprehensive Risk Assessment**
- End-to-end supply chain mapping including all tiers of suppliers
- Risk classification based on data access, business criticality, and regulatory requirements
- Continuous monitoring and reassessment of supplier risk profiles
- Integration of threat intelligence and market intelligence into risk assessments

**2. Robust Vendor Controls**
- Thorough due diligence including technical, financial, and legal assessment
- Strong contractual requirements with enforceable security clauses
- Personnel security controls including background verification and training
- Regular audits and performance monitoring against established criteria

**3. Technical Security Excellence**
- Software Bill of Materials (SBOM) for complete visibility into software components
- Hardware provenance verification and integrity testing
- Secure development lifecycle requirements for all supplier-provided software
- Automated vulnerability management and patch management processes

#### 📊 **Advanced Management Practices**

**Supply Chain Resilience:**
- Multi-sourcing strategies for critical services and components
- Geographic diversification to reduce single points of failure
- Business continuity planning with supplier-specific scenarios
- Regular testing of alternative supplier capabilities and transition procedures

**Emerging Technology Integration:**
- AI and machine learning for predictive risk assessment and anomaly detection
- Blockchain technology for immutable audit trails and provenance tracking
- Zero Trust architecture principles applied to supplier relationships
- Automated monitoring and response capabilities for supply chain threats

### 📋 **Supply Chain Security Framework Summary**

| Control Area | Key Components | Maturity Indicators |
|--------------|---------------|-------------------|
| **Risk Assessment** | Threat modeling, impact analysis, risk scoring | Quantitative risk metrics, automated assessment |
| **Vendor Management** | Due diligence, contracts, monitoring | Standardized processes, performance dashboards |
| **Technical Controls** | SBOM, integrity verification, secure development | Automated tools, continuous monitoring |
| **Incident Response** | Detection, containment, recovery | Tested procedures, cross-supplier coordination |
| **Business Continuity** | Alternative suppliers, transition plans | Regular testing, documented procedures |

### 🔄 **Continuous Improvement Principles**

**Learning from Incidents:**
- Post-incident analysis of all supply chain security events
- Industry threat intelligence sharing and collaboration
- Regular updates to risk assessment and control procedures
- Integration of lessons learned into supplier onboarding and management

**Staying Current with Threats:**
- Monitoring of supply chain attack trends and techniques
- Participation in industry security forums and information sharing
- Regular assessment of emerging technologies and their security implications
- Proactive adaptation of security controls to address new threat vectors

**Stakeholder Engagement:**
- Executive leadership support for supply chain security investments
- Cross-functional collaboration between security, procurement, and business units
- Supplier security awareness and capability development programs
- Customer and partner communication about supply chain security measures

### 🌟 **Final Principles for Supply Chain Security**

🔗 **Extended Perimeter**: Security extends beyond organizational boundaries to include all suppliers and dependencies

🔍 **Continuous Verification**: Trust is not permanent - ongoing assessment and verification are essential

📊 **Risk-Based Approach**: Resource allocation and control intensity should match the level of risk

🤝 **Collaborative Security**: Effective supply chain security requires cooperation and communication among all parties

⚡ **Adaptive Response**: Supply chain security controls must evolve with changing threats and business requirements

🛡️ **Defense in Depth**: Multiple layers of controls provide resilience against supply chain compromises

### 💡 **Key Takeaway**
Supply chain security is not just about managing vendors - it's about understanding and protecting the entire ecosystem of dependencies that modern organizations rely on to deliver value to their customers. Success requires a comprehensive approach that combines risk assessment, technical controls, business processes, and collaborative relationships to create a resilient and secure supply chain.",
                ]),
                'type' => 'text',
                'sort_order' => 10,
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Insert blocks with error handling
        $this->insertStudyNoteBlocks($studyNoteBlocks);

        $this->command->info('✅ Successfully created '.count($studyNoteBlocks).' study note blocks for D1L8T1: Supply Chain Security');
    }

    /**
     * Get topic ID by code
     */
    private function getTopicIdByCode(string $code): ?int
    {
        $topic = DB::table('topics')->where('code', $code)->first();

        return $topic ? $topic->id : null;
    }

    /**
     * Create or get study note
     */
    private function createStudyNote(int $topicId, string $title, string $description): string
    {
        $studyNote = DB::table('study_notes')
            ->where('studynoteable_type', 'App\\Models\\Topic')
            ->where('studynoteable_id', $topicId)
            ->where('title', $title)
            ->first();

        if ($studyNote) {
            $this->command->info("📖 Study note '{$title}' already exists.");

            return $studyNote->study_note_id;
        }

        $studyNoteId = DB::table('study_notes')->insertGetId([
            'studynoteable_type' => 'App\\Models\\Topic',
            'studynoteable_id' => $topicId,
            'title' => $title,
            'description' => $description,
            'content' => $description, // Add content field to satisfy NOT NULL constraint
            'created_at' => now(),
            'updated_at' => now(),
        ], 'study_note_id');

        $this->command->info("📖 Created study note: {$title}");

        return $studyNoteId;
    }

    /**
     * Insert study note blocks with error handling
     */
    private function insertStudyNoteBlocks(array $blocks): void
    {
        foreach ($blocks as $block) {
            try {
                // Check if block already exists
                $existingBlock = DB::table('study_note_blocks')
                    ->where('study_note_id', $block['study_note_id'])
                    ->where('sort_order', $block['sort_order'])
                    ->first();

                if (! $existingBlock) {
                    DB::table('study_note_blocks')->insert($block);
                    $this->command->info("📝 Added block {$block['sort_order']} ({$block['type']})");
                } else {
                    $this->command->info("📝 Block {$block['sort_order']} already exists, skipping.");
                }
            } catch (\Exception $e) {
                $this->command->error("❌ Error inserting block {$block['sort_order']}: ".$e->getMessage());
            }
        }
    }
}
