<?php

namespace Database\Seeders\StudyNotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D1L11T1_SecurityAwarenessSeeder extends Seeder
{
    /**
     * Domain 1, Lesson 11, Topic 1: Risks Associated with Acquisition of Products and Services
     *
     * Comprehensive coverage of supply chain acquisition risks including product tampering,
     * counterfeits, implants, and real-world case studies (Target, XCode, SolarWinds).
     * Progressive disclosure covering beginner to advanced concepts with practical examples.
     * All quiz blocks use proper justifications and correct_options format.
     */
    public function run(): void
    {
        $this->command->info('Seeding Domain 1, Lesson 11, Topic 1: Risks Associated with Acquisition of Products and Services...');

        // Find the topic by its natural identifier (topic code)
        $topicId = $this->getTopicIdByCode('Supply Chain Risk Management');
        if (! $topicId) {
            $this->command->error('❌ Topic Supply Chain Risk Management not found. Please run CISSPSeeder first.');

            return;
        }

        // Create or get the study note for this topic
        $studyNoteId = $this->createStudyNote($topicId, 'Risks Associated with Acquisition of Products and Services', 'Master the identification and assessment of supply chain acquisition risks including product tampering, counterfeits, hardware implants, and software compromises through real-world case studies and threat analysis.');

        // Study Note Blocks - Comprehensive content with real-world case studies and progressive disclosure
        $studyNoteBlocks = [
            // 1. Introduction with Learning Objectives and Real-World Impact
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "# Risks Associated with Acquisition of Products and Services

## Learning Objectives

By the end of this topic, you will be able to:

🎯 **Learning Goals:**
- **Identify** various types of supply chain acquisition risks including hardware, software, and service risks
- **Analyze** real-world case studies demonstrating supply chain attack vectors
- **Evaluate** the impact of product tampering, counterfeits, and implants on organizational security
- **Assess** risks associated with outsourcing and third-party dependencies
- **Apply** risk identification techniques to acquisition scenarios
- **Create** comprehensive risk assessment frameworks for product and service acquisition

---

## The Reality of Supply Chain Attacks

🔗 **The Interconnected Challenge**: No organization operates in isolation - every business depends on external suppliers, vendors, and service providers

### 📊 **The Scale of Supply Chain Risk**

**Global Impact Statistics:**
- 💰 **Average Cost**: Supply chain breaches cost organizations \$4.46 million on average
- 📈 **Growth Rate**: 742% increase in supply chain attacks between 2019-2021
- 🎯 **Success Rate**: 62% of supply chain attacks successfully compromise downstream organizations
- ⏱️ **Detection Time**: Average 287 days to detect supply chain compromises

### 🚨 **Landmark Supply Chain Attacks**

**Historical Timeline:**
- **2013**: Target breach via HVAC vendor (40+ million customers affected)
- **2015**: XCode counterfeit attack on iOS developers
- **2020**: SolarWinds Sunburst malware (18,000+ organizations affected)
- **2021**: Kaseya ransomware via MSP (1,500+ downstream companies)

### 🎨 **Visual: The Supply Chain Attack Surface**

```
                    🏢 YOUR ORGANIZATION
                           ↓
        ┌─────────────────────────────────────────────────┐
        │             ACQUISITION VECTORS                 │
        │                                                 │
        │ 🔧 HARDWARE    │ 💾 SOFTWARE     │ 🌐 SERVICES    │
        │ Physical       │ Applications    │ Cloud/Managed  │
        │ Devices        │ & Libraries     │ Services       │
        └─────────────────────────────────────────────────┘
                           ↓
        ┌─────────────────────────────────────────────────┐
        │               ATTACK VECTORS                    │
        │                                                 │
        │ 🎭 Tampering   │ 🏭 Counterfeits │ 🔌 Implants    │
        │ Modification   │ Fake Products   │ Malicious      │
        │ & Compromise   │ & Components    │ Hardware       │
        └─────────────────────────────────────────────────┘
                           ↓
        ┌─────────────────────────────────────────────────┐
        │               BUSINESS IMPACT                   │
        │                                                 │
        │ 💸 Financial   │ 📉 Reputation   │ ⚖️ Compliance   │
        │ Losses         │ Damage          │ Violations     │
        └─────────────────────────────────────────────────┘
```

---

## Why Acquisition Risks Matter

### 🔍 **The Trust Equation Problem**

**Traditional Business Model:**
- Organizations trust suppliers based on reputation and contracts
- Limited visibility into supplier security practices
- Assumption that established vendors are secure
- Focus on functionality over security in acquisition decisions

**Modern Threat Reality:**
- Sophisticated attackers target the weakest link in the supply chain
- Nation-state actors specifically target suppliers for broad impact
- Counterfeit products increasingly sophisticated and hard to detect
- Software supply chain attacks provide massive distribution capabilities

### 📈 **Why Attackers Target Supply Chains**

#### 🎯 **Force Multiplication**
- **Single Point, Multiple Targets**: Compromise one supplier to affect many customers
- **Trusted Distribution**: Use legitimate channels to distribute malicious content
- **Reduced Detection**: Attacks hidden within trusted processes and products
- **Persistent Access**: Long-term presence through legitimate vendor relationships

#### 💰 **Economic Incentives**
- **High-Value Targets**: Supply chain attacks often target enterprise and government customers
- **Ransomware Distribution**: Managed service providers enable widespread ransomware deployment
- **Data Harvesting**: Access to multiple organizations' sensitive data
- **Industrial Espionage**: Steal intellectual property and trade secrets",
                ]),
                'type' => 'text',
                'sort_order' => 1,
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 2. Hardware Acquisition Risks (Beginner to Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => '## Hardware Acquisition Risks

### 🔧 **Types of Hardware Risks**

#### 💻 **Standard Computing Equipment**
**Desktop and Laptop Computers:**
- **Counterfeit Components**: Fake processors, memory, storage devices with reduced security features
- **Firmware Tampering**: Modified BIOS/UEFI firmware with persistent backdoors
- **Hardware Implants**: Malicious chips added during manufacturing or distribution
- **Supply Chain Diversion**: Products diverted to unauthorized channels for modification

**Network Infrastructure:**
- **Router and Switch Tampering**: Modified firmware or hardware in critical network equipment
- **Counterfeit Network Components**: Fake network cards, cables, and accessories
- **Backdoor Installation**: Pre-installed remote access capabilities in network devices
- **Certificate Manipulation**: Compromised or fake security certificates

#### 🏭 **Industrial and Specialized Systems**

**Manufacturing Equipment:**
- **Legacy System Vulnerabilities**: Old industrial control systems with known security flaws
- **Proprietary Hardware Risks**: Specialized equipment with limited security validation
- **Single-Source Dependencies**: Critical systems with only one supplier or maintenance provider
- **Update and Patch Challenges**: Difficulty updating embedded systems without production disruption

**Point-of-Sale (POS) Systems:**
- **Payment Skimming Devices**: Hardware modifications to capture credit card data
- **Memory Scraping Malware**: Software implants that harvest payment data from RAM
- **Network Communication Backdoors**: Unauthorized data transmission capabilities
- **Physical Access Vulnerabilities**: Weak physical security enabling device modification

### 🚨 **Real-World Hardware Attack Examples**

#### 🎯 **Case Study: Payment Card Skimming**
**Attack Method:**
- Criminals modify payment entry devices during manufacturing or distribution
- Devices installed in retail point-of-sale systems appear legitimate
- Modified devices capture and transmit credit card data to attackers
- Detection occurs only after significant data theft

**Key Lessons:**
- **Supply Chain Infiltration**: Attackers can compromise devices before they reach end users
- **Detection Challenges**: Modified devices often function normally while stealing data
- **Widespread Impact**: Single compromised batch can affect multiple retail locations
- **Long-Term Exposure**: Attacks can continue undetected for months or years

#### 📱 **Counterfeit Mobile Devices**
**Security Implications:**
- **Weak Encryption**: Counterfeit devices often use substandard cryptographic implementations
- **Malware Pre-installation**: Fake devices may come with malware already installed
- **Update Vulnerabilities**: Counterfeit devices rarely receive legitimate security updates
- **Data Harvesting**: Some counterfeit devices designed specifically for data collection

**Identification Challenges:**
- **Sophisticated Counterfeits**: Modern fakes increasingly difficult to distinguish from genuine products
- **Packaging and Documentation**: Counterfeit products often include convincing fake documentation
- **Functionality Testing**: Devices may work normally while containing security vulnerabilities
- **Supply Chain Infiltration**: Counterfeit products can enter legitimate distribution channels

### 🔍 **Hardware Risk Assessment Factors**

#### 📊 **Risk Classification Matrix**

**Critical Risk Hardware:**
- Network infrastructure components (routers, switches, firewalls)
- Security appliances and cryptographic hardware
- Industrial control systems and SCADA equipment
- Payment processing and financial transaction systems

**High Risk Hardware:**
- Servers and data center equipment
- Mobile devices with access to corporate data
- IoT devices with network connectivity
- Backup and recovery systems

**Medium Risk Hardware:**
- Standard desktop and laptop computers
- Printers and peripheral devices
- Audio/visual equipment with network capabilities
- Physical security systems (cameras, access controls)

#### 🔒 **Hardware Security Validation**

**Physical Inspection Techniques:**
- **Visual Examination**: Check for signs of tampering, modification, or poor construction quality
- **Serial Number Verification**: Validate serial numbers against manufacturer databases
- **Certificate Authentication**: Verify authenticity certificates and documentation
- **Packaging Analysis**: Examine packaging for signs of opening or resealing

**Technical Validation Methods:**
- **Firmware Verification**: Compare firmware hashes against known-good versions
- **Hardware Testing**: Perform functional and stress testing to identify anomalies
- **Network Behavior Analysis**: Monitor device network communications for suspicious activity
- **Cryptographic Validation**: Test cryptographic functions for proper implementation',
                ]),
                'type' => 'text',
                'sort_order' => 2,
                'difficulty_levels' => json_encode(['beginner', 'intermediate']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 3. Checkpoint Quiz - Hardware Risks
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'What is the primary security concern with counterfeit network equipment in an organization\'s infrastructure?',
                    'options' => [
                        'Higher cost compared to genuine equipment',
                        'Potential hardware implants and firmware backdoors that compromise network security',
                        'Reduced warranty coverage and support options',
                        'Compatibility issues with existing network protocols',
                    ],
                    'correct_options' => ['Potential hardware implants and firmware backdoors that compromise network security'],
                    'justifications' => [
                        'Wrong! While cost may be a concern, the primary security risk is not financial but related to malicious functionality.',
                        'Correct! Counterfeit network equipment poses significant security risks through potential hardware implants, modified firmware, and backdoors that can compromise entire network security.',
                        'Wrong! Warranty and support are business concerns, but the primary security risk is malicious functionality.',
                        'Wrong! Compatibility issues are operational concerns, not the primary security threat from counterfeit equipment.',
                    ],
                ]),
                'type' => 'quiz',
                'sort_order' => 3,
                'difficulty_levels' => json_encode(['beginner', 'intermediate']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 4. Software Acquisition Risks (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Software Acquisition Risks

### 💾 **Categories of Software Risks**

#### 📦 **Commercial Off-the-Shelf (COTS) Software**

**Known Vulnerabilities:**
- **Zero-Day Exploits**: Unknown vulnerabilities discovered by attackers before vendors
- **Unpatched Security Flaws**: Known vulnerabilities that remain unpatched for extended periods
- **Legacy Code Issues**: Outdated code components with inherent security weaknesses
- **Cryptographic Weaknesses**: Weak or improperly implemented encryption and authentication

**Supply Chain Compromises:**
- **Build Process Infiltration**: Malicious code inserted during software compilation and building
- **Distribution Channel Attacks**: Legitimate software modified during distribution
- **Update Mechanism Compromise**: Malicious updates delivered through legitimate update channels
- **Developer Environment Compromise**: Attacks on software development infrastructure

#### 🛠️ **Development Tools and Dependencies**

**Compromised Development Tools:**
- **IDE and Compiler Attacks**: Modified development environments that inject malicious code
- **Code Repository Compromises**: Malicious code inserted into shared development repositories
- **Library and Framework Attacks**: Compromised third-party libraries and development frameworks
- **Certificate and Signing Key Theft**: Stolen code-signing certificates used to sign malicious software

**Third-Party Dependencies:**
- **Dependency Confusion**: Malicious packages with names similar to internal or popular packages
- **Typosquatting**: Packages with names that are common misspellings of legitimate packages
- **Abandoned Projects**: Unmaintained open-source projects that become security liabilities
- **License and Compliance Issues**: Legal and security risks from improper license compliance

### 🚨 **Major Software Supply Chain Attacks**

#### 🍎 **Case Study: XCode Counterfeit Attack (2015)**

**Attack Overview:**
- Attackers created a counterfeit version of Apple's XCode development environment
- Malicious XCode version contained embedded malware capabilities
- Counterfeit version uploaded to download mirrors used by iOS developers
- Developers unknowingly downloaded and used the compromised development tools

**Attack Process:**
1. **Tool Compromise**: Legitimate XCode modified to include malware injection capabilities
2. **Distribution**: Counterfeit version made available on popular developer download sites
3. **Developer Infection**: Developers downloaded and installed the compromised development tools
4. **App Infection**: Malware automatically injected into all apps built with compromised XCode
5. **App Store Distribution**: Infected apps passed Apple's review process and were published

**Impact and Lessons:**
- **Massive Scale**: Hundreds of iOS apps infected and distributed through official App Store
- **Detection Evasion**: Malicious apps passed Apple's rigorous security review process
- **Developer Trust**: Attack exploited developers' trust in common development tools
- **Supply Chain Blindness**: Demonstrated lack of visibility into development tool integrity

#### ☀️ **Case Study: SolarWinds Sunburst Attack (2020)**

**Attack Sophistication:**
- Nation-state attackers compromised SolarWinds' software build process
- Malicious code inserted into legitimate Orion network monitoring software
- Trojanized software distributed to ~18,000 customers through normal update process
- Attack remained undetected for months while providing persistent access

**Technical Implementation:**
- **Build System Compromise**: Attackers gained access to SolarWinds' software development infrastructure
- **Code Injection**: Malicious \"Sunburst\" backdoor inserted into legitimate software updates
- **Steganographic Techniques**: Malware used sophisticated evasion techniques to avoid detection
- **Command and Control**: Compromised systems communicated with attacker infrastructure using legitimate domains

**Widespread Impact:**
- **Government Agencies**: Multiple US federal agencies compromised including Treasury, Commerce, and Homeland Security
- **Private Sector**: Fortune 500 companies, cybersecurity firms, and technology companies affected
- **Global Reach**: Organizations worldwide using SolarWinds products potentially compromised
- **Long-Term Access**: Attackers maintained access for extended periods before detection

### 💡 **Software Risk Indicators**

#### 🔍 **Pre-Acquisition Warning Signs**

**Vendor Red Flags:**
- **Limited Transparency**: Vendors unwilling to provide information about security practices
- **No Security Certifications**: Lack of relevant security certifications or audit reports
- **Poor Update History**: Irregular or slow security update deployment
- **Unclear Ownership**: Complex corporate structures or unclear ownership chains

**Technical Warning Signs:**
- **Excessive Permissions**: Software requesting unnecessary system or data access
- **Network Communication**: Unexplained or excessive network communications
- **Code Quality Issues**: Poor code quality indicators or lack of secure development practices
- **Missing Security Features**: Absence of expected security controls like encryption or authentication

#### 📊 **Software Risk Assessment Framework**

**Risk Level Assessment:**
```
Software Risk Matrix:
┌─────────────────────┬─────────────┬──────────────────────┐
│ Software Category   │ Risk Level  │ Key Risk Factors     │
├─────────────────────┼─────────────┼──────────────────────┤
│ Security Tools      │ Critical    │ Deep system access   │
│ Development Tools   │ High        │ Code injection risk  │
│ Business Apps       │ Medium      │ Data access scope    │
│ Utility Software    │ Low         │ Limited privileges   │
└─────────────────────┴─────────────┴──────────────────────┘
```

**Assessment Criteria:**
- **System Access Level**: Depth of system privileges and access required
- **Data Sensitivity**: Types and sensitivity of data the software can access
- **Network Exposure**: Network connectivity and communication requirements
- **Update Frequency**: How often the software receives security updates
- **Vendor Reputation**: Track record and security posture of the software vendor
- **Dependencies**: Number and security status of third-party dependencies",
                ]),
                'type' => 'text',
                'sort_order' => 4,
                'difficulty_levels' => json_encode(['intermediate', 'advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 5. Service Acquisition Risks (Intermediate to Advanced)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Service Acquisition Risks

### 🌐 **Types of Service Risks**

#### ☁️ **Cloud and Managed Services**

**Infrastructure as a Service (IaaS) Risks:**
- **Hypervisor Vulnerabilities**: Security flaws in virtualization platforms affecting multiple tenants
- **Shared Infrastructure**: Risk of data leakage between different customers on shared hardware
- **Admin Access Abuse**: Potential for cloud provider administrators to access customer data
- **Data Residency Issues**: Uncertainty about physical location and jurisdiction of data storage

**Platform as a Service (PaaS) Risks:**
- **Application Isolation**: Insufficient separation between different customer applications
- **Development Environment Security**: Vulnerabilities in shared development and deployment platforms
- **API Security**: Weaknesses in platform APIs that could expose customer data or functionality
- **Vendor Lock-in**: Difficulty migrating away from proprietary platform technologies

**Software as a Service (SaaS) Risks:**
- **Multi-Tenancy Vulnerabilities**: Security flaws allowing access to other customers' data
- **Integration Risks**: Security weaknesses in connections between SaaS applications
- **Data Export Limitations**: Difficulty retrieving data if service is discontinued
- **Compliance Challenges**: Ensuring SaaS providers meet regulatory requirements

#### 🔧 **Managed Service Provider (MSP) Risks**

**IT Infrastructure Management:**
- **Privileged Access**: MSPs often require administrative access to critical systems
- **Remote Access Channels**: VPN and remote administration tools create attack vectors
- **Credential Management**: Risk of MSP credential compromise affecting multiple customers
- **Monitoring and Logging**: Potential gaps in security monitoring and incident detection

**Security Service Providers:**
- **Managed Security Services**: Risks from outsourcing security monitoring and response
- **Penetration Testing**: Security risks from external testing activities
- **Incident Response**: Dependency on external teams during critical security incidents
- **Threat Intelligence**: Risk of receiving compromised or misleading security intelligence

### 🚨 **Service-Related Attack Scenarios**

#### 🎯 **Case Study: Target Breach via HVAC Vendor (2013)**

**Attack Vector Analysis:**
- Small HVAC maintenance contractor with weak security practices
- Contractor had network access to Target systems for monitoring HVAC equipment
- Attackers compromised contractor's systems to gain network credentials
- Used legitimate contractor access to move laterally within Target's network

**Attack Progression:**
1. **Initial Compromise**: Phishing attack against HVAC contractor employees
2. **Credential Theft**: Stolen contractor network credentials and access tokens
3. **Lateral Movement**: Used contractor access to explore Target's internal network
4. **Point-of-Sale Access**: Located and compromised POS systems throughout Target stores
5. **Data Exfiltration**: Installed memory-scraping malware to harvest credit card data

**Critical Lessons:**
- **Vendor Access Control**: Third-party access should be strictly limited and monitored
- **Network Segmentation**: Contractor access should be isolated from critical business systems
- **Security Standards**: All vendors should meet minimum security requirements regardless of size
- **Continuous Monitoring**: Third-party access should be continuously monitored for anomalies

#### 💼 **Managed Service Provider Compromise Scenarios**

**Kaseya Ransomware Attack (2021):**
- Attackers compromised Kaseya's VSA (Virtual System Administrator) platform
- Used legitimate MSP management tools to deploy ransomware to downstream customers
- Affected approximately 1,500 downstream companies through ~60 MSPs
- Demonstrated cascading effect where single service provider compromise affects many organizations

**MSP Attack Characteristics:**
- **Force Multiplication**: Single compromise affects many customer organizations
- **Trusted Access**: Attackers leverage legitimate administrative access
- **Detection Evasion**: Malicious activities appear as legitimate MSP operations
- **Rapid Spread**: Administrative tools enable quick deployment across customer base

### 🔍 **Service Risk Assessment Methodology**

#### 📊 **Service Provider Risk Classification**

**Critical Risk Services:**
- Security monitoring and incident response services
- Data backup and recovery services
- Core business application hosting
- Payment processing and financial services

**High Risk Services:**
- Network infrastructure management
- Database administration and maintenance
- Email and communication services
- Identity and access management services

**Medium Risk Services:**
- Software development and testing services
- Help desk and technical support
- Marketing and customer relationship management
- Document management and collaboration tools

#### 🔒 **Service Security Assessment Framework**

**Technical Assessment Areas:**
- **Access Controls**: How the provider manages authentication and authorization
- **Data Protection**: Encryption, data handling, and privacy controls
- **Network Security**: Infrastructure protection and network segmentation
- **Incident Response**: Provider's ability to detect, respond to, and recover from security incidents

**Operational Assessment Areas:**
- **Personnel Security**: Background checks, training, and access management for provider staff
- **Physical Security**: Data center security and environmental controls
- **Change Management**: How the provider manages changes to systems and processes
- **Business Continuity**: Provider's ability to maintain services during disruptions

**Compliance Assessment:**
- **Regulatory Compliance**: Provider's adherence to relevant regulations and standards
- **Audit Results**: Third-party audit reports and certification status
- **Contract Terms**: Legal obligations and liability allocation in service agreements
- **Insurance Coverage**: Provider's insurance coverage for cyber incidents and data breaches

### ⚠️ **Service Risk Mitigation Strategies**

#### 🛡️ **Access Control and Monitoring**

**Least Privilege Principles:**
- Grant minimum necessary access for service provider to perform required functions
- Implement time-limited access that expires automatically
- Use role-based access controls to limit provider capabilities
- Require multi-factor authentication for all provider access

**Continuous Monitoring:**
- Monitor all service provider access and activities in real-time
- Implement automated alerting for unusual or suspicious provider activities
- Maintain detailed logs of all provider actions and system changes
- Conduct regular access reviews and recertification processes

#### 📋 **Contractual and Legal Protections**

**Security Requirements:**
- Define specific security controls and standards in service contracts
- Require provider compliance with relevant security frameworks and regulations
- Include right-to-audit clauses allowing security assessments
- Specify incident notification and response requirements

**Liability and Insurance:**
- Clearly allocate liability for security incidents and data breaches
- Require adequate cyber insurance coverage from service providers
- Include indemnification clauses protecting against provider security failures
- Define compensation mechanisms for service disruptions and security incidents",
                ]),
                'type' => 'text',
                'sort_order' => 5,
                'difficulty_levels' => json_encode(['intermediate', 'advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 6. Checkpoint Quiz - Service Risks
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'What was the primary vulnerability that enabled the Target breach through their HVAC contractor?',
                    'options' => [
                        'The HVAC systems were directly connected to the payment processing network',
                        'Insufficient network segmentation and access controls for third-party vendors',
                        'The HVAC contractor was using outdated heating and cooling equipment',
                        'Target failed to encrypt their customer payment data properly',
                    ],
                    'correct_options' => ['Insufficient network segmentation and access controls for third-party vendors'],
                    'justifications' => [
                        'Wrong! The HVAC systems themselves were not directly connected to payment processing - the issue was network access management.',
                        'Correct! The primary vulnerability was insufficient network segmentation and access controls that allowed the HVAC contractor\'s legitimate but limited access to be leveraged for lateral movement to critical systems.',
                        'Wrong! The equipment age was not the issue - the problem was cybersecurity access controls, not physical HVAC systems.',
                        'Wrong! While data encryption is important, the breach occurred due to access control failures, not encryption weaknesses.',
                    ],
                ]),
                'type' => 'quiz',
                'sort_order' => 6,
                'difficulty_levels' => json_encode(['intermediate']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 7. Risk Assessment and Dependencies (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Risk Assessment and Dependencies Analysis

### 🔗 **Understanding Supply Chain Dependencies**

#### 📊 **Dependency Mapping Framework**

**Direct Dependencies:**
- **First-Tier Suppliers**: Organizations with direct contractual relationships
- **Critical Service Providers**: Vendors providing essential business functions
- **Technology Partners**: Software and hardware vendors with system integration
- **Professional Services**: Consultants and contractors with specialized expertise

**Indirect Dependencies:**
- **Suppliers' Suppliers**: Second and third-tier vendor relationships
- **Infrastructure Dependencies**: Shared platforms and services (power, internet, data centers)
- **Regulatory Dependencies**: Compliance requirements affecting suppliers
- **Geographic Dependencies**: Regional infrastructure and supply chain networks

#### 🎯 **Dependency Risk Analysis**

**Business Impact Assessment:**
```
Dependency Criticality Matrix:
┌─────────────────────┬─────────────────┬─────────────────┐
│ Dependency Type     │ Business Impact │ Replacement     │
│                     │                 │ Difficulty      │
├─────────────────────┼─────────────────┼─────────────────┤
│ Payment Processing  │ Critical        │ High            │
│ Cloud Infrastructure│ Critical        │ Medium          │
│ Email Services      │ High            │ Low             │
│ Office Supplies     │ Low             │ Very Low        │
└─────────────────────┴─────────────────┴─────────────────┘
```

**Risk Factors Analysis:**
- **Single Points of Failure**: Dependencies with no viable alternatives
- **Concentration Risk**: Multiple dependencies on the same vendor or geographic region
- **Cascading Effects**: How failure of one dependency affects others
- **Recovery Time**: Time required to restore service if dependency fails

### 🧩 **Complex Interdependency Challenges**

#### 🌐 **Modern Supply Chain Complexity**

**Technology Stack Dependencies:**
- **Application Layer**: Business applications and their dependencies
- **Platform Layer**: Operating systems, databases, middleware
- **Infrastructure Layer**: Physical and virtual computing resources
- **Network Layer**: Connectivity, security, and communication services

**Service Integration Risks:**
- **API Dependencies**: Risks from interconnected application programming interfaces
- **Data Flow Dependencies**: Risks from complex data sharing and processing chains
- **Authentication Dependencies**: Risks from shared identity and access management systems
- **Monitoring Dependencies**: Risks from interconnected security and operational monitoring

#### 🔄 **Cascading Risk Scenarios**

**Multi-Vendor Failure Scenarios:**
1. **Infrastructure Provider Failure**: Cloud provider outage affects multiple SaaS applications
2. **DNS Provider Compromise**: Domain name system attack affects multiple online services
3. **Certificate Authority Breach**: Compromised CA affects trust for multiple organizations
4. **Payment Processor Disruption**: Financial service interruption affects e-commerce operations

**Risk Amplification Factors:**
- **Time Zone Concentration**: Multiple vendors in same geographic/time zone increasing coordinated risk
- **Technology Standardization**: Common platforms creating systemic vulnerabilities
- **Vendor Consolidation**: Market consolidation reducing alternative options
- **Regulatory Compliance**: Shared compliance requirements creating common dependencies

### 📈 **Risk Assessment Methodologies**

#### 🔍 **Quantitative Risk Assessment**

**Risk Calculation Framework:**
```
Risk Score = Likelihood × Impact × Exposure Time

Where:
- Likelihood: Probability of compromise (1-10 scale)
- Impact: Business impact severity (1-10 scale)  
- Exposure Time: Duration of potential exposure (1-10 scale)
```

**Risk Metrics:**
- **Annual Loss Expectancy (ALE)**: Expected financial loss per year from specific risks
- **Recovery Time Objective (RTO)**: Maximum acceptable time to restore service
- **Recovery Point Objective (RPO)**: Maximum acceptable data loss in time period
- **Mean Time to Recovery (MTTR)**: Average time required to restore normal operations

#### 📊 **Qualitative Risk Assessment**

**Risk Classification System:**
- **Critical**: Risks that could cause organization failure or significant harm
- **High**: Risks that could cause major operational disruption or financial loss
- **Medium**: Risks that could cause moderate impact to operations or reputation
- **Low**: Risks with minimal impact on business operations

**Assessment Criteria:**
- **Business Criticality**: How essential the dependency is to core business functions
- **Data Sensitivity**: Level of sensitive data exposed through the dependency
- **Regulatory Impact**: Potential for compliance violations or regulatory action
- **Reputational Risk**: Potential damage to organization reputation and trust

### 🎯 **Strategic Risk Management Approaches**

#### 🛡️ **Risk Mitigation Strategies**

**Diversification Approaches:**
- **Multi-Sourcing**: Using multiple suppliers for critical functions
- **Geographic Distribution**: Spreading dependencies across different regions
- **Technology Diversification**: Avoiding over-dependence on single technology platforms
- **Vendor Portfolio Management**: Balancing vendor relationships to minimize concentration risk

**Contingency Planning:**
- **Alternative Suppliers**: Pre-qualified backup vendors for critical services
- **Hot Standby Services**: Immediately available alternative services for critical functions
- **Emergency Procedures**: Documented processes for rapid response to supplier failures
- **Business Continuity Planning**: Comprehensive plans for maintaining operations during disruptions

#### 📋 **Continuous Risk Monitoring**

**Real-Time Risk Indicators:**
- **Vendor Financial Health**: Monitoring supplier financial stability and viability
- **Security Incident Tracking**: Continuous monitoring of supplier security incidents
- **Performance Metrics**: Tracking supplier performance against service level agreements
- **Market Intelligence**: Monitoring industry trends and threats affecting suppliers

**Automated Risk Assessment:**
- **Risk Scoring Systems**: Automated calculation of supplier risk scores
- **Threshold Alerting**: Automated alerts when risk levels exceed acceptable thresholds
- **Trend Analysis**: Automated analysis of risk trends and patterns over time
- **Integration with Business Systems**: Embedding risk data into business decision-making processes

### 🔄 **Risk Communication and Governance**

#### 📊 **Executive Risk Reporting**

**Risk Dashboard Elements:**
- **Overall Supply Chain Risk Score**: Aggregate risk level across all suppliers
- **Top Risk Concentrations**: Highest risk areas requiring immediate attention
- **Risk Trend Analysis**: Changes in risk levels over time
- **Mitigation Progress**: Status of risk reduction initiatives

**Stakeholder Communication:**
- **Board Risk Reports**: High-level risk summaries for board oversight
- **Operational Risk Updates**: Detailed risk information for operational teams
- **Vendor Risk Profiles**: Specific risk assessments for procurement decisions
- **Incident Risk Briefings**: Risk-focused communication during security incidents",
                ]),
                'type' => 'text',
                'sort_order' => 7,
                'difficulty_levels' => json_encode(['advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 8. Emerging Threats and Future Risks (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => '## Emerging Threats and Future Risks

### 🚀 **Evolution of Supply Chain Attacks**

#### 🧠 **AI-Enhanced Supply Chain Threats**

**Artificial Intelligence in Attacks:**
- **Automated Vulnerability Discovery**: AI tools finding zero-day vulnerabilities in supplier software
- **Social Engineering Automation**: AI-generated phishing and social engineering against suppliers
- **Deepfake Technology**: AI-generated content for sophisticated supplier impersonation
- **Behavioral Mimicry**: AI systems learning and mimicking legitimate supplier behavior patterns

**Machine Learning Evasion:**
- **Adversarial AI**: Attacks specifically designed to evade AI-based security detection
- **Dynamic Malware**: Self-modifying malware that adapts to security controls
- **Prediction Interference**: Attacks that manipulate data to mislead AI security systems
- **Model Poisoning**: Compromising AI training data to create vulnerabilities

#### 🌐 **Internet of Things (IoT) Supply Chain Risks**

**IoT Device Vulnerabilities:**
- **Default Credentials**: IoT devices shipped with unchangeable default passwords
- **Update Mechanisms**: Inadequate or nonexistent security update capabilities
- **Communication Protocols**: Insecure protocols for device communication and management
- **Physical Security**: Limited physical security in widely deployed IoT devices

**IoT Ecosystem Risks:**
- **Device Proliferation**: Massive scale making comprehensive security management difficult
- **Vendor Fragmentation**: Multiple vendors with varying security capabilities and practices
- **Lifecycle Management**: Difficulty managing security across extended device lifecycles
- **Integration Complexity**: Security challenges in connecting IoT devices to enterprise systems

### 🔮 **Future Threat Landscape**

#### ⚡ **Quantum Computing Implications**

**Cryptographic Vulnerabilities:**
- **Current Encryption Obsolescence**: Quantum computers potentially breaking current encryption methods
- **Retroactive Decryption**: Threat of stored encrypted data being decrypted in the future
- **Authentication System Failures**: Digital signatures and certificates becoming vulnerable
- **Blockchain and Cryptocurrency Impact**: Quantum threats to distributed ledger security

**Supply Chain Specific Risks:**
- **Hardware Security Modules**: Quantum threats to current HSM implementations
- **Certificate Authorities**: Need for quantum-resistant certificate infrastructure
- **Software Signing**: Requirement for quantum-resistant code signing mechanisms
- **Legacy System Exposure**: Old systems unable to upgrade to quantum-resistant cryptography

#### 🧬 **Biotechnology and Supply Chain Security**

**Biological System Integration:**
- **DNA Data Storage**: Security implications of biological data storage systems
- **Bioengineered Materials**: Security risks in biologically-based manufacturing
- **Medical Device Supply Chains**: Increasing complexity of connected medical devices
- **Agricultural Technology**: Security risks in smart farming and food supply chains

### 📈 **Risk Prediction and Modeling**

#### 🎯 **Predictive Risk Analytics**

**Advanced Modeling Techniques:**
- **Graph Analytics**: Modeling complex supplier relationship networks
- **Machine Learning Prediction**: Using AI to predict supplier security incidents
- **Simulation Modeling**: Creating detailed models of supply chain disruption scenarios
- **Real-time Risk Scoring**: Dynamic risk assessment based on current threat intelligence

**Data Sources for Prediction:**
- **Dark Web Monitoring**: Intelligence about planned attacks on suppliers
- **Financial Markets**: Economic indicators predicting supplier stability
- **Geopolitical Analysis**: Political and regulatory changes affecting supply chains
- **Technical Vulnerability Data**: Emerging vulnerabilities in supplier technologies

#### 🔍 **Behavioral Analysis and Anomaly Detection**

**Supplier Behavior Monitoring:**
- **Communication Pattern Analysis**: Detecting unusual patterns in supplier communications
- **Access Behavior Analytics**: Identifying anomalous access patterns by supplier personnel
- **Transaction Analysis**: Monitoring for unusual business transaction patterns
- **Performance Deviation Detection**: Identifying suppliers showing unusual performance changes

**Early Warning Systems:**
- **Risk Signal Aggregation**: Combining multiple risk indicators for early warning
- **Threshold-based Alerting**: Automated alerts when risk levels exceed acceptable limits
- **Trend-based Prediction**: Identifying negative trends before they become critical
- **Cross-Supplier Analysis**: Detecting patterns affecting multiple suppliers simultaneously

### 🌍 **Global and Regulatory Trends**

#### 🏛️ **Regulatory Evolution**

**Supply Chain Security Regulations:**
- **Government Requirements**: Increasing government mandates for supply chain security
- **Industry Standards**: Evolution of industry-specific supply chain security standards
- **International Coordination**: Cross-border cooperation on supply chain security issues
- **Liability Frameworks**: Development of legal liability frameworks for supply chain incidents

**Compliance Implications:**
- **Reporting Requirements**: Mandatory reporting of supply chain security incidents
- **Due Diligence Standards**: Standardized requirements for supplier security assessment
- **Audit and Certification**: Formal certification requirements for critical suppliers
- **Penalty Frameworks**: Financial and legal penalties for supply chain security failures

#### 🌐 **Geopolitical Supply Chain Risks**

**Nation-State Threats:**
- **State-Sponsored Attacks**: Government-backed attacks on supply chains
- **Economic Espionage**: Nation-state theft of intellectual property through suppliers
- **Infrastructure Targeting**: Attacks on critical infrastructure through supply chains
- **Regulatory Weaponization**: Use of regulations to target specific suppliers or technologies

**Global Trade Security:**
- **Trade War Implications**: Supply chain security implications of international trade disputes
- **Technology Transfer Restrictions**: Regulations limiting technology sharing with certain countries
- **Supply Chain Decoupling**: Efforts to reduce dependence on specific geographic regions
- **Resource Scarcity**: Security implications of competition for scarce resources

### 💡 **Strategic Preparation for Future Risks**

#### 🛡️ **Adaptive Security Frameworks**

**Resilient Architecture Design:**
- **Modular Systems**: Designing systems that can adapt to changing supplier landscapes
- **Zero Trust Implementation**: Assuming no supplier is inherently trustworthy
- **Continuous Verification**: Ongoing validation of all supplier relationships and activities
- **Rapid Response Capabilities**: Ability to quickly respond to emerging threats

**Innovation in Risk Management:**
- **Automated Risk Assessment**: AI-driven continuous assessment of supplier risks
- **Blockchain Verification**: Using distributed ledgers for supply chain transparency
- **Quantum-Resistant Security**: Preparing for post-quantum cryptographic requirements
- **Biological Authentication**: Using biological markers for supply chain verification

#### 📚 **Organizational Learning and Adaptation**

**Continuous Improvement:**
- **Incident Learning**: Systematic learning from supply chain security incidents
- **Industry Collaboration**: Sharing threat intelligence with industry partners
- **Research Investment**: Supporting research into emerging supply chain threats
- **Scenario Planning**: Regular planning exercises for various threat scenarios

**Capability Development:**
- **Skills Enhancement**: Developing organizational capabilities for emerging threats
- **Technology Investment**: Investing in technologies for future threat detection
- **Partnership Development**: Building relationships with security research organizations
- **Adaptive Governance**: Creating governance structures that can adapt to new threats',
                ]),
                'type' => 'text',
                'sort_order' => 8,
                'difficulty_levels' => json_encode(['advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 9. Final Checkpoint Quiz - Advanced Risk Analysis
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'In the SolarWinds attack, what made the supply chain compromise particularly effective and difficult to detect?',
                    'options' => [
                        'The attack used previously unknown zero-day vulnerabilities',
                        'The malicious code was injected into legitimate software updates distributed through normal channels',
                        'The attack only targeted government agencies with weak security',
                        'The malware was spread through email phishing campaigns',
                    ],
                    'correct_options' => ['The malicious code was injected into legitimate software updates distributed through normal channels'],
                    'justifications' => [
                        'Wrong! While sophisticated, the attack\'s effectiveness came from compromising trusted distribution channels, not unknown vulnerabilities.',
                        'Correct! The SolarWinds attack was particularly effective because malicious code was injected into legitimate software updates, which were then distributed through normal, trusted channels to thousands of organizations.',
                        'Wrong! The attack affected both government and private sector organizations, and the issue wasn\'t weak security but trusted supplier compromise.',
                        'Wrong! The attack vector was compromised software updates, not email phishing campaigns.',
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
                    'markdown' => "## Summary: Acquisition Risk Management Excellence

### 🎯 **Critical Risk Categories**

#### 🔧 **Hardware Acquisition Risks**
**Key Threats:**
- **Product Tampering**: Physical modification of hardware during manufacturing or distribution
- **Counterfeit Components**: Fake products with reduced security features or malicious functionality
- **Hardware Implants**: Malicious chips or components inserted during production
- **Supply Chain Diversion**: Products diverted to unauthorized channels for modification

**Risk Indicators:**
- Unusually low prices from non-authorized distributors
- Products with missing or altered serial numbers
- Packaging showing signs of tampering or resealing
- Hardware behavior inconsistent with manufacturer specifications

#### 💾 **Software Acquisition Risks**
**Key Threats:**
- **Build Process Compromise**: Malicious code injected during software compilation
- **Distribution Channel Attacks**: Legitimate software modified during distribution
- **Dependency Confusion**: Malicious packages with names similar to legitimate packages
- **Development Tool Compromise**: Modified development environments that inject malicious code

**Risk Indicators:**
- Software from unverified or unofficial sources
- Applications requesting excessive system permissions
- Unexpected network communications from software
- Software with poor update mechanisms or infrequent patches

#### 🌐 **Service Acquisition Risks**
**Key Threats:**
- **Privileged Access Abuse**: Service providers using access beyond intended scope
- **Multi-Tenancy Vulnerabilities**: Security flaws allowing access to other customers' data
- **Cascading Service Failures**: Single service provider failure affecting multiple customers
- **Insider Threats**: Malicious or compromised service provider personnel

**Risk Indicators:**
- Service providers unwilling to provide security documentation
- Lack of third-party security certifications or audit reports
- Unclear data handling and privacy practices
- Limited incident response and recovery capabilities

### 📊 **Risk Assessment Framework**

| Risk Category | Assessment Focus | Key Controls |
|---------------|------------------|--------------|
| **Hardware** | Physical integrity, provenance verification, component authentication | Trusted suppliers, physical inspection, firmware validation |
| **Software** | Code integrity, dependency analysis, build process security | SBOM analysis, code signing verification, secure development practices |
| **Services** | Access controls, data protection, incident response capabilities | Due diligence, continuous monitoring, contractual protections |

### 🚨 **Lessons from Major Incidents**

#### 🎯 **Target (2013) - Vendor Access Controls**
**Key Lessons:**
- Third-party access should be strictly limited and monitored
- Network segmentation must isolate vendor access from critical systems
- Small vendors can create large risks without proper controls
- Continuous monitoring of vendor activities is essential

#### 🍎 **XCode Counterfeit (2015) - Development Tool Integrity**
**Key Lessons:**
- Development tools require the same security validation as production software
- Trusted download sources can be compromised or impersonated
- Developer environments are attractive targets for supply chain attacks
- Code signing and integrity verification are critical for development tools

#### ☀️ **SolarWinds (2020) - Software Update Compromise**
**Key Lessons:**
- Legitimate software updates can be compromised at the source
- Build process security is critical for software suppliers
- Supply chain attacks can remain undetected for extended periods
- Nation-state actors specifically target software suppliers for broad impact

### 🔮 **Future Risk Considerations**

#### 🧠 **Emerging Threat Vectors**
- **AI-Enhanced Attacks**: Sophisticated attacks using artificial intelligence
- **IoT Supply Chain**: Security challenges in Internet of Things device ecosystems
- **Quantum Computing**: Future threats to current cryptographic protections
- **Biological Systems**: Security implications of biotechnology integration

#### 🌍 **Global Risk Factors**
- **Geopolitical Tensions**: Nation-state attacks and trade war implications
- **Regulatory Evolution**: Increasing government requirements for supply chain security
- **Technology Consolidation**: Reduced vendor diversity increasing concentration risk
- **Skill Shortages**: Limited cybersecurity expertise affecting supplier security

### 💡 **Strategic Risk Management Principles**

#### 🛡️ **Foundation Elements**
**Risk-Based Approach:**
- Classify suppliers based on risk level and business criticality
- Implement controls proportional to risk level
- Continuously reassess risk as threat landscape evolves
- Focus resources on highest-risk suppliers and dependencies

**Defense in Depth:**
- Multiple layers of controls to protect against supply chain attacks
- Technical, administrative, and physical controls working together
- Redundancy and backup plans for critical suppliers
- Continuous monitoring and threat detection capabilities

#### 📈 **Continuous Improvement**
**Learning Organization:**
- Learn from industry incidents and apply lessons to own environment
- Participate in threat intelligence sharing with industry partners
- Regularly update risk assessments based on new threats
- Invest in emerging technologies for supply chain security

**Adaptive Security:**
- Design systems that can adapt to changing supplier landscape
- Implement zero trust principles for all supplier relationships
- Develop capabilities for rapid response to emerging threats
- Maintain flexibility to address future risk scenarios

### 🌟 **Key Success Factors**

🔍 **Comprehensive Risk Assessment**: Understand and document all supplier dependencies and associated risks

🎯 **Risk-Proportional Controls**: Implement security measures appropriate to the level of risk

📊 **Continuous Monitoring**: Maintain ongoing visibility into supplier security posture and activities

🚨 **Incident Preparedness**: Develop and test response procedures for supplier security incidents

🤝 **Stakeholder Engagement**: Ensure all stakeholders understand supply chain risks and their roles

🔄 **Adaptive Management**: Regularly update risk management approaches based on evolving threats

### 💭 **Final Reflection**
Supply chain acquisition risks represent one of the most challenging aspects of modern cybersecurity. Success requires a comprehensive understanding of threat vectors, systematic risk assessment processes, and adaptive security controls that can evolve with the changing threat landscape. Organizations must balance the benefits of supplier relationships with the inherent risks, always maintaining a posture of informed skepticism while enabling business operations.",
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

        $this->command->info('✅ Successfully created '.count($studyNoteBlocks).' study note blocks for D1L11T1: Risks Associated with Acquisition of Products and Services');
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
