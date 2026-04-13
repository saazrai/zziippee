<?php

namespace Database\Seeders\StudyNotes;

use App\Models\StudyNoteBlock;
use Illuminate\Database\Seeder;

class D4L3T1Seeder extends Seeder
{
    public function run(): void
    {
        $studyNoteId = 'secure-communication-channels-voice-video-collaboration-001';

        $blocks = [
            // Level 1: Beginner (Security+) - Remembering & Understanding
            [
                'id' => 1,
                'type' => 'text',
                'difficulty_levels' => 'beginner',
                'sort_order' => 10,
                'title' => 'Introduction: Why Secure Communication Matters',
                'content' => [
                    'markdown' => '# Secure Communication Channels: Voice, Video & Collaboration

## The Communication Security Challenge

In today\'s interconnected world, organizations rely heavily on voice, video, and collaboration platforms for daily operations. From executive board meetings to technical design sessions, sensitive information flows through these channels constantly.

### 🎯 The Reality Check
- **Business dependency**: 89% of organizations use video conferencing daily
- **Remote work**: 42% of workforce operates remotely
- **Sensitive data**: Financial, legal, and strategic discussions happen virtually
- **Attack vector**: Communication channels are prime targets for cybercriminals
- **Compliance requirements**: HIPAA, SOX, GDPR mandate secure communications

### 💼 Why This Matters for Your Career
- **Essential skill**: Every security professional must understand communication security
- **Broad application**: Applies to all industries and organization sizes
- **Risk mitigation**: Prevents data breaches through communication channels
- **Compliance**: Required for regulatory adherence
- **Business enablement**: Secure communications enable remote work and collaboration

### 🛡️ What Secure Communication Prevents
- **Eavesdropping**: Unauthorized listening to conversations
- **Data interception**: Capturing shared files and documents
- **Meeting hijacking**: Unauthorized participants joining meetings
- **Identity spoofing**: Impersonating legitimate users
- **Information leakage**: Unintended exposure of sensitive data',
                ],
            ],

            [
                'id' => 2,
                'type' => 'text',
                'difficulty_levels' => 'beginner',
                'sort_order' => 20,
                'title' => 'Core Communication Technologies',
                'content' => [
                    'markdown' => '## Understanding Communication Technologies

### 📞 Voice Communication Systems

#### Traditional Phone Systems (PSTN)
- **Circuit-switched**: Dedicated connection for each call
- **Analog signals**: Voice converted to electrical signals
- **Security**: Physical wire tapping possible
- **Encryption**: Limited built-in protection

#### Voice over IP (VoIP)
- **Packet-switched**: Voice converted to digital packets
- **Internet-based**: Uses IP networks for transmission
- **Protocols**: SIP (Session Initiation Protocol), RTP (Real-time Transport Protocol)
- **Security**: Vulnerable to network-based attacks

### 📹 Video Communication Platforms

#### Video Conferencing Systems
- **Real-time video**: Live video streaming between participants
- **Screen sharing**: Desktop and application sharing capabilities
- **Recording**: Meeting recording and storage features
- **Multi-party**: Support for multiple simultaneous participants

#### Popular Platforms
- **Zoom**: Widely used for business meetings
- **Microsoft Teams**: Integrated with Office 365
- **WebEx**: Enterprise-focused platform
- **Google Meet**: Part of Google Workspace
- **Skype for Business**: Microsoft\'s business communication tool

### 🤝 Collaboration Platforms

#### Team Communication Tools
- **Slack**: Channel-based messaging and file sharing
- **Microsoft Teams**: Integrated chat, calls, and collaboration
- **Discord**: Originally gaming-focused, now business adoption
- **Mattermost**: Open-source team collaboration

#### Document Collaboration
- **Google Workspace**: Real-time document editing
- **Microsoft 365**: Cloud-based productivity suite
- **Dropbox**: File sharing and collaboration
- **Box**: Enterprise content management',
                ],
            ],

            [
                'id' => 3,
                'type' => 'text',
                'difficulty_levels' => 'beginner',
                'sort_order' => 30,
                'title' => 'Basic Security Threats',
                'content' => [
                    'markdown' => '## Common Security Threats to Communication Channels

### 👂 Eavesdropping and Interception

#### What It Is
- **Definition**: Unauthorized listening to or viewing of communications
- **Target**: Voice calls, video meetings, chat messages
- **Method**: Network traffic interception, malware, physical access
- **Impact**: Exposure of confidential information

#### How It Happens
- **Unencrypted traffic**: Clear-text transmission over networks
- **Man-in-the-middle**: Attacker intercepts communications
- **Malware**: Keyloggers and screen capture tools
- **Physical access**: Unauthorized access to devices or networks

### 🎭 Identity Spoofing and Impersonation

#### Social Engineering Through Communication
- **Caller ID spoofing**: Faking phone number displays
- **Email spoofing**: Impersonating legitimate senders
- **Meeting impersonation**: Joining meetings with false identities
- **Voice cloning**: AI-generated voice impersonation

### 🚪 Unauthorized Access

#### Meeting Hijacking ("Zoombombing")
- **Definition**: Uninvited participants joining video meetings
- **Methods**: Guessing meeting IDs, shared links on social media
- **Impact**: Disruption, harassment, data exposure
- **Prevention**: Password protection, waiting rooms, user authentication

#### Account Compromise
- **Weak passwords**: Easy-to-guess or reused credentials
- **Credential stuffing**: Using leaked passwords from other breaches
- **Phishing**: Tricking users into revealing login information
- **Session hijacking**: Stealing active session tokens

### 📊 Data Leakage

#### Unintended Information Exposure
- **Screen sharing**: Accidentally sharing sensitive content
- **Recording concerns**: Unauthorized recording of meetings
- **Chat logs**: Persistent messages containing sensitive data
- **File sharing**: Sharing documents with wrong permissions
- **Background exposure**: Confidential information visible in video backgrounds',
                ],
            ],

            [
                'id' => 4,
                'type' => 'quiz',
                'difficulty_levels' => 'beginner',
                'sort_order' => 40,
                'title' => 'Knowledge Check: Communication Security Basics',
                'content' => [
                    'questions' => [
                        [
                            'question' => 'What is the primary difference between PSTN and VoIP communication systems?',
                            'options' => [
                                'PSTN uses digital signals, VoIP uses analog signals',
                                'PSTN uses circuit-switched networks, VoIP uses packet-switched networks',
                                'PSTN is more secure than VoIP',
                                'PSTN requires internet connectivity, VoIP does not',
                            ],
                            'correct' => 1,
                            'explanation' => 'PSTN (Public Switched Telephone Network) uses circuit-switched technology where a dedicated connection is established for each call, while VoIP converts voice to digital packets that travel over packet-switched IP networks.',
                        ],
                        [
                            'question' => 'Which of the following is NOT a common threat to video conferencing security?',
                            'options' => [
                                'Meeting hijacking (Zoombombing)',
                                'Eavesdropping on unencrypted calls',
                                'DDoS attacks on the video platform',
                                'Identity spoofing of meeting participants',
                            ],
                            'correct' => 2,
                            'explanation' => 'While DDoS attacks can affect video platforms, they are infrastructure attacks rather than communication security threats. The other options are all direct threats to the confidentiality and integrity of video communications.',
                        ],
                        [
                            'question' => 'What is the main security concern with screen sharing during video conferences?',
                            'options' => [
                                'It consumes too much bandwidth',
                                'It may accidentally expose sensitive information',
                                'It requires additional software installation',
                                'It reduces video quality for other participants',
                            ],
                            'correct' => 1,
                            'explanation' => 'Screen sharing can inadvertently expose sensitive information that appears on the presenter\'s screen, such as emails, documents, passwords, or other confidential data not intended for the audience.',
                        ],
                    ],
                ],
            ],

            // Level 2: Intermediate - Understanding, Applying, Analyzing
            [
                'id' => 5,
                'type' => 'text',
                'difficulty_levels' => 'intermediate',
                'sort_order' => 50,
                'title' => 'Encryption and Security Protocols',
                'content' => [
                    'markdown' => '## Communication Encryption Technologies

### 🔐 Voice Encryption Standards

#### Secure RTP (SRTP)
- **Purpose**: Encrypts RTP voice packets in VoIP communications
- **Features**: Authentication, integrity checking, anti-replay protection
- **Key management**: Requires secure key exchange protocols
- **Performance**: Minimal latency impact on voice quality
- **Implementation**: Supported by most enterprise VoIP systems

#### Transport Layer Security (TLS) for SIP
- **SIP over TLS**: Encrypts SIP signaling traffic
- **Certificate-based**: Uses PKI for authentication
- **Port usage**: Typically uses port 5061 for secure SIP
- **Mutual authentication**: Both client and server verify identities

### 🎥 Video Encryption Protocols

#### Advanced Encryption Standard (AES)
- **AES-256**: Strong encryption for video streams
- **Real-time processing**: Hardware acceleration for minimal delay
- **Key rotation**: Periodic key changes for enhanced security
- **Compliance**: Meets government and industry standards

#### End-to-End Encryption (E2EE)
- **Definition**: Only communicating parties can decrypt content
- **Implementation**: Client-side encryption before transmission
- **Key exchange**: Secure methods like ECDH (Elliptic Curve Diffie-Hellman)
- **Platforms**: Signal, WhatsApp, some Zoom meetings

### 🛡️ Authentication Mechanisms

#### Multi-Factor Authentication (MFA)
- **Something you know**: Password or PIN
- **Something you have**: Mobile device, hardware token
- **Something you are**: Biometric verification
- **Implementation**: Required for high-security environments

#### Single Sign-On (SSO) Integration
- **SAML**: Security Assertion Markup Language
- **OAuth 2.0**: Authorization framework for modern applications
- **OpenID Connect**: Identity layer on top of OAuth 2.0
- **Benefits**: Centralized authentication, reduced password fatigue

### 📱 Platform-Specific Security Features

#### Zoom Security Controls
- **Waiting rooms**: Host approval before joining
- **Meeting passwords**: Required entry credentials
- **End-to-end encryption**: Available for paid accounts
- **Lock meetings**: Prevent new participants from joining

#### Microsoft Teams Security
- **Azure AD integration**: Enterprise identity management
- **Data loss prevention**: Automatic scanning for sensitive content
- **Guest access controls**: External participant restrictions
- **Compliance recording**: Automated meeting recording for legal requirements

#### Cisco WebEx Security
- **PKI integration**: Certificate-based authentication
- **Network-based recording**: Centralized recording management
- **Admin controls**: Granular permission management
- **Encryption standards**: Government-grade encryption options',
                ],
            ],

            [
                'id' => 6,
                'type' => 'text',
                'difficulty_levels' => 'intermediate',
                'sort_order' => 60,
                'title' => 'Network Security for Communications',
                'content' => [
                    'markdown' => '## Network Infrastructure Security

### 🌐 Network Segmentation for Communications

#### Dedicated Communication VLANs
- **Voice VLAN**: Separate network segment for VoIP traffic
- **QoS priority**: Guaranteed bandwidth and low latency
- **Security isolation**: Separated from data network traffic
- **Access control**: Restricted device access to voice VLAN

#### DMZ Deployment
- **Perimeter placement**: Communication servers in DMZ
- **Firewall protection**: Multiple firewall layers
- **External access**: Secure remote participant connectivity
- **Internal isolation**: Protected from internal network attacks

### 🔥 Firewall Configuration

#### SIP-Aware Firewalls
- **Application layer inspection**: Deep packet inspection for SIP traffic
- **Dynamic port opening**: Automatic RTP port management
- **NAT traversal**: Handling Network Address Translation challenges
- **DoS protection**: Rate limiting and connection monitoring

#### Port Management
- **Standard ports**: SIP (5060/5061), RTP (16384-32767)
- **Custom configurations**: Non-standard ports for security
- **Port restrictions**: Limiting open ports to required services
- **Monitoring**: Traffic analysis for anomaly detection

### 🕷️ Web Application Security

#### Communication Platform Protection
- **Web Application Firewall (WAF)**: Protection against web attacks
- **OWASP Top 10**: Common web application vulnerabilities
- **Input validation**: Preventing injection attacks
- **Session management**: Secure session handling

#### API Security
- **Rate limiting**: Preventing API abuse
- **Authentication tokens**: Secure API access control
- **Input sanitization**: Preventing malicious data injection
- **Logging and monitoring**: API usage tracking

### 📊 Traffic Analysis and Monitoring

#### Network Monitoring Tools
- **Wireshark**: Packet capture and analysis
- **SolarWinds**: Network performance monitoring
- **PRTG**: Bandwidth and availability monitoring
- **Nagios**: Infrastructure monitoring and alerting

#### Security Information and Event Management (SIEM)
- **Log aggregation**: Centralized logging from communication platforms
- **Correlation rules**: Automated threat detection
- **Incident response**: Automated alerting and response
- **Compliance reporting**: Audit trail maintenance',
                ],
            ],

            [
                'id' => 7,
                'type' => 'text',
                'difficulty_levels' => 'intermediate',
                'sort_order' => 70,
                'title' => 'Implementation Best Practices',
                'content' => [
                    'markdown' => '## Security Implementation Strategies

### 🎯 Access Control Implementation

#### Role-Based Access Control (RBAC)
- **User roles**: Admin, moderator, participant, viewer
- **Permission matrices**: Granular control over features
- **Meeting controls**: Host-only privileges for sensitive functions
- **Guest restrictions**: Limited access for external participants

#### Identity Verification
- **Corporate directory integration**: LDAP/Active Directory sync
- **Email domain verification**: Restricting access to corporate domains
- **Phone number verification**: SMS-based identity confirmation
- **Manual approval**: Administrator approval for sensitive meetings

### 🔒 Data Protection Measures

#### Encryption at Rest
- **Recording storage**: Encrypted storage of meeting recordings
- **Chat history**: Secure storage of conversation logs
- **File sharing**: Encrypted document storage
- **Backup encryption**: Secure backup and recovery procedures

#### Data Loss Prevention (DLP)
- **Content scanning**: Automatic detection of sensitive data
- **Policy enforcement**: Blocking unauthorized data sharing
- **Classification**: Automatic data labeling and handling
- **Incident response**: Alerts for policy violations

### 📋 Compliance Requirements

#### Industry Regulations
- **HIPAA**: Healthcare information protection requirements
- **GDPR**: European data protection regulations
- **SOX**: Financial reporting communication requirements
- **FERPA**: Educational record privacy protection

#### Audit and Documentation
- **Access logs**: Detailed participant and access logging
- **Configuration management**: Documented security settings
- **Policy documentation**: Written security procedures
- **Regular reviews**: Periodic security assessment and updates

### 🚨 Incident Response Planning

#### Communication-Specific Incidents
- **Meeting hijacking response**: Immediate containment procedures
- **Data breach protocols**: Notification and investigation procedures
- **Account compromise**: Password reset and access revocation
- **Malware incidents**: Isolation and cleanup procedures

#### Business Continuity
- **Backup communication methods**: Alternative platforms and procedures
- **Disaster recovery**: Communication service restoration procedures
- **Crisis communication**: Emergency notification systems
- **Service availability**: Redundancy and failover planning',
                ],
            ],

            [
                'id' => 8,
                'type' => 'case_study',
                'difficulty_levels' => 'intermediate',
                'sort_order' => 80,
                'title' => 'Scenario: Securing a Merger Discussion',
                'content' => [
                    'scenario' => 'Your company is planning a potential merger with a competitor. The CEO needs to conduct confidential video conferences with the other company\'s executives to discuss terms, financial details, and strategic plans. These discussions are highly sensitive and could significantly impact stock prices if leaked.',
                    'challenge' => 'Design a secure communication setup for these merger discussions that ensures confidentiality, authenticity, and non-repudiation while maintaining usability for executive-level participants.',
                    'requirements' => [
                        'Participants from two different organizations',
                        'External legal counsel participation required',
                        'Screen sharing of financial documents needed',
                        'Recording required for legal documentation',
                        'Meetings may include up to 15 participants',
                        'Some participants will join from mobile devices',
                        'Compliance with SEC regulations required',
                    ],
                    'considerations' => [
                        'What authentication methods would you implement?',
                        'How would you handle external participant access?',
                        'What encryption standards would you require?',
                        'How would you secure the meeting recordings?',
                        'What network security measures are needed?',
                        'How would you prevent unauthorized access?',
                        'What backup communication methods would you establish?',
                    ],
                ],
            ],

            // Level 3: Advanced - Analyzing, Evaluating, Creating
            [
                'id' => 9,
                'type' => 'text',
                'difficulty_levels' => 'advanced',
                'sort_order' => 90,
                'title' => 'Advanced Threat Analysis and Mitigation',
                'content' => [
                    'markdown' => '## Advanced Communication Security Threats

### 🎭 Nation-State and Advanced Persistent Threats (APTs)

#### Sophisticated Attack Vectors
- **Supply chain compromise**: Backdoors in communication software
- **Zero-day exploits**: Previously unknown vulnerabilities in platforms
- **Advanced social engineering**: Highly targeted spear-phishing campaigns
- **Cryptographic attacks**: Quantum computing threats to current encryption

#### Attribution Challenges
- **False flag operations**: Attacks designed to implicate other actors
- **Proxy networks**: Using compromised systems to hide true origins
- **Living off the land**: Using legitimate tools for malicious purposes
- **Traffic analysis resistance**: Advanced obfuscation techniques

### 🔬 Deep Packet Inspection (DPI) and Traffic Analysis

#### Metadata Exploitation
- **Communication patterns**: Who talks to whom and when
- **Location tracking**: IP geolocation and movement patterns
- **Behavioral analysis**: Communication frequency and duration patterns
- **Network topology mapping**: Understanding organizational structure

#### Side-Channel Attacks
- **Timing analysis**: Inferring information from communication timing
- **Traffic volume analysis**: Determining content based on data size
- **Frequency analysis**: Pattern recognition in encrypted communications
- **Power analysis**: Hardware-based attack vectors

### 🧬 AI and Machine Learning Threats

#### Deepfake Technology
- **Voice synthesis**: AI-generated voice impersonation
- **Video manipulation**: Real-time face replacement in video calls
- **Detection challenges**: Increasingly sophisticated fake content
- **Countermeasures**: Biometric verification and behavioral analysis

#### Automated Attack Systems
- **Intelligent reconnaissance**: AI-powered target identification
- **Adaptive attacks**: Machine learning-based attack optimization
- **Scale amplification**: Automated mass targeting capabilities
- **Evasion techniques**: AI-powered security bypass methods

### 🛡️ Advanced Defense Strategies

#### Zero Trust Architecture for Communications
- **Never trust, always verify**: Continuous authentication and authorization
- **Micro-segmentation**: Granular network access controls
- **Behavior-based authentication**: Continuous user behavior monitoring
- **Device attestation**: Cryptographic device identity verification

#### Quantum-Safe Cryptography
- **Post-quantum algorithms**: Resistance to quantum computing attacks
- **Hybrid approaches**: Combining classical and post-quantum methods
- **Migration strategies**: Transitioning to quantum-safe systems
- **Timeline considerations**: Preparing for quantum threat emergence',
                ],
            ],

            [
                'id' => 10,
                'type' => 'text',
                'difficulty_levels' => 'advanced',
                'sort_order' => 100,
                'title' => 'Enterprise Architecture and Strategic Planning',
                'content' => [
                    'markdown' => '## Strategic Communication Security Architecture

### 🏗️ Enterprise Communication Architecture

#### Hybrid Cloud Integration
- **Multi-cloud strategies**: Avoiding vendor lock-in and ensuring resilience
- **On-premises integration**: Seamless hybrid environment connectivity
- **Data sovereignty**: Controlling data location and jurisdiction
- **Scalability planning**: Accommodating organizational growth

#### API-First Design
- **Microservices architecture**: Modular and scalable communication services
- **Integration capabilities**: Third-party application connectivity
- **Custom development**: Tailored communication solutions
- **Security orchestration**: Automated security response integration

### 📊 Risk Assessment and Management

#### Quantitative Risk Analysis
- **Business impact assessment**: Financial impact of communication breaches
- **Threat probability calculations**: Statistical threat analysis
- **Cost-benefit analysis**: Security investment optimization
- **Return on security investment (ROSI)**: Measuring security value

#### Threat Modeling Methodologies
- **STRIDE analysis**: Systematic threat identification
- **PASTA methodology**: Process for Attack Simulation and Threat Analysis
- **OCTAVE**: Operationally Critical Threat, Asset, and Vulnerability Evaluation
- **Custom frameworks**: Organization-specific threat modeling

### 🎯 Security Metrics and KPIs

#### Technical Metrics
- **Incident response time**: Mean time to detection and response
- **Encryption coverage**: Percentage of communications encrypted
- **Authentication success rates**: MFA adoption and success metrics
- **Vulnerability management**: Patch application timeliness

#### Business Metrics
- **User adoption rates**: Security feature utilization
- **Productivity impact**: Security overhead on business operations
- **Compliance metrics**: Regulatory requirement adherence
- **Training effectiveness**: Security awareness and compliance

### 🔄 Continuous Improvement

#### Security Maturity Models
- **NIST Cybersecurity Framework**: Identify, Protect, Detect, Respond, Recover
- **ISO 27001**: Information security management systems
- **Custom maturity assessments**: Organization-specific security evaluation
- **Benchmarking**: Industry comparison and best practice adoption

#### Innovation Integration
- **Emerging technology assessment**: Evaluating new communication technologies
- **Pilot programs**: Safe testing of new security solutions
- **Vendor evaluation**: Comprehensive security vendor assessment
- **Technology roadmaps**: Long-term security technology planning',
                ],
            ],

            [
                'id' => 11,
                'type' => 'text',
                'difficulty_levels' => 'advanced',
                'sort_order' => 110,
                'title' => 'Regulatory Compliance and Legal Considerations',
                'content' => [
                    'markdown' => '## Legal and Compliance Framework

### ⚖️ Global Regulatory Landscape

#### Data Protection Regulations
- **GDPR (EU)**: Right to be forgotten, data minimization, consent management
- **CCPA (California)**: Consumer privacy rights and data handling requirements
- **PIPEDA (Canada)**: Personal information protection and electronic documents
- **Lei Geral de Proteção de Dados (Brazil)**: Brazilian data protection law

#### Industry-Specific Requirements
- **Financial Services**: SOX, PCI DSS, FFIEC guidelines
- **Healthcare**: HIPAA, HITECH Act, medical device regulations
- **Government**: FISMA, FedRAMP, FIPS 140-2 requirements
- **Education**: FERPA, COPPA, state-specific student privacy laws

### 📝 Documentation and Evidence Management

#### Legal Hold Procedures
- **Communication preservation**: Litigation readiness requirements
- **E-discovery compliance**: Electronic evidence collection procedures
- **Chain of custody**: Maintaining evidence integrity
- **Retention policies**: Legal and business requirement balance

#### Audit Trail Requirements
- **Comprehensive logging**: Who, what, when, where documentation
- **Tamper-evident systems**: Cryptographic audit trail protection
- **Regular audits**: Internal and external compliance verification
- **Remediation tracking**: Corrective action documentation

### 🌍 Cross-Border Communication Security

#### Data Localization Requirements
- **Data residency**: Country-specific data storage requirements
- **Transfer mechanisms**: Adequacy decisions, standard contractual clauses
- **Encryption requirements**: In-transit and at-rest protection mandates
- **Sovereignty considerations**: Government access and control requirements

#### International Cooperation
- **Mutual legal assistance treaties (MLATs)**: Cross-border investigation cooperation
- **Safe harbor agreements**: Data transfer framework protection
- **Diplomatic considerations**: International incident response coordination
- **Standardization efforts**: Global security standard harmonization

### 🔍 Forensic Considerations

#### Digital Evidence Collection
- **Communication metadata**: Participant, timing, and location information
- **Content preservation**: Message, voice, and video recording procedures
- **Technical analysis**: Network traffic and system log analysis
- **Expert testimony**: Technical expert preparation and presentation

#### Incident Investigation
- **Timeline reconstruction**: Communication-based incident analysis
- **Attribution analysis**: Determining attack sources and methods
- **Impact assessment**: Business and legal consequence evaluation
- **Lessons learned**: Process improvement and prevention strategies',
                ],
            ],

            [
                'id' => 12,
                'type' => 'case_study',
                'difficulty_levels' => 'advanced',
                'sort_order' => 120,
                'title' => 'Case Study: Global Financial Institution Communication Security',
                'content' => [
                    'case_study' => 'A multinational investment bank with 50,000 employees across 25 countries needs to redesign their communication security architecture. They handle confidential client information, execute high-value transactions, and must comply with regulations in multiple jurisdictions. Recent security incidents include attempted insider trading through compromised communications and nation-state espionage targeting merger discussions.',
                    'background' => [
                        'Multiple communication platforms in use (legacy and modern)',
                        'BYOD policy allowing personal devices for work communications',
                        'High-frequency trading requiring ultra-low latency communications',
                        'Regulatory requirements: SOX, MiFID II, GDPR, and local banking regulations',
                        'Recent $50M fine for communication compliance failures',
                        'Board mandate for comprehensive security overhaul within 18 months',
                    ],
                    'challenges' => [
                        'Balancing security requirements with business agility',
                        'Managing legacy system integration and migration',
                        'Ensuring global compliance across different regulatory frameworks',
                        'Maintaining ultra-low latency for trading communications',
                        'Managing costs while improving security posture',
                        'Training 50,000 employees on new security procedures',
                    ],
                    'requirements' => [
                        'Design a comprehensive communication security architecture',
                        'Develop implementation timeline and risk mitigation strategies',
                        'Create compliance framework for multiple jurisdictions',
                        'Establish incident response procedures for communication security',
                        'Design monitoring and audit capabilities',
                        'Plan user training and change management strategies',
                    ],
                    'deliverables' => [
                        'Executive summary with ROI analysis',
                        'Technical architecture diagrams and specifications',
                        'Risk assessment and mitigation strategies',
                        'Implementation timeline with critical milestones',
                        'Compliance mapping and gap analysis',
                        'Incident response playbooks',
                        'Training program design and rollout plan',
                        'Success metrics and monitoring framework',
                    ],
                ],
            ],

            [
                'id' => 13,
                'type' => 'assignment',
                'difficulty_levels' => 'advanced',
                'sort_order' => 130,
                'title' => 'Strategic Reflection: Future of Communication Security',
                'content' => [
                    'reflection_prompts' => [
                        'How will quantum computing impact current communication encryption standards, and what strategic decisions should organizations make now to prepare?',
                        'What are the implications of AI-powered attacks on communication security, and how should defense strategies evolve?',
                        'How do you balance the competing requirements of security, privacy, compliance, and usability in communication system design?',
                        'What role should zero-trust principles play in communication security architecture, and how do you implement them practically?',
                        'How will the shift to remote and hybrid work permanently change communication security requirements and priorities?',
                        'What are the strategic considerations for organizations choosing between cloud-based and on-premises communication solutions?',
                    ],
                    'strategic_questions' => [
                        'If you were designing a communication security strategy for a Fortune 500 company, what would be your top three priorities and why?',
                        'How would you convince executive leadership to invest in advanced communication security measures beyond basic compliance requirements?',
                        'What metrics would you use to demonstrate the business value of communication security investments?',
                        'How would you approach communication security for a merger between two organizations with different security cultures and technologies?',
                    ],
                ],
            ],
        ];

        foreach ($blocks as $block) {
            StudyNoteBlock::create([
                'study_note_id' => $studyNoteId,
                'type' => $block['type'],
                'difficulty_levels' => $block['difficulty_level'],
                'sort_order' => $block['sort_order'],
                'title' => $block['title'],
                'content' => json_encode($block['content']),
                'metadata' => json_encode([
                    'key_concepts' => $this->extractKeyConcepts($block),
                    'learning_objectives' => $this->getLearningObjectives($block['difficulty_level']),
                ]),
            ]);
        }

        $this->command->info('✓ D4L3T1: Voice, Video & Collaboration Security seeded successfully');
    }

    private function estimateReadingTime(array $block): int
    {
        $baseTime = match ($block['type']) {
            'text' => 8,
            'knowledge_check' => 5,
            'scenario' => 12,
            'case_study' => 25,
            'reflection' => 15,
            default => 10
        };

        return match ($block['difficulty_level']) {
            'beginner' => $baseTime,
            'intermediate' => (int) ($baseTime * 1.3),
            'advanced' => (int) ($baseTime * 1.8),
            default => $baseTime
        };
    }

    private function extractKeyConcepts(array $block): array
    {
        return match ($block['difficulty_level']) {
            'beginner' => [
                'Communication Security Basics',
                'Voice and Video Threats',
                'Platform Security Features',
                'Basic Encryption Concepts',
            ],
            'intermediate' => [
                'SRTP and TLS Protocols',
                'Network Segmentation',
                'Access Control Implementation',
                'Compliance Requirements',
            ],
            'advanced' => [
                'Advanced Threat Analysis',
                'Zero Trust Architecture',
                'Quantum-Safe Cryptography',
                'Strategic Risk Management',
            ],
            default => []
        };
    }

    private function getLearningObjectives(string $difficultyLevel): array
    {
        return match ($difficultyLevel) {
            'beginner' => [
                'Identify common communication security threats',
                'Understand basic encryption and authentication concepts',
                'Recognize security features in popular platforms',
                'Explain the importance of secure communications',
            ],
            'intermediate' => [
                'Implement secure communication protocols',
                'Configure platform security settings',
                'Design network security for communications',
                'Develop incident response procedures',
            ],
            'advanced' => [
                'Analyze complex communication security threats',
                'Design enterprise communication architectures',
                'Evaluate regulatory compliance requirements',
                'Create strategic security frameworks',
            ],
            default => []
        };
    }
}
