<?php

namespace Database\Seeders\StudyNotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D3L3T4_ApplicationArchitecturesSeeder extends Seeder
{
    /**
     * Domain 3, Lesson 5, Topic 2: Modern Application Architecture Vulnerabilities
     * (Microservices, Containerization, Serverless)
     *
     * Enhanced version covering vulnerability assessment and mitigation
     * for modern application architectures with cloud-native security patterns.
     */
    public function run(): void
    {
        $this->command->info('Seeding Domain 3, Lesson 3: Application Architectures Vulnerabilities...');

        // Find the topic by code - Application Architectures covers Containerization, Microservices, and Serverless
        // We'll use Microservices as the primary topic for this comprehensive seeder
        $topicId = $this->getTopicIdByCode('Microservices');
        if (! $topicId) {
            $this->command->error('❌ Topic Microservices not found. Please run CISSPSeeder first.');

            return;
        }

        // Create study note
        $studyNoteId = $this->createStudyNote(
            $topicId,
            'Modern Application Architecture Vulnerabilities: Microservices, Containers & Serverless',
            'Master vulnerability assessment and mitigation strategies for modern application architectures including microservices, containerization, and serverless computing environments.'
        );

        // Study Note Blocks
        $studyNoteBlocks = [
            // Introduction: Introduction to Modern Application Architectures
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '# Modern Application Architecture Vulnerabilities

## Learning Objectives

By the end of this topic, you will be able to:

🎯 **Foundational Goals:**
- **Define** the characteristics and components of modern application architectures
- **Identify** unique security challenges introduced by cloud-native patterns
- **Understand** the shared responsibility model in modern application security

🔗 **Microservices Goals:**
- **Assess** API security vulnerabilities and service-to-service communication risks
- **Analyze** service mesh security and inter-service authentication challenges
- **Evaluate** distributed tracing and monitoring requirements for security

📦 **Container Goals:**
- **Assess** container runtime vulnerabilities and escape techniques
- **Analyze** image security and supply chain risks
- **Design** secure container orchestration and networking architectures

⚡ **Serverless Goals:**
- **Assess** function-as-a-service security vulnerabilities
- **Evaluate** event-driven architecture security patterns
- **Create** secure serverless application designs with proper isolation

---

## Modern Application Architecture Evolution

### 🏗️ From Monoliths to Microservices

**Traditional Monolithic Architecture:**
```
┌─────────────────────────────────┐
│         MONOLITHIC APP          │
│                                 │
│  UI Layer                       │
│  Business Logic                 │
│  Data Access Layer              │
│  Database                       │
│                                 │
│  Single Deployment Unit        │
│  Shared Database               │
│  Tight Coupling               │
└─────────────────────────────────┘
```

**Modern Microservices Architecture:**
```
┌─────────┐    ┌─────────┐    ┌─────────┐
│Service A│◄──►│Service B│◄──►│Service C│
│   API   │    │   API   │    │   API   │
│   DB    │    │   DB    │    │   DB    │
└─────────┘    └─────────┘    └─────────┘
     ▲              ▲              ▲
     │              │              │
┌─────────────────────────────────────────┐
│          API Gateway / Service Mesh     │
└─────────────────────────────────────────┘
```

### 📊 Architecture Comparison and Security Implications

| Aspect | Monolithic | Microservices | Containers | Serverless |
|--------|------------|---------------|------------|------------|
| **Deployment** | Single unit | Multiple services | Containerized apps | Functions |
| **Scaling** | Vertical | Horizontal per service | Container orchestration | Auto-scaling |
| **Attack Surface** | Single, large | Multiple, distributed | Container + orchestrator | Function + platform |
| **Network Traffic** | Internal calls | Service-to-service | Pod-to-pod | Event-driven |
| **Data Security** | Shared database | Service-owned data | Volume security | Ephemeral data |
| **Monitoring** | Centralized logs | Distributed tracing | Container metrics | Function logs |

### 🚨 New Security Challenge Categories

**1. Distributed Security Boundaries:**
- **Trust boundaries** multiply with each service
- **Network segmentation** becomes more complex
- **Identity propagation** across service calls
- **Data consistency** across distributed transactions

**2. Dynamic Infrastructure:**
- **Ephemeral resources** that scale up and down
- **Auto-scaling** can amplify security issues
- **Configuration drift** across multiple deployments
- **Patch management** across diverse environments

**3. Increased Complexity:**
- **Service dependencies** create cascading failure points
- **Communication patterns** multiply potential attack vectors
- **Orchestration platforms** introduce new vulnerabilities
- **DevOps integration** blurs security responsibilities

### 💡 Key Security Principles for Modern Architectures

**Zero Trust Architecture:**
- **Never trust, always verify** every service interaction
- **Least privilege access** for service-to-service communication
- **Continuous monitoring** of all application components
- **Defense in depth** across all architectural layers

**Security by Design:**
- **Secure defaults** in all configuration templates
- **Security controls** built into CI/CD pipelines
- **Automated security testing** throughout development lifecycle
- **Security as code** with infrastructure automation

---',
                ]),
                'sort_order' => 1,
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Block 2: Microservices Vulnerabilities
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## Microservices Architecture Vulnerabilities

### 🔗 Microservices Security Architecture

**Core Components and Attack Surfaces:**
```
┌─────────────────────────────────────────────────────────┐
│                   API Gateway                           │ ← External Attack Surface
├─────────────────────────────────────────────────────────┤
│              Service Mesh / Load Balancer               │ ← Internal Routing
├─────────────────────────────────────────────────────────┤
│  Service A  │  Service B  │  Service C  │  Service D    │ ← Business Logic
├─────────────────────────────────────────────────────────┤
│     DB A    │     DB B    │  Cache C    │   Queue D     │ ← Data Layer
└─────────────────────────────────────────────────────────┘
```

### 🎯 Critical Microservices Vulnerabilities

#### 1. **API Security Vulnerabilities**

**API Gateway Weaknesses:**
- **Authentication bypass**: Weak or missing API authentication
- **Authorization flaws**: Improper access control between services
- **Rate limiting bypass**: Overwhelming services with excessive requests
- **Input validation**: Insufficient validation at gateway level

**OWASP API Security Top 10:**
```
1. Broken Object Level Authorization
   ↓
2. Broken User Authentication
   ↓
3. Excessive Data Exposure
   ↓
4. Lack of Resources & Rate Limiting
   ↓
5. Broken Function Level Authorization
   ↓
6. Mass Assignment
   ↓
7. Security Misconfiguration
   ↓
8. Injection
   ↓
9. Improper Assets Management
   ↓
10. Insufficient Logging & Monitoring
```

#### 2. **Service-to-Service Communication Vulnerabilities**

**Inter-Service Authentication:**
- **Missing mutual TLS**: Unencrypted service-to-service communication
- **Weak service identity**: Services impersonating other services
- **Token propagation**: JWT tokens leaked or misused across services
- **Certificate management**: Expired or compromised service certificates

**Service Mesh Security Issues:**
- **Sidecar proxy vulnerabilities**: Exploiting Envoy, Istio, or Linkerd proxies
- **Control plane compromise**: Attacking service mesh management components
- **Traffic interception**: Man-in-the-middle attacks within the mesh
- **Policy enforcement bypass**: Circumventing security policies

#### 3. **Data Consistency and Transaction Vulnerabilities**

**Distributed Transaction Issues:**
- **ACID property violations**: Inconsistent data across services
- **Race conditions**: Concurrent access to shared resources
- **Saga pattern failures**: Incomplete compensating transactions
- **Event sourcing vulnerabilities**: Replay attacks on event streams

**Data Exposure Risks:**
- **Over-fetching**: APIs returning more data than necessary
- **Cross-service data leakage**: Sensitive data crossing service boundaries
- **Logging sensitive data**: PII exposed in distributed logs
- **Cache poisoning**: Manipulating shared cache systems

### 🛡️ Microservices Security Architecture

#### **Service Identity and Authentication**

**Service Identity Management:**
- **X.509 certificates**: PKI-based service authentication
- **OAuth 2.0 / JWT**: Token-based service authorization
- **Service accounts**: Platform-specific identity management
- **mTLS (Mutual TLS)**: Bidirectional authentication and encryption

**API Security Controls:**
```
Request Flow with Security Controls:

Client Request
     ↓
WAF (Web Application Firewall)
     ↓
API Gateway (Authentication, Rate Limiting)
     ↓
Service Mesh (mTLS, Authorization Policies)
     ↓
Target Service (Input Validation, Business Logic)
     ↓
Database (Data Access Controls)
```

#### **Monitoring and Observability**

**Distributed Tracing:**
- **Request correlation**: Track requests across service boundaries
- **Performance monitoring**: Identify bottlenecks and anomalies
- **Security event correlation**: Connect security events across services
- **Dependency mapping**: Understand service relationships and trust boundaries

**Security Monitoring:**
- **Centralized logging**: Aggregate logs from all microservices
- **Anomaly detection**: Identify unusual patterns in service behavior
- **Threat intelligence**: Correlate attacks across service instances
- **Incident response**: Coordinate response across distributed systems

### 🔧 Microservices Security Implementation

#### **Secure Development Practices**

**API-First Security:**
- **OpenAPI specifications**: Define security requirements in API schemas
- **Contract testing**: Verify security contracts between services
- **API versioning**: Secure evolution of service interfaces
- **Backward compatibility**: Maintain security across API versions

**Service Isolation:**
- **Network policies**: Kubernetes NetworkPolicies or similar controls
- **Resource limits**: Prevent resource exhaustion attacks
- **Fault isolation**: Prevent cascading failures across services
- **Circuit breakers**: Protect services from downstream failures

#### **DevSecOps Integration**

**Security in CI/CD:**
- **Static analysis**: Scan service code for security vulnerabilities
- **Dynamic testing**: API security testing in development environments
- **Container scanning**: Security analysis of service container images
- **Deployment verification**: Validate security configuration during deployment

**Infrastructure as Code Security:**
- **Terraform/CloudFormation**: Secure infrastructure provisioning
- **Helm charts**: Secure Kubernetes application deployment
- **Policy as code**: Automated enforcement of security policies
- **Compliance scanning**: Continuous compliance verification

### 💡 Microservices Security Best Practices

**Design Patterns:**
- **Backend for Frontend (BFF)**: Tailored APIs for different clients
- **Strangler Fig**: Gradual migration with security controls
- **Bulkhead**: Isolate critical services from non-critical ones
- **Timeout and Retry**: Prevent cascade failures and resource exhaustion

**Operational Security:**
- **Service discovery**: Secure registration and discovery mechanisms
- **Load balancing**: Security-aware traffic distribution
- **Health checks**: Secure monitoring of service availability
- **Graceful degradation**: Maintain security during partial system failures

---',
                ]),
                'sort_order' => 2,
                'difficulty_levels' => json_encode(['intermediate', 'advanced']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Block 3: Container Security Vulnerabilities
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Container Security Vulnerabilities

### 📦 Container Architecture and Attack Surface

**Container Technology Stack:**
```
┌─────────────────────────────────────────┐
│            Application Layer            │ ← Application vulnerabilities
├─────────────────────────────────────────┤
│            Container Runtime            │ ← Runtime vulnerabilities
│        (Docker, containerd, CRI-O)     │
├─────────────────────────────────────────┤
│         Container Orchestration         │ ← Orchestration vulnerabilities
│        (Kubernetes, Docker Swarm)      │
├─────────────────────────────────────────┤
│             Host Operating System       │ ← Host kernel vulnerabilities
└─────────────────────────────────────────┘
```

### 🎯 Container-Specific Vulnerabilities

#### 1. **Container Escape Vulnerabilities**

**Kernel Exploitation:**
- **Privileged containers**: Containers running with excessive privileges
- **Capability abuse**: Misuse of Linux capabilities for privilege escalation
- **Namespace escape**: Breaking out of container isolation boundaries
- **Cgroup bypass**: Circumventing resource control mechanisms

**Runtime Vulnerabilities:**
- **Docker daemon attacks**: Exploiting Docker API or daemon vulnerabilities
- **Container runtime CVEs**: Known vulnerabilities in containerd, runc, etc.
- **Mount point abuse**: Exploiting bind mounts and volume configurations
- **Device access**: Unauthorized access to host devices

**Common Escape Techniques:**
```
Privileged Container Escape:
1. Start privileged container
2. Mount host filesystem
3. Chroot to host filesystem
4. Execute commands on host

Capability-based Escape:
1. Container with SYS_ADMIN capability
2. Create new mount namespace
3. Mount host devices
4. Access host filesystem
```

#### 2. **Image Security Vulnerabilities**

**Base Image Vulnerabilities:**
- **Outdated base images**: Using images with known vulnerabilities
- **Supply chain attacks**: Compromised base images from registries
- **Malicious packages**: Trojanized packages in container images
- **Secrets in images**: Hardcoded credentials or API keys

**Image Composition Issues:**
- **Unnecessary software**: Additional attack surface from unused packages
- **Privilege escalation**: SUID binaries or weak file permissions
- **Configuration drift**: Images diverging from security baselines
- **Layer security**: Sensitive data exposed in intermediate layers

#### 3. **Orchestration Platform Vulnerabilities**

**Kubernetes Security Issues:**
- **API server vulnerabilities**: Exploiting Kubernetes API weaknesses
- **RBAC misconfigurations**: Overly permissive role-based access controls
- **Pod security policies**: Weak or missing pod security constraints
- **Network policy gaps**: Insufficient network segmentation

**Container Networking Vulnerabilities:**
- **CNI plugin vulnerabilities**: Container Network Interface security flaws
- **Service mesh bypass**: Circumventing security policies in service mesh
- **Load balancer exposure**: Unintended exposure of internal services
- **DNS manipulation**: Exploiting container DNS resolution

### 🛡️ Container Security Architecture

#### **Image Security Controls**

**Secure Image Pipeline:**
```
Development → Build → Scan → Sign → Store → Deploy
     ↓          ↓      ↓      ↓       ↓       ↓
  Secure    Base     Vuln   Image   Secure  Runtime
   Code     Image   Scan   Signing Registry Security
```

**Image Scanning and Analysis:**
- **Vulnerability scanning**: Tools like Clair, Twistlock, Aqua Security
- **Static analysis**: Code analysis within container images
- **Compliance scanning**: Policy compliance verification
- **License scanning**: Open source license compliance

**Image Registry Security:**
- **Access controls**: Authentication and authorization for image access
- **Image signing**: Digital signatures for image integrity verification
- **Vulnerability databases**: Integration with CVE databases
- **Admission controllers**: Kubernetes admission control for secure images

#### **Runtime Security Controls**

**Container Runtime Security:**
- **Security profiles**: AppArmor, SELinux, seccomp profiles
- **Resource limits**: CPU, memory, disk, and network constraints
- **Read-only filesystems**: Preventing runtime file modifications
- **Non-root execution**: Running containers with non-privileged users

**Network Security:**
- **Network policies**: Kubernetes NetworkPolicies for traffic control
- **Service mesh**: Istio, Linkerd for encrypted service communication
- **Ingress security**: Secure external access to container applications
- **Pod-to-pod encryption**: mTLS for inter-pod communication

### 🔧 Container Security Implementation

#### **Kubernetes Security Hardening**

**Pod Security Standards:**
```yaml
# Pod Security Policy Example
apiVersion: policy/v1beta1
kind: PodSecurityPolicy
metadata:
  name: restricted
spec:
  privileged: false
  allowPrivilegeEscalation: false
  requiredDropCapabilities:
    - ALL
  volumes:
    - 'configMap'
    - 'emptyDir'
    - 'projected'
    - 'secret'
    - 'downwardAPI'
    - 'persistentVolumeClaim'
  runAsUser:
    rule: 'MustRunAsNonRoot'
  seLinux:
    rule: 'RunAsAny'
  fsGroup:
    rule: 'RunAsAny'
```

**RBAC Implementation:**
- **Principle of least privilege**: Minimal permissions for service accounts
- **Role segregation**: Separate roles for different functions
- **Regular audit**: Periodic review of RBAC configurations
- **Service account security**: Secure handling of service account tokens

#### **Container Monitoring and Response**

**Runtime Security Monitoring:**
- **Behavioral analysis**: Monitoring container behavior for anomalies
- **File integrity monitoring**: Detecting unauthorized file changes
- **Network traffic analysis**: Monitoring for suspicious network activity
- **Process monitoring**: Tracking process execution within containers

**Incident Response:**
- **Container forensics**: Analyzing compromised containers
- **Image rollback**: Reverting to known-good container images
- **Cluster isolation**: Isolating compromised nodes or namespaces
- **Log analysis**: Investigating security events across the container platform

### 💡 Container Security Best Practices

**Development Security:**
- **Minimal base images**: Use distroless or minimal base images
- **Multi-stage builds**: Separate build and runtime environments
- **Secret management**: External secret management systems
- **Security scanning**: Integrate security scanning into CI/CD pipelines

**Operational Security:**
- **Regular updates**: Keep container runtime and orchestration platform updated
- **Security policies**: Implement and enforce container security policies
- **Network segmentation**: Isolate container workloads appropriately
- **Backup and recovery**: Secure backup strategies for containerized applications

**Compliance and Governance:**
- **Policy enforcement**: Automated enforcement of security policies
- **Audit logging**: Comprehensive logging of container-related activities
- **Compliance scanning**: Regular compliance verification
- **Risk assessment**: Ongoing risk assessment of container infrastructure

---",
                ]),
                'sort_order' => 3,
                'difficulty_levels' => json_encode(['intermediate', 'advanced']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Block 4: Serverless Security Vulnerabilities
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Serverless Computing Vulnerabilities

### ⚡ Serverless Architecture and Security Model

**Serverless Computing Stack:**
```
┌─────────────────────────────────────────┐
│         Function Code (Your Code)      │ ← Application vulnerabilities
├─────────────────────────────────────────┤
│      Function Runtime Environment      │ ← Runtime vulnerabilities
│        (Node.js, Python, Java)         │
├─────────────────────────────────────────┤
│       Serverless Platform Service      │ ← Platform vulnerabilities
│     (AWS Lambda, Azure Functions)      │
├─────────────────────────────────────────┤
│      Cloud Provider Infrastructure     │ ← Infrastructure (provider managed)
└─────────────────────────────────────────┘
```

**Shared Responsibility Model:**
- **Cloud Provider**: Infrastructure, platform runtime, scaling, patching
- **Developer**: Function code, dependencies, configuration, access controls

### 🎯 Serverless-Specific Vulnerabilities

#### 1. **Function-Level Vulnerabilities**

**Injection Attacks:**
- **Code injection**: Exploiting dynamic code execution in functions
- **Command injection**: OS command execution through function inputs
- **SQL injection**: Database attacks through function database calls
- **NoSQL injection**: Attacks on NoSQL databases used by functions

**Insecure Function Configuration:**
- **Excessive permissions**: Functions with unnecessary cloud service permissions
- **Environment variable exposure**: Sensitive data in environment variables
- **Function timeout abuse**: Long-running functions consuming resources
- **Memory exhaustion**: Functions consuming excessive memory resources

#### 2. **Event-Driven Architecture Vulnerabilities**

**Event Source Vulnerabilities:**
- **Event injection**: Malicious events triggering unauthorized function execution
- **Event replay attacks**: Replaying events to cause duplicate processing
- **Event source spoofing**: Impersonating legitimate event sources
- **Cross-event contamination**: Events affecting unintended functions

**Serverless API Gateway Issues:**
- **API Gateway misconfiguration**: Unintended public exposure of functions
- **Authentication bypass**: Weak or missing API authentication
- **CORS misconfiguration**: Cross-origin resource sharing vulnerabilities
- **Rate limiting bypass**: Overwhelming functions with excessive requests

#### 3. **Dependency and Supply Chain Vulnerabilities**

**Third-Party Dependencies:**
- **Vulnerable packages**: Using packages with known security vulnerabilities
- **Supply chain attacks**: Compromised packages in function dependencies
- **Dependency confusion**: Attacks exploiting package name confusion
- **Transitive dependencies**: Vulnerabilities in indirect dependencies

**Function Packaging Issues:**
- **Secrets in deployment packages**: Hardcoded credentials in function packages
- **Overprivileged dependencies**: Packages with unnecessary permissions
- **Package size optimization**: Security vs. performance trade-offs
- **Version pinning**: Using outdated or vulnerable package versions

### 🛡️ Serverless Security Architecture

#### **Function Security Controls**

**Identity and Access Management:**
```
Function Execution Role:
┌─────────────────────────────────────┐
│  Function → Execution Role          │
│     ↓                               │
│  AWS IAM / Azure AD Permissions     │
│     ↓                               │
│  Cloud Services (S3, DynamoDB)     │
└─────────────────────────────────────┘
```

**Function Security Configuration:**
- **Least privilege principle**: Minimal necessary permissions for functions
- **Environment variable encryption**: Encrypted storage of sensitive configuration
- **VPC configuration**: Network isolation for functions requiring private access
- **Dead letter queues**: Secure handling of failed function executions

#### **Event Security and Validation**

**Input Validation and Sanitization:**
- **Event schema validation**: Validating event structure and content
- **Input sanitization**: Cleaning and validating user inputs
- **Type checking**: Ensuring data types match expected formats
- **Size limitations**: Preventing oversized payloads

**Event Source Security:**
- **Event source authentication**: Verifying legitimate event sources
- **Message integrity**: Ensuring events haven't been tampered with
- **Event encryption**: Encrypting sensitive data in events
- **Audit logging**: Comprehensive logging of event processing

### 🔧 Serverless Security Implementation

#### **Secure Development Practices**

**Function Code Security:**
```python
# Secure Serverless Function Example
import json
import boto3
from botocore.exceptions import ClientError
import logging

# Configure logging
logger = logging.getLogger()
logger.setLevel(logging.INFO)

def lambda_handler(event, context):
    try:
        # Input validation
        if 'user_id' not in event:
            raise ValueError('Missing required parameter: user_id')
        
        user_id = str(event['user_id']).strip()
        if not user_id.isalnum():
            raise ValueError('Invalid user_id format')
        
        # Use least privilege AWS client
        dynamodb = boto3.resource('dynamodb')
        table = dynamodb.Table('users')
        
        # Secure database operation
        response = table.get_item(
            Key={'user_id': user_id},
            ProjectionExpression='user_id, email, #name',
            ExpressionAttributeNames={'#name': 'name'}
        )
        
        # Secure response
        return {
            'statusCode': 200,
            'body': json.dumps({
                'user': response.get('Item', {})
            })
        }
        
    except ValueError as e:
        logger.error(f'Validation error: {str(e)}')
        return {
            'statusCode': 400,
            'body': json.dumps({'error': 'Invalid input'})
        }
    except ClientError as e:
        logger.error(f'AWS error: {str(e)}')
        return {
            'statusCode': 500,
            'body': json.dumps({'error': 'Internal server error'})
        }
```

**Dependency Management:**
- **Vulnerability scanning**: Regular scanning of function dependencies
- **Automated updates**: Automated security updates for dependencies
- **License compliance**: Ensuring compliance with open source licenses
- **Minimal dependencies**: Using only necessary packages

#### **Deployment Security**

**CI/CD Pipeline Security:**
- **Static analysis**: Code security analysis before deployment
- **Dynamic testing**: Security testing of deployed functions
- **Infrastructure as code**: Secure deployment configuration management
- **Secret management**: Secure handling of deployment secrets

**Function Monitoring:**
- **Performance monitoring**: Tracking function execution metrics
- **Error monitoring**: Comprehensive error tracking and alerting
- **Security monitoring**: Monitoring for security-related events
- **Cost monitoring**: Preventing unexpected billing from attacks

### 💡 Serverless Security Best Practices

**OWASP Serverless Top 10:**
```
1. Injection vulnerabilities
2. Broken authentication
3. Insecure serverless deployment configuration
4. Over-privileged function permissions
5. Inadequate function monitoring and logging
6. Insecure third-party dependencies
7. Insecure application secrets storage
8. Denial of service attacks
9. Improper exception handling and verbose error messages
10. Functions with business logic processing unsafe user input
```

**Architecture Security:**
- **Function isolation**: Proper isolation between different functions
- **Event-driven security**: Secure design of event-driven workflows
- **API security**: Comprehensive API security for serverless endpoints
- **Data protection**: Encryption and access controls for serverless data

**Operational Security:**
- **Regular security reviews**: Periodic assessment of serverless security posture
- **Incident response**: Procedures for responding to serverless security incidents
- **Compliance monitoring**: Continuous compliance verification
- **Vendor management**: Security oversight of serverless platform providers

---",
                ]),
                'sort_order' => 4,
                'difficulty_levels' => json_encode(['intermediate', 'advanced']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Block 5: Integration and Modern Architecture Security Summary
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## Modern Architecture Security Integration

### 🔗 Cross-Architecture Vulnerability Patterns

#### **Common Attack Scenarios**

**Scenario 1: Microservices-to-Container Compromise**
```
1. API Gateway Bypass → Microservice Compromise
   ↓
2. Service-to-Service Lateral Movement
   ↓
3. Container Escape via Privileged Service
   ↓
4. Host System Compromise
   ↓
5. Cluster-wide Attack Propagation
```

**Scenario 2: Serverless-to-Traditional System Attack**
```
1. Serverless Function Injection → Cloud Service Access
   ↓
2. Overprivileged Function → Data Store Compromise
   ↓
3. Credential Harvesting → Traditional Infrastructure Access
   ↓
4. Legacy System Exploitation
```

#### **Supply Chain Attack Vectors**

**Container Supply Chain:**
- **Base image tampering**: Compromised base images in registries
- **Package manager attacks**: Malicious packages in npm, PyPI, Maven
- **Build system compromise**: CI/CD pipeline infiltration
- **Registry poisoning**: Malicious images in container registries

**Serverless Supply Chain:**
- **Function layer attacks**: Compromised runtime layers
- **Dependency confusion**: Exploiting package naming conflicts
- **Event source manipulation**: Compromising event delivery systems
- **Platform API abuse**: Exploiting cloud provider APIs

### 🛡️ Integrated Security Architecture

#### **Defense in Depth for Modern Applications**

**Layer 1: Perimeter and Network Security**
```
CDN/WAF → API Gateway → Load Balancer → Service Mesh
   ↓           ↓            ↓              ↓
DDoS Prot.  Auth/AuthZ   TLS Term.     mTLS/Policies
```

**Layer 2: Application Security**
```
Input Valid. → Business Logic → Output Encoding → Error Handling
     ↓              ↓              ↓               ↓
 Schema Val.   Access Ctrl.    Data Protect.   Info Leakage
```

**Layer 3: Runtime Security**
```
Container Sec. → Function Sec. → Process Mon. → Anomaly Det.
      ↓              ↓             ↓              ↓
  Capabilities   Permissions   Behavior      ML Detection
```

**Layer 4: Data Security**
```
Encryption → Access Control → Data Loss Prev. → Audit Logging
    ↓            ↓               ↓                ↓
Rest/Transit  RBAC/ABAC      DLP Policies    Comprehensive
```

#### **Zero Trust Implementation**

**Identity-Centric Security:**
- **Service identity**: Every service has cryptographic identity
- **Workload identity**: Containers and functions have unique identities
- **User identity**: Strong authentication for all users
- **Device identity**: Device certificates for endpoint access

**Policy-Driven Access:**
- **Micro-segmentation**: Granular network access controls
- **API policies**: Fine-grained API access policies
- **Data policies**: Attribute-based data access controls
- **Compliance policies**: Automated policy enforcement

### 🔧 Comprehensive Security Monitoring

#### **Observability and Security**

**Modern Monitoring Stack:**
```
┌─────────────────────────────────────────────┐
│              Security Dashboard             │
├─────────────────────────────────────────────┤
│  Metrics  │   Logs    │   Traces   │ Events │
├─────────────────────────────────────────────┤
│ Prometheus│ ELK Stack │   Jaeger   │  SIEM  │
├─────────────────────────────────────────────┤
│         Microservices, Containers,          │
│              Serverless Apps                │
└─────────────────────────────────────────────┘
```

**Security Event Correlation:**
- **Distributed tracing**: Security events across service boundaries
- **Log aggregation**: Centralized logging from all architecture components
- **Metrics correlation**: Performance and security metric relationships
- **Alert orchestration**: Coordinated response across platforms

#### **Threat Detection and Response**

**AI/ML-Powered Security:**
- **Behavioral analysis**: Machine learning for anomaly detection
- **Threat intelligence**: External threat data integration
- **Automated response**: AI-driven incident response
- **Predictive security**: Proactive threat prevention

**Security Automation:**
- **Policy as code**: Automated security policy enforcement
- **Vulnerability management**: Automated scanning and remediation
- **Compliance monitoring**: Continuous compliance verification
- **Incident orchestration**: Automated incident response workflows

### 📊 Security Maturity Assessment

#### **Maturity Levels for Modern Architectures**

**Level 1: Basic Security**
- ✅ Basic authentication and authorization
- ✅ Network firewalls and basic monitoring
- ✅ Manual security testing and deployment
- ✅ Basic incident response procedures

**Level 2: Managed Security**
- ✅ Automated security scanning in CI/CD
- ✅ Centralized logging and monitoring
- ✅ Service mesh with basic policies
- ✅ Container security scanning

**Level 3: Advanced Security**
- ✅ Zero trust architecture implementation
- ✅ AI/ML-powered threat detection
- ✅ Automated security remediation
- ✅ Comprehensive security automation

**Level 4: Optimized Security**
- ✅ Predictive security and threat prevention
- ✅ Full security automation and orchestration
- ✅ Advanced behavioral analytics
- ✅ Continuous security optimization

### 🎯 Summary: Modern Architecture Security

**Key Takeaways:**

**Microservices Security:**
- ✅ Focus on API security and service-to-service communication
- ✅ Implement comprehensive observability and monitoring
- ✅ Design for failure and security incident containment

**Container Security:**
- ✅ Secure the entire container lifecycle from build to runtime
- ✅ Implement defense in depth across all container layers
- ✅ Monitor for container escape and privilege escalation

**Serverless Security:**
- ✅ Apply security at the function and event level
- ✅ Manage dependencies and supply chain security
- ✅ Implement proper IAM and access controls

**Integrated Security:**
- ✅ Design security architecture for modern application patterns
- ✅ Implement zero trust principles across all architectures
- ✅ Maintain comprehensive monitoring and incident response

**Next Steps**: This foundation in modern application architecture security prepares you for understanding cloud and virtualized systems, where these patterns are deployed at scale with additional infrastructure considerations.

---',
                ]),
                'sort_order' => 5,
                'difficulty_levels' => json_encode(['advanced']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Insert study note blocks
        foreach ($studyNoteBlocks as $index => $block) {
            try {
                DB::table('study_note_blocks')->insert($block);
                $this->command->info('✓ Inserted block '.($index + 1));
            } catch (\Exception $e) {
                $this->command->error('❌ Failed to insert block '.($index + 1).': '.$e->getMessage());
            }
        }

        $this->command->info('✓ D3L5T2 Modern Application Architecture Vulnerabilities seeding completed successfully!');
    }

    /**
     * Get topic ID by code
     */
    private function getTopicIdByCode(string $code): ?int
    {
        return DB::table('topics')->where('code', $code)->value('id');
    }

    /**
     * Create study note and return ID
     */
    private function createStudyNote(int $topicId, string $title, string $description): string
    {
        $studyNoteData = [
            'studynoteable_type' => 'App\\Models\\Topic',
            'studynoteable_id' => $topicId,
            'title' => $title,
            'content' => json_encode([
                'description' => $description,
                'learning_objectives' => [
                    'Assess API security vulnerabilities in microservices architectures',
                    'Evaluate container security risks and escape techniques',
                    'Analyze serverless function vulnerabilities and event-driven security',
                    'Design integrated security architectures for modern applications',
                    'Implement zero trust principles across distributed systems',
                    'Create comprehensive monitoring and response strategies',
                ],
                'prerequisites' => [
                    'Understanding of traditional application security',
                    'Knowledge of cloud computing fundamentals',
                    'Familiarity with API security concepts',
                    'Basic understanding of containerization technologies',
                ],
                'difficulty_levels' => ['beginner', 'intermediate', 'advanced'],
            ]),
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        return DB::table('study_notes')->insertGetId($studyNoteData, 'study_note_id');
    }
}
