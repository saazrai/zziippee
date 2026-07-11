# Plan: Vendors / Courses / Domains / Topics Schema

## Context

The platform needs a structured catalogue of cybersecurity certification vendors (ISC2, CompTIA, ISACA, etc.), their courses (CISSP, Security+, CISM, etc.), and the exam domains/topics for each course. A `user_course_enrollments` table will let users select which certification they are studying for, driving personalised diagnostic assessments.

This plan is a self-contained TODO list for an AI agent to execute from top to bottom with no ambiguity.

---

## Conventions to Follow

- All new models extend `App\Models\BaseModel` (not `Model`)
- Declare `protected $fillable` explicitly on every model (existing pattern from `QuestionType`, `Bloom`)
- `is_active` and `sort_order` must be in `$fillable` for `scopeActive()` and `scopeOrdered()` to function
- `slug` must be in `$fillable` for `getRouteKeyName()` slug routing to work
- Seeders use `DB::table('…')->insert([…])` bulk-array style (follow `QuestionTypesSeeder`)
- Migration timestamps: use prefix `2026_04_02` with suffixes `_000001` → `_000005`
- Anonymous migration classes (`return new class extends Migration`)

---

## Phase 1 — Migrations (create in this exact order)

### TODO 1.1 — `database/migrations/2026_04_02_000001_create_vendors_table.php`

```php
Schema::create('vendors', function (Blueprint $table) {
    $table->id();
    $table->string('name')->unique();
    $table->string('slug')->unique();
    $table->string('code', 20)->unique();          // e.g. ISC2, COMPTIA, ISACA
    $table->text('description')->nullable();
    $table->string('website')->nullable();
    $table->string('logo_url')->nullable();
    $table->boolean('is_active')->default(true);
    $table->unsignedSmallInteger('sort_order')->default(0);
    $table->timestamps();

    $table->index('is_active');
    $table->index('sort_order');
});
```

### TODO 1.2 — `database/migrations/2026_04_02_000002_create_courses_table.php`

```php
Schema::create('courses', function (Blueprint $table) {
    $table->id();
    $table->foreignId('vendor_id')->constrained('vendors')->cascadeOnDelete();
    $table->string('name');
    $table->string('slug')->unique();
    $table->string('code', 20)->unique();          // e.g. CISSP, SECPLUS, CISM
    $table->text('description')->nullable();
    $table->string('level', 50)->nullable();       // e.g. Associate, Professional, Expert
    $table->unsignedSmallInteger('exam_duration_minutes')->nullable();
    $table->unsignedSmallInteger('passing_score')->nullable();    // 0-1000 or percentage
    $table->unsignedSmallInteger('total_questions')->nullable();
    $table->boolean('is_active')->default(true);
    $table->unsignedSmallInteger('sort_order')->default(0);
    $table->timestamps();

    $table->index('vendor_id');
    $table->index('is_active');
    $table->index('sort_order');
});
```

### TODO 1.3 — `database/migrations/2026_04_02_000003_create_domains_table.php`

```php
Schema::create('domains', function (Blueprint $table) {
    $table->id();
    $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
    $table->string('name');
    $table->string('slug');
    $table->text('description')->nullable();
    $table->unsignedTinyInteger('weight_percentage')->default(0);  // 0-100
    $table->unsignedSmallInteger('sort_order')->default(0);
    $table->boolean('is_active')->default(true);
    $table->timestamps();

    $table->unique(['course_id', 'slug']);
    $table->index('course_id');
    $table->index('sort_order');
});
```

### TODO 1.4 — `database/migrations/2026_04_02_000004_create_topics_table.php`

```php
Schema::create('topics', function (Blueprint $table) {
    $table->id();
    $table->foreignId('domain_id')->constrained('domains')->cascadeOnDelete();
    $table->string('name');
    $table->string('slug');
    $table->text('description')->nullable();
    $table->unsignedSmallInteger('sort_order')->default(0);
    $table->boolean('is_active')->default(true);
    $table->timestamps();

    $table->unique(['domain_id', 'slug']);
    $table->index('domain_id');
    $table->index('sort_order');
});
```

### TODO 1.5 — `database/migrations/2026_04_02_000005_create_user_course_enrollments_table.php`

```php
Schema::create('user_course_enrollments', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
    $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
    $table->timestamp('enrolled_at')->useCurrent();
    $table->enum('status', ['active', 'paused', 'completed', 'withdrawn'])->default('active');
    $table->timestamps();

    $table->unique(['user_id', 'course_id']);   // one active enrolment per course
    $table->index('user_id');
    $table->index('course_id');
    $table->index('status');
});
```

---

## Phase 2 — Models

### TODO 2.1 — `app/Models/Vendor.php`

```php
class Vendor extends BaseModel
{
    protected $fillable = [
        'name', 'slug', 'code', 'description',
        'website', 'logo_url', 'is_active', 'sort_order',
    ];

    // relationships
    public function courses(): HasMany  // hasMany(Course::class)
}
```

### TODO 2.2 — `app/Models/Course.php`

```php
class Course extends BaseModel
{
    protected $fillable = [
        'vendor_id', 'name', 'slug', 'code', 'description',
        'level', 'exam_duration_minutes', 'passing_score',
        'total_questions', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'exam_duration_minutes' => 'integer',
        'passing_score' => 'integer',
        'total_questions' => 'integer',
    ];

    // relationships
    public function vendor(): BelongsTo        // belongsTo(Vendor::class)
    public function domains(): HasMany         // hasMany(Domain::class)
    public function enrollments(): HasMany     // hasMany(UserCourseEnrollment::class)
}
```

### TODO 2.3 — `app/Models/Domain.php`

```php
class Domain extends BaseModel
{
    protected $fillable = [
        'course_id', 'name', 'slug', 'description',
        'weight_percentage', 'sort_order', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'weight_percentage' => 'integer',
    ];

    // relationships
    public function course(): BelongsTo     // belongsTo(Course::class)
    public function topics(): HasMany       // hasMany(Topic::class)
}
```

### TODO 2.4 — `app/Models/Topic.php`

```php
class Topic extends BaseModel
{
    protected $fillable = [
        'domain_id', 'name', 'slug', 'description',
        'sort_order', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    // relationships
    public function domain(): BelongsTo     // belongsTo(Domain::class)
}
```

### TODO 2.5 — `app/Models/UserCourseEnrollment.php`

```php
class UserCourseEnrollment extends BaseModel
{
    protected $fillable = [
        'user_id', 'course_id', 'enrolled_at', 'status',
    ];

    protected $casts = [
        'enrolled_at' => 'datetime',
    ];

    // relationships
    public function user(): BelongsTo       // belongsTo(User::class)
    public function course(): BelongsTo     // belongsTo(Course::class)
}
```

---

## Phase 3 — Factories

### TODO 3.1 — `database/factories/VendorFactory.php`

States needed: `inactive()`

```php
'name'        => fake()->unique()->company(),
'slug'        => // Str::slug of name
'code'        => fake()->unique()->lexify('???'),
'description' => fake()->sentence(),
'website'     => fake()->url(),
'logo_url'    => null,
'is_active'   => true,
'sort_order'  => fake()->numberBetween(0, 100),
```

### TODO 3.2 — `database/factories/CourseFactory.php`

States needed: `inactive()`

```php
'vendor_id'              => Vendor::factory(),
'name'                   => fake()->unique()->words(3, true),
'slug'                   => // Str::slug of name
'code'                   => fake()->unique()->lexify('????'),
'description'            => fake()->paragraph(),
'level'                  => fake()->randomElement(['Associate', 'Professional', 'Expert']),
'exam_duration_minutes'  => fake()->randomElement([120, 150, 180, 240]),
'passing_score'          => fake()->numberBetween(60, 80),
'total_questions'        => fake()->randomElement([100, 125, 150, 175]),
'is_active'              => true,
'sort_order'             => fake()->numberBetween(0, 100),
```

### TODO 3.3 — `database/factories/UserCourseEnrollmentFactory.php`

States needed: `paused()`, `completed()`, `withdrawn()`

```php
'user_id'     => User::factory(),
'course_id'   => Course::factory(),
'enrolled_at' => fake()->dateTimeBetween('-1 year', 'now'),
'status'      => 'active',
```

---

## Phase 4 — Seeders (exact data)

### TODO 4.1 — `database/seeders/VendorSeeder.php`

Insert these rows using `DB::table('vendors')->insert([…])`:

```
| sort | code     | name       | website        |
|------|----------|------------|----------------|
| 1    | ISC2     | ISC2       | isc2.org       |
| 2    | COMPTIA  | CompTIA    | comptia.org    |
| 3    | ISACA    | ISACA      | isaca.org      |
| 4    | ECCOUN   | EC-Council | eccouncil.org  |
| 5    | GIAC     | GIAC       | giac.org       |
```

Slugs: `isc2`, `comptia`, `isaca`, `ec-council`, `giac`

Use `now()` for `created_at` and `updated_at` on all seeder rows.

---

### TODO 4.2 — `database/seeders/CourseSeeder.php`

Look up vendor IDs by `code` (not hardcoded integers). Use `Vendor::where('code', 'ISC2')->value('id')` pattern.

Insert these courses:

**ISC2 courses:**
```
code=CISSP  | name=Certified Information Systems Security Professional | level=Professional | duration=180 | passing=700 | questions=125 | sort=1
code=CCSP   | name=Certified Cloud Security Professional               | level=Professional | duration=180 | passing=700 | questions=125 | sort=2
code=SSCP   | name=Systems Security Certified Practitioner             | level=Associate    | duration=180 | passing=700 | questions=125 | sort=3
code=CC     | name=Certified in Cybersecurity                          | level=Entry        | duration=120 | passing=700 | questions=100 | sort=4
```

**CompTIA courses:**
```
code=SECPLUS | name=CompTIA Security+       | level=Associate    | duration=90  | passing=750 | questions=90  | sort=1
code=CYSA    | name=CompTIA CySA+           | level=Professional | duration=165 | passing=750 | questions=85  | sort=2
code=CASP    | name=CompTIA CASP+           | level=Expert       | duration=165 | passing=null| questions=90  | sort=3
code=PENTEST | name=CompTIA PenTest+        | level=Professional | duration=165 | passing=750 | questions=85  | sort=4
code=NETPLUS | name=CompTIA Network+        | level=Associate    | duration=90  | passing=720 | questions=90  | sort=5
```

**ISACA courses:**
```
code=CISM   | name=Certified Information Security Manager                    | level=Professional | duration=240 | passing=450 | questions=150 | sort=1
code=CISA   | name=Certified Information Systems Auditor                     | level=Professional | duration=240 | passing=450 | questions=150 | sort=2
code=CRISC  | name=Certified in Risk and Information Systems Control         | level=Professional | duration=240 | passing=450 | questions=150 | sort=3
code=CGEIT  | name=Certified in the Governance of Enterprise IT             | level=Professional | duration=240 | passing=450 | questions=150 | sort=4
code=CDPSE  | name=Certified Data Privacy Solutions Engineer                | level=Professional | duration=120 | passing=450 | questions=120 | sort=5
```

**EC-Council courses:**
```
code=CEH    | name=Certified Ethical Hacker               | level=Professional | duration=240 | passing=70 | questions=125 | sort=1
code=CHFI   | name=Computer Hacking Forensic Investigator | level=Professional | duration=240 | passing=70 | questions=150 | sort=2
```

**GIAC courses:**
```
code=GSEC   | name=GIAC Security Essentials          | level=Associate    | duration=300 | passing=73 | questions=180 | sort=1
code=GPEN   | name=GIAC Penetration Tester           | level=Professional | duration=180 | passing=74 | questions=115 | sort=2
```

Slugs: generate with `Str::slug($name)` in the seeder.

---

### TODO 4.3 — `database/seeders/DomainSeeder.php`

Look up course IDs by `code`. Insert domains for all 16 courses. Full domain data:

**CISSP** (course_code=CISSP):
```
sort=1 | name=Security and Risk Management          | weight=16
sort=2 | name=Asset Security                        | weight=10
sort=3 | name=Security Architecture and Engineering | weight=13
sort=4 | name=Communication and Network Security    | weight=13
sort=5 | name=Identity and Access Management        | weight=13
sort=6 | name=Security Assessment and Testing       | weight=12
sort=7 | name=Security Operations                   | weight=13
sort=8 | name=Software Development Security         | weight=10
```

**CCSP** (course_code=CCSP):
```
sort=1 | name=Cloud Concepts, Architecture and Design    | weight=17
sort=2 | name=Cloud Data Security                        | weight=20
sort=3 | name=Cloud Platform and Infrastructure Security | weight=17
sort=4 | name=Cloud Application Security                 | weight=17
sort=5 | name=Cloud Security Operations                  | weight=16
sort=6 | name=Legal, Risk and Compliance                 | weight=13
```

**SSCP** (course_code=SSCP):
```
sort=1 | name=Security Operations and Administration | weight=16
sort=2 | name=Access Controls                        | weight=15
sort=3 | name=Risk Identification, Monitoring and Analysis | weight=15
sort=4 | name=Incident Response and Recovery         | weight=13
sort=5 | name=Cryptography                           | weight=10
sort=6 | name=Network and Communications Security    | weight=16
sort=7 | name=Systems and Application Security       | weight=15
```

**CC** (course_code=CC):
```
sort=1 | name=Security Principles                   | weight=26
sort=2 | name=Business Continuity, Disaster Recovery and Incident Response | weight=10
sort=3 | name=Access Controls                       | weight=22
sort=4 | name=Network Security                      | weight=24
sort=5 | name=Security Operations                   | weight=18
```

**Security+** (course_code=SECPLUS):
```
sort=1 | name=General Security Concepts                      | weight=12
sort=2 | name=Threats, Vulnerabilities, and Mitigations     | weight=22
sort=3 | name=Security Architecture                         | weight=18
sort=4 | name=Security Operations                           | weight=28
sort=5 | name=Security Program Management and Oversight     | weight=20
```

**CySA+** (course_code=CYSA):
```
sort=1 | name=Security Operations                           | weight=33
sort=2 | name=Vulnerability Management                     | weight=30
sort=3 | name=Incident Response and Management             | weight=22
sort=4 | name=Reporting and Communication                  | weight=15
```

**CASP+** (course_code=CASP):
```
sort=1 | name=Security Architecture                        | weight=29
sort=2 | name=Security Operations                         | weight=30
sort=3 | name=Security Engineering and Cryptography       | weight=26
sort=4 | name=Governance, Risk, and Compliance            | weight=15
```

**PenTest+** (course_code=PENTEST):
```
sort=1 | name=Planning and Scoping                         | weight=14
sort=2 | name=Information Gathering and Vulnerability Scanning | weight=22
sort=3 | name=Attacks and Exploits                        | weight=30
sort=4 | name=Reporting and Communication                 | weight=18
sort=5 | name=Tools and Code Analysis                     | weight=16
```

**Network+** (course_code=NETPLUS):
```
sort=1 | name=Networking Concepts                          | weight=23
sort=2 | name=Network Implementation                      | weight=20
sort=3 | name=Network Operations                          | weight=17
sort=4 | name=Network Security                            | weight=20
sort=5 | name=Network Troubleshooting                     | weight=20
```

**CISM** (course_code=CISM):
```
sort=1 | name=Information Security Governance              | weight=17
sort=2 | name=Information Security Risk Management        | weight=20
sort=3 | name=Information Security Program                | weight=33
sort=4 | name=Incident Management                         | weight=30
```

**CISA** (course_code=CISA):
```
sort=1 | name=Information System Auditing Process                              | weight=21
sort=2 | name=Governance and Management of IT                                  | weight=17
sort=3 | name=Information Systems Acquisition, Development and Implementation  | weight=12
sort=4 | name=Information Systems Operations and Business Resilience           | weight=23
sort=5 | name=Protection of Information Assets                                 | weight=27
```

**CRISC** (course_code=CRISC):
```
sort=1 | name=Organizational Governance       | weight=26
sort=2 | name=IT Risk Assessment              | weight=20
sort=3 | name=Risk Response and Reporting     | weight=32
sort=4 | name=Information Technology and Security | weight=22
```

**CGEIT** (course_code=CGEIT):
```
sort=1 | name=Governance of Enterprise IT     | weight=40
sort=2 | name=IT Resources                   | weight=15
sort=3 | name=Benefits Realization           | weight=26
sort=4 | name=Risk Optimization              | weight=10
sort=5 | name=Resource Optimization          | weight=9
```

**CDPSE** (course_code=CDPSE):
```
sort=1 | name=Privacy Governance             | weight=34
sort=2 | name=Privacy Architecture           | weight=36
sort=3 | name=Data Lifecycle                 | weight=30
```

**CEH** (course_code=CEH):
```
sort=1  | name=Introduction to Ethical Hacking      | weight=6
sort=2  | name=Footprinting and Reconnaissance      | weight=6
sort=3  | name=Scanning Networks                    | weight=6
sort=4  | name=Enumeration                          | weight=6
sort=5  | name=Vulnerability Analysis               | weight=6
sort=6  | name=System Hacking                       | weight=6
sort=7  | name=Malware Threats                      | weight=6
sort=8  | name=Sniffing                             | weight=6
sort=9  | name=Social Engineering                   | weight=6
sort=10 | name=Denial-of-Service                    | weight=6
sort=11 | name=Session Hijacking                    | weight=5
sort=12 | name=Evading IDS, Firewalls and Honeypots | weight=5
sort=13 | name=Hacking Web Servers                  | weight=5
sort=14 | name=Hacking Web Applications             | weight=5
sort=15 | name=SQL Injection                        | weight=5
sort=16 | name=Hacking Wireless Networks            | weight=5
sort=17 | name=Hacking Mobile Platforms             | weight=5
sort=18 | name=IoT and OT Hacking                   | weight=5
sort=19 | name=Cloud Computing                      | weight=3
sort=20 | name=Cryptography                         | weight=3
```

**CHFI** (course_code=CHFI):
```
sort=1 | name=Computer Forensics in Today's World        | weight=10
sort=2 | name=Computer Forensics Investigation Process   | weight=10
sort=3 | name=Understanding Hard Disks and File Systems  | weight=10
sort=4 | name=Data Acquisition and Duplication           | weight=10
sort=5 | name=Defeating Anti-Forensics Techniques        | weight=10
sort=6 | name=Windows Forensics                          | weight=15
sort=7 | name=Linux and Mac Forensics                    | weight=10
sort=8 | name=Network Forensics                          | weight=10
sort=9 | name=Malware Forensics                          | weight=10
sort=10| name=Dark Web and Cloud Forensics               | weight=5
```

**GSEC** (course_code=GSEC):
```
sort=1 | name=Networking Concepts                        | weight=15
sort=2 | name=Defense in Depth                           | weight=20
sort=3 | name=Access Controls and Password Management   | weight=15
sort=4 | name=Cryptography                               | weight=15
sort=5 | name=Incident Handling and Response             | weight=20
sort=6 | name=Security Policy                            | weight=15
```

**GPEN** (course_code=GPEN):
```
sort=1 | name=Penetration Testing Methodology            | weight=20
sort=2 | name=Reconnaissance and Open-Source Intelligence| weight=15
sort=3 | name=Scanning and Exploitation                  | weight=25
sort=4 | name=Password Attacks                           | weight=15
sort=5 | name=Post-Exploitation and Pivoting             | weight=25
```

Slugs: generate with `Str::slug($name)` within the seeder loop.

---

### TODO 4.4 — `database/seeders/TopicSeeder.php`

Look up domain IDs by joining course code + domain sort_order (or domain name). Insert topics. Minimum 4 topics per domain for CISSP and Security+; minimum 3 for all others.

**CISSP topics (by domain name):**

*Security and Risk Management:*
- Security governance principles
- Compliance and legal requirements
- Professional ethics and code of conduct
- Risk management concepts and frameworks
- Threat modelling methodologies
- Business continuity planning

*Asset Security:*
- Data classification and ownership
- Data retention and destruction policies
- Privacy protection requirements
- Asset handling requirements

*Security Architecture and Engineering:*
- Security models and frameworks
- Cryptography principles and algorithms
- Physical security controls
- Secure design principles (least privilege, fail-safe defaults)
- Vulnerabilities in web and mobile systems

*Communication and Network Security:*
- Network protocols and architecture (OSI, TCP/IP)
- Secure network components (firewalls, IDS/IPS)
- Wireless network security
- Secure communication channels
- Network attacks and countermeasures

*Identity and Access Management:*
- Identification, authentication and authorisation
- Identity management implementation
- Access control attacks and mitigations
- Identity federation and SSO
- Privileged access management

*Security Assessment and Testing:*
- Assessment and test strategies
- Security control testing techniques
- Vulnerability assessment and penetration testing
- Log reviews and security audits
- Software testing (code review, dynamic analysis)

*Security Operations:*
- Investigations and forensics
- Incident response and management
- Disaster recovery and business continuity
- Personnel security controls
- Physical and environmental security

*Software Development Security:*
- SDLC and DevSecOps
- Application security controls
- Secure coding guidelines
- Database security
- Assessing software security effectiveness

**Security+ topics (by domain):**

*General Security Concepts:*
- Security controls categories and types
- Basic cryptography concepts
- Public Key Infrastructure (PKI)
- Authentication protocols

*Threats, Vulnerabilities, and Mitigations:*
- Malware types and indicators
- Social engineering techniques
- Application and cloud vulnerabilities
- Threat intelligence sources

*Security Architecture:*
- Enterprise security architecture
- Infrastructure and cloud security design
- Network segmentation and zero trust
- Resilience and recovery design

*Security Operations:*
- Identity and access management operations
- Alert and monitoring tools
- Incident response procedures
- Digital forensics techniques
- Endpoint and application hardening

*Security Program Management and Oversight:*
- Risk management processes
- Compliance and privacy regulations
- Data governance concepts
- Security awareness and training

**CISM topics (by domain):**

*Information Security Governance:*
- Security strategy development and alignment
- Governance frameworks (COBIT, ISO 27001)
- Roles and responsibilities

*Information Security Risk Management:*
- Risk assessment methodologies
- Risk treatment options
- Third-party risk management

*Information Security Program:*
- Program resources and budget management
- Security awareness and training programs
- Security metrics and reporting

*Incident Management:*
- Incident classification and escalation
- Investigation and evidence handling
- Business continuity and recovery plans

**CISA topics (by domain):**

*Information System Auditing Process:*
- Audit standards, guidelines and codes of ethics
- Risk-based audit planning
- Audit evidence collection and evaluation

*Governance and Management of IT:*
- IT governance frameworks
- IT strategy and policy management
- IT performance monitoring

*IS Acquisition, Development and Implementation:*
- Project governance and management controls
- System development lifecycle controls
- Change management controls

*IS Operations and Business Resilience:*
- IT service management
- Database management controls
- Backup and recovery controls

*Protection of Information Assets:*
- Information asset security frameworks
- Network and infrastructure security
- Access control management

**CRISC topics (by domain):**

*Organizational Governance:*
- Governance frameworks and principles
- Organizational structure and roles
- Enterprise risk management

*IT Risk Assessment:*
- Risk identification techniques
- Risk analysis and evaluation
- Risk register management

*Risk Response and Reporting:*
- Risk response options
- Control design and implementation
- Risk reporting and communication

*Information Technology and Security:*
- IT infrastructure controls
- Information security concepts
- Business continuity management

For remaining courses (CCSP, SSCP, CC, CySA+, CASP+, PenTest+, Network+, CGEIT, CDPSE, CEH, CHFI, GSEC, GPEN): generate 3–4 realistic topics per domain using the domain names as context. Topics should match real exam blueprints.

---

## Phase 5 — DatabaseSeeder Update

### TODO 5.1 — Modify `database/seeders/DatabaseSeeder.php`

Add the four new seeders **after** `QuestionTypesSeeder::class`:

```php
$this->call([
    RolesAndPermissionsSeeder::class,
    AdminUserSeeder::class,
    BloomSeeder::class,
    QuestionTypesSeeder::class,
    VendorSeeder::class,         // <-- new
    CourseSeeder::class,         // <-- new (depends on vendors)
    DomainSeeder::class,   // <-- new (depends on courses)
    TopicSeeder::class,    // <-- new (depends on domains)
]);
```

---

## Phase 6 — User Model Update

### TODO 6.1 — Modify `app/Models/User.php`

Add two relationships after the existing `diagnostics()` relationship:

```php
public function courseEnrollments(): HasMany
{
    return $this->hasMany(UserCourseEnrollment::class);
}

public function enrolledCourses(): BelongsToMany
{
    return $this->belongsToMany(Course::class, 'user_course_enrollments')
                ->withPivot('status', 'enrolled_at')
                ->withTimestamps();
}
```

---

## Verification

After all tasks are complete, run:

```bash
# Fresh migration + seed
php artisan migrate:fresh --seed

# Verify row counts
php artisan tinker --execute="
  echo 'Vendors: ' . \App\Models\Vendor::count() . PHP_EOL;
  echo 'Courses: ' . \App\Models\Course::count() . PHP_EOL;
  echo 'Domains: ' . \App\Models\Domain::count() . PHP_EOL;
  echo 'Topics: '  . \App\Models\Topic::count() . PHP_EOL;
"

# Expected: Vendors=5, Courses=16, Domains=~100+, Topics=~300+

# Run the full test suite to ensure no regressions
./vendor/bin/pest
```

---

## File Summary

| # | File | Action |
|---|------|--------|
| 1 | `database/migrations/2026_04_02_000001_create_vendors_table.php` | CREATE |
| 2 | `database/migrations/2026_04_02_000002_create_courses_table.php` | CREATE |
| 3 | `database/migrations/2026_04_02_000003_create_domains_table.php` | CREATE |
| 4 | `database/migrations/2026_04_02_000004_create_topics_table.php` | CREATE |
| 5 | `database/migrations/2026_04_02_000005_create_user_course_enrollments_table.php` | CREATE |
| 6 | `app/Models/Vendor.php` | CREATE |
| 7 | `app/Models/Course.php` | CREATE |
| 8 | `app/Models/Domain.php` | CREATE |
| 9 | `app/Models/Topic.php` | CREATE |
| 10 | `app/Models/UserCourseEnrollment.php` | CREATE |
| 11 | `database/factories/VendorFactory.php` | CREATE |
| 12 | `database/factories/CourseFactory.php` | CREATE |
| 13 | `database/factories/UserCourseEnrollmentFactory.php` | CREATE |
| 14 | `database/seeders/VendorSeeder.php` | CREATE |
| 15 | `database/seeders/CourseSeeder.php` | CREATE |
| 16 | `database/seeders/DomainSeeder.php` | CREATE |
| 17 | `database/seeders/TopicSeeder.php` | CREATE |
| 18 | `database/seeders/DatabaseSeeder.php` | MODIFY — append 4 seeder calls |
| 19 | `app/Models/User.php` | MODIFY — add 2 relationships |
