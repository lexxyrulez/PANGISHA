<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\PaymentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['tenant_id', 'amount', 'months', 'paid_on', 'method', 'reference', 'notes'])]
class Payment extends Model
{
    /** @use HasFactory<PaymentFactory> */
    use HasFactory;

    /** @var array<string, string> */
    public const METHODS = [
        'cash' => 'Cash',
        'mpesa' => 'M-Pesa',
        'mixx' => 'Mixx by Yas (Tigo Pesa)',
        'airtel' => 'Airtel Money',
        'halopesa' => 'HaloPesa',
        'bank' => 'Bank',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'paid_on' => 'immutable_date',
            'amount' => 'integer',
            'months' => 'integer',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return BelongsTo<Tenant, $this> */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * The months this payment pays for, worked out from the tenant's earlier payments.
     *
     * @return array{0: CarbonImmutable, 1: CarbonImmutable}
     */
    public function period(): array
    {
        $monthsBefore = (int) $this->tenant->payments()
            ->where(fn ($query) => $query->where('paid_on', '<', $this->paid_on)
                ->orWhere(fn ($query) => $query->where('paid_on', $this->paid_on)->where('id', '<', $this->id)))
            ->sum('months');

        $from = $this->tenant->starts_on->addMonthsNoOverflow($monthsBefore);

        return [$from, $from->addMonthsNoOverflow($this->months)->subDay()];
    }

    public function receiptNumber(): string
    {
        return 'PNG-'.str_pad((string) $this->id, 6, '0', STR_PAD_LEFT);
    }
}
