<?php

namespace App\Models;

use Database\Factories\PropertyFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'type', 'region', 'district', 'ward', 'street', 'landmark', 'description'])]
class Property extends Model
{
    /** @use HasFactory<PropertyFactory> */
    use HasFactory;

    /**
     * Kinds of property, with the English label (translated in the views) and an icon.
     *
     * @var array<string, array{label: string, emoji: string}>
     */
    public const TYPES = [
        'house' => ['label' => 'House', 'emoji' => '🏠'],
        'apartments' => ['label' => 'Apartment block', 'emoji' => '🏢'],
        'rooms' => ['label' => 'Rooms (shared house)', 'emoji' => '🚪'],
        'commercial' => ['label' => 'Shops / frames', 'emoji' => '🏪'],
        'office' => ['label' => 'Offices', 'emoji' => '💼'],
        'mixed' => ['label' => 'Mixed (homes and shops)', 'emoji' => '🏘️'],
    ];

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return HasMany<Unit, $this> */
    public function units(): HasMany
    {
        return $this->hasMany(Unit::class)->orderBy('name');
    }

    /** @return HasMany<Photo, $this> */
    public function photos(): HasMany
    {
        return $this->hasMany(Photo::class)->oldest('id');
    }

    /** @return HasMany<Expense, $this> */
    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }

    /** @return HasMany<MaintenanceJob, $this> */
    public function maintenanceJobs(): HasMany
    {
        return $this->hasMany(MaintenanceJob::class);
    }

    public function typeInfo(): array
    {
        return self::TYPES[$this->type] ?? self::TYPES['house'];
    }

    /**
     * "Street, Ward, District, Region", skipping what is empty.
     */
    public function location(): string
    {
        return collect([$this->street, $this->ward, $this->district, $this->region])->filter()->implode(', ');
    }

    /**
     * @return array<string, list<string>>
     */
    public static function regions(): array
    {
        return config('tanzania.regions');
    }
}
