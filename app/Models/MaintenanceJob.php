<?php

namespace App\Models;

use Database\Factories\MaintenanceJobFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['property_id', 'unit_id', 'title', 'details', 'status', 'reported_on', 'done_on', 'cost'])]
class MaintenanceJob extends Model
{
    /** @use HasFactory<MaintenanceJobFactory> */
    use HasFactory;

    /** @var array<string, array{label: string, emoji: string}> */
    public const STATUSES = [
        'pending' => ['label' => 'Waiting', 'emoji' => '⏳'],
        'in_progress' => ['label' => 'Being fixed', 'emoji' => '🔨'],
        'done' => ['label' => 'Done', 'emoji' => '✅'],
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'reported_on' => 'immutable_date',
            'done_on' => 'immutable_date',
            'cost' => 'integer',
        ];
    }

    /** @return BelongsTo<Property, $this> */
    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    /** @return BelongsTo<Unit, $this> */
    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function statusInfo(): array
    {
        return self::STATUSES[$this->status] ?? self::STATUSES['pending'];
    }
}
