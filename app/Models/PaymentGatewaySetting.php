<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class PaymentGatewaySetting extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;

    protected $table = 'payment_gateway_settings';

    protected $fillable = [
        'gateway',
        'is_enabled',
        'is_default',
        'mode',
        'credentials',
    ];

    protected $casts = [
        'is_enabled' => 'boolean',
        'is_default' => 'boolean',
        'credentials' => 'encrypted:array',
    ];

    /**
     * Retrieve a single credential key, falling back to env/config.
     */
    public function credential(string $key): ?string
    {
        return $this->credentials[$key] ?? null;
    }

    /**
     * Convenience: load a gateway record, creating a disabled stub if missing.
     */
    public static function forGateway(string $gateway): self
    {
        return static::firstOrCreate(
            ['gateway' => $gateway],
            ['is_enabled' => false, 'is_default' => false, 'mode' => 'sandbox', 'credentials' => []]
        );
    }
}
