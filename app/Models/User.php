<?php

namespace App\Models;

use App\Services\PrivacyConsentService;
use Carbon\Carbon;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\Permission\Traits\HasRoles;

/**
 * @property int $login_count
 * @property Carbon|null $last_login_at
 */
class User extends Authenticatable implements Auditable, MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, HasRoles, Notifiable, \OwenIt\Auditing\Auditable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'country_code',
        'password',
        'password_set_at',
        'google_id',
        'avatar',
        'email_verified_at',
        'ui_preferences',
        'is_active',
        'last_login_at',
        'login_count',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'two_factor_confirmed_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'password_set_at' => 'datetime',
            'ui_preferences' => 'array',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
            'login_count' => 'integer',
            'two_factor_secret' => 'encrypted',
            'two_factor_recovery_codes' => 'encrypted:array',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }

    /**
     * Audit configuration
     *
     * @var array<int, string>
     */
    protected $auditExclude = [
        'password',
        'remember_token',
        'email_verified_at',
    ];

    protected bool $auditStrict = true;

    /**
     * Find a user by email address
     */
    public static function findByEmail(string $email): ?self
    {
        return static::where('email', $email)->first();
    }

    /**
     * Privacy consent relationship
     *
     * @return HasMany<PrivacyConsent, $this>
     */
    public function privacyConsents(): HasMany
    {
        return $this->hasMany(PrivacyConsent::class);
    }

    /**
     * Privacy settings relationship
     *
     * @return HasOne<PrivacySetting, $this>
     */
    public function privacySetting(): HasOne
    {
        return $this->hasOne(PrivacySetting::class);
    }

    /**
     * User course enrollments relationship
     *
     * @return HasMany<Enrollment, $this>
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * User orders relationship
     *
     * @return HasMany<Order, $this>
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Enrolled courses relationship
     *
     * @return BelongsToMany<Course, $this>
     */
    public function enrolledCourses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'enrollments')
            ->withPivot('status', 'enrolled_at')
            ->withTimestamps();
    }

    /**
     * User course enrollments (alias for admin controller).
     *
     * @return HasMany<Enrollment, $this>
     */
    public function courseEnrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Whether the user has confirmed MFA enrollment (ASVS 5.0 V6.3.3).
     */
    public function hasTwoFactorEnabled(): bool
    {
        return $this->two_factor_confirmed_at !== null;
    }

    /**
     * Whether this user knows a real password they can confirm with. False for
     * OAuth-only signups, which are assigned an unguessable random password
     * (see SocialAuthController, AdminUserSeeder) — sensitive settings actions
     * should skip the current_password check for these users rather than lock
     * them out of a credential they can never know.
     */
    public function hasUsablePassword(): bool
    {
        return $this->password_set_at !== null;
    }

    public function hasAccessToProduct(Product $product): bool
    {
        return OrderItem::query()
            ->where('product_id', $product->id)
            ->whereHas('order', function ($query) {
                $query->where('user_id', $this->id)
                    ->where('status', Order::STATUS_PAID);
            })
            ->exists();
    }

    /**
     * Check whether user has paid access to a course.
     */
    public function hasAccessToCourse(Course $course): bool
    {
        return OrderItem::query()
            ->whereHas('product', fn ($q) => $q->where('course_id', $course->id))
            ->whereHas('order', function ($query) {
                $query->where('user_id', $this->id)
                    ->where('status', Order::STATUS_PAID);
            })
            ->exists();
    }

    /**
     * Get user's consent status for cookie banner
     *
     * @return array{consent_given: bool, consent_date: mixed, categories: array{strictly_necessary: bool, functional: bool, analytics: bool, marketing: bool}}
     */
    public function getConsentStatus(): array
    {
        return app(PrivacyConsentService::class)->getConsentStatus($this);
    }

    /**
     * Check if user has given privacy policy consent (mandatory)
     */
    public function hasGivenPrivacyConsent(): bool
    {
        return app(PrivacyConsentService::class)->hasGivenPrivacyConsent($this);
    }

    /**
     * Check if user needs to provide consent (legacy - for cookie consent)
     *
     * @deprecated Use hasGivenPrivacyConsent() for privacy policy consent
     */
    public function needsConsent(): bool
    {
        return app(PrivacyConsentService::class)->needsConsent($this);
    }
}
