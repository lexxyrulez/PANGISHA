<?php

namespace App\Models;

use Database\Factories\UnitFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Collection;

#[Fillable(['name', 'type', 'bedrooms', 'rent_amount', 'months_upfront', 'features', 'description', 'is_listed'])]
class Unit extends Model
{
    /** @use HasFactory<UnitFactory> */
    use HasFactory;

    /** @var array<string, array{label: string, emoji: string}> */
    public const TYPES = [
        'room' => ['label' => 'Single room', 'emoji' => '🚪'],
        'master' => ['label' => 'Self-contained room', 'emoji' => '🛏️'],
        'apartment' => ['label' => 'Apartment', 'emoji' => '🏢'],
        'house' => ['label' => 'Whole house', 'emoji' => '🏠'],
        'shop' => ['label' => 'Shop / frame', 'emoji' => '🏪'],
        'office' => ['label' => 'Office', 'emoji' => '💼'],
    ];

    /** @var array<string, array{label: string, emoji: string}> */
    public const FEATURES = [
        'water' => ['label' => 'Water', 'emoji' => '🚰'],
        'luku' => ['label' => 'Own electricity meter (LUKU)', 'emoji' => '⚡'],
        'parking' => ['label' => 'Parking', 'emoji' => '🚗'],
        'fence' => ['label' => 'Fence and gate', 'emoji' => '🧱'],
        'security' => ['label' => 'Security guard', 'emoji' => '💂'],
        'tiles' => ['label' => 'Tiles and ceiling', 'emoji' => '✨'],
        'furnished' => ['label' => 'Furnished', 'emoji' => '🛋️'],
        'kitchen' => ['label' => 'Own kitchen', 'emoji' => '🍳'],
        'ac' => ['label' => 'Air conditioning', 'emoji' => '❄️'],
        'internet' => ['label' => 'Internet / Wi-Fi', 'emoji' => '📶'],
        'tarmac' => ['label' => 'Near a tarmac road', 'emoji' => '🛣️'],
        'garden' => ['label' => 'Garden / yard', 'emoji' => '🌳'],
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'features' => 'array',
            'is_listed' => 'boolean',
            'rent_amount' => 'integer',
            'months_upfront' => 'integer',
            'bedrooms' => 'integer',
        ];
    }

    /** @return BelongsTo<Property, $this> */
    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    /** @return HasMany<Tenant, $this> */
    public function tenants(): HasMany
    {
        return $this->hasMany(Tenant::class);
    }

    /** @return HasOne<Tenant, $this> */
    public function currentTenant(): HasOne
    {
        return $this->hasOne(Tenant::class)->whereNull('ended_on')->latestOfMany('starts_on');
    }

    /** @return HasMany<Photo, $this> */
    public function photos(): HasMany
    {
        return $this->hasMany(Photo::class)->oldest('id');
    }

    public function isVacant(): bool
    {
        return $this->currentTenant === null;
    }

    public function typeInfo(): array
    {
        return self::TYPES[$this->type] ?? self::TYPES['room'];
    }

    /**
     * Rent paid up front when moving in, e.g. 6 months × 150,000.
     */
    public function upfrontAmount(): int
    {
        return $this->rent_amount * max(1, $this->months_upfront);
    }

    /**
     * Units that renters can see: listed by the landlord and with nobody living there.
     *
     * @param  Builder<Unit>  $query
     */
    public function scopeAvailable(Builder $query): void
    {
        $query->where('is_listed', true)->whereDoesntHave('tenants', fn (Builder $tenants) => $tenants->whereNull('ended_on'));
    }

    /**
     * Photos of this unit first, then photos of the whole property.
     *
     * @return Collection<int, Photo>
     */
    public function gallery()
    {
        return $this->photos->concat($this->property->photos->whereNull('unit_id'))->values();
    }
}
