<?php

namespace App\Models;

use App\Enums\EnrollmentStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;

class Enrollment extends BaseModel implements Auditable
{
    use AuditableTrait;

    protected $fillable = [
        'user_id',
        'course_id',
        'product_id',
        'product_price_id',
        'order_id',
        'status',
        'purchased_at',
        'completed_at',
        'revoked_at',
        'expires_at',
    ];

    protected $casts = [
        'purchased_at' => 'datetime',
        'completed_at' => 'datetime',
        'revoked_at' => 'datetime',
        'expires_at' => 'datetime',
        'status' => EnrollmentStatus::class,
    ];

    /**
     * Get the user who enrolled in this course.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the course that this enrollment is for.
     *
     * @return BelongsTo<Course, $this>
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the order for this enrollment.
     *
     * @return BelongsTo<Order, $this>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the product for this enrollment.
     *
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the price point for this enrollment.
     *
     * @return BelongsTo<ProductPrice, $this>
     */
    public function productPrice(): BelongsTo
    {
        return $this->belongsTo(ProductPrice::class);
    }

    /**
     * Scope a query to only include active enrollments.
     *
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /**
     * Check if the enrollment is active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Check if the enrollment is revoked.
     */
    public function isRevoked(): bool
    {
        return $this->status === 'revoked';
    }

    /**
     * Check if the enrollment is expired.
     */
    public function isExpired(): bool
    {
        return $this->status === 'expired';
    }

    /**
     * Mark the enrollment as completed.
     */
    public function markAsCompleted(): void
    {
        $this->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);
    }

    /**
     * Revoke the enrollment.
     */
    public function revoke(): void
    {
        $this->update([
            'status' => 'revoked',
            'revoked_at' => now(),
        ]);
    }

    /**
     * Get the enrollment status as an enum.
     */
    public function getStatusEnum(): EnrollmentStatus
    {
        return EnrollmentStatus::from($this->status);
    }

    /**
     * Update the enrollment status with audit trail.
     *
     * @param  string  $status  Must be a valid EnrollmentStatus value
     */
    public function updateStatus(string $status): void
    {
        $this->update([
            'status' => $status,
        ]);
    }

    /**
     * Reactivate a revoked enrollment.
     */
    public function reactivate(): void
    {
        $this->update([
            'status' => 'active',
            'revoked_at' => null,
            'purchased_at' => now(),
        ]);
    }

    /**
     * Mark the enrollment as expired.
     */
    public function markAsExpired(): void
    {
        $this->update([
            'status' => 'expired',
            'expires_at' => now(),
        ]);
    }
}
