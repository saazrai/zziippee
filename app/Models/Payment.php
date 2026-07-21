<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use Database\Factories\PaymentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;

class Payment extends Model implements Auditable
{
    /** @use HasFactory<PaymentFactory> */
    use AuditableTrait, HasFactory, SoftDeletes;

    protected $fillable = [
        'order_id',
        'payment_gateway',
        'gateway_order_id',
        'gateway_payment_id',
        'gateway_signature',
        'amount',
        'refunded_amount',
        'currency_code',
        'status',
        'paid_at',
        'webhook_event_id',
        'webhook_processed_at',
        'response_data',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'refunded_amount' => 'decimal:2',
        'paid_at' => 'datetime',
        'webhook_processed_at' => 'datetime',
        'response_data' => 'array',
        'status' => PaymentStatus::class,
    ];

    /** @var array<int, string> */
    protected array $auditExclude = ['response_data'];

    /**
     * @return BelongsTo<Order, $this>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function isSuccessful(): bool
    {
        return $this->status === 'paid';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isFailed(): bool
    {
        return $this->status === 'failed';
    }

    public function isRefunded(): bool
    {
        return $this->status === 'refunded';
    }

    /**
     * Get the payment status as an enum.
     */
    public function getStatusEnum(): PaymentStatus
    {
        return $this->status;
    }
}
