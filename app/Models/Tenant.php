<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\TenantFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['unit_id', 'name', 'phone', 'id_number', 'occupation', 'starts_on', 'ended_on', 'rent_amount', 'deposit', 'notes'])]
class Tenant extends Model
{
    /** @use HasFactory<TenantFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'starts_on' => 'immutable_date',
            'ended_on' => 'immutable_date',
            'rent_amount' => 'integer',
            'deposit' => 'integer',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return BelongsTo<Unit, $this> */
    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    /** @return HasMany<Payment, $this> */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class)->orderByDesc('paid_on')->orderByDesc('id');
    }

    public function isActive(): bool
    {
        return $this->ended_on === null;
    }

    public function monthsPaid(): int
    {
        return (int) ($this->relationLoaded('payments') ? $this->payments->sum('months') : $this->payments()->sum('months'));
    }

    /**
     * Rent is paid in whole months from the move-in date, so the last paid day is
     * the move-in date plus every month paid for, minus one day.
     */
    public function paidUntil(): CarbonImmutable
    {
        return $this->starts_on->addMonthsNoOverflow($this->monthsPaid())->subDay();
    }

    /**
     * The day the next rent is due.
     */
    public function nextDueOn(): CarbonImmutable
    {
        return $this->paidUntil()->addDay();
    }

    public function daysUntilDue(?CarbonImmutable $today = null): int
    {
        return (int) ($today ?? CarbonImmutable::today())->diffInDays($this->nextDueOn(), false);
    }

    /**
     * Whole or started months of rent not yet paid, counting up to today.
     */
    public function monthsOwed(?CarbonImmutable $today = null): int
    {
        $today ??= CarbonImmutable::today();
        $due = $this->nextDueOn();

        if (! $this->isActive() || $today->lessThan($due)) {
            return 0;
        }

        return (int) floor($due->diffInMonths($today)) + 1;
    }

    public function amountOwed(?CarbonImmutable $today = null): int
    {
        return $this->monthsOwed($today) * $this->rent_amount;
    }

    /**
     * overdue, due_soon (within 14 days), paid or ended.
     */
    public function rentStatus(?CarbonImmutable $today = null): string
    {
        if (! $this->isActive()) {
            return 'ended';
        }

        if ($this->monthsOwed($today) > 0) {
            return 'overdue';
        }

        return $this->daysUntilDue($today) <= 14 ? 'due_soon' : 'paid';
    }

    /**
     * Phone number in international form for WhatsApp and calls: 0712… becomes 255712….
     */
    public function internationalPhone(): string
    {
        return User::internationalPhone($this->phone);
    }
}
