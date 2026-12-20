<?php

namespace App\Models;

use Database\Factories\ExpenseFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['property_id', 'unit_id', 'category', 'title', 'amount', 'spent_on', 'notes'])]
class Expense extends Model
{
    /** @use HasFactory<ExpenseFactory> */
    use HasFactory;

    /** @var array<string, array{label: string, emoji: string}> */
    public const CATEGORIES = [
        'repairs' => ['label' => 'Repairs', 'emoji' => '🔧'],
        'water' => ['label' => 'Water bills', 'emoji' => '🚰'],
        'electricity' => ['label' => 'Electricity', 'emoji' => '⚡'],
        'security' => ['label' => 'Security', 'emoji' => '💂'],
        'cleaning' => ['label' => 'Cleaning and rubbish', 'emoji' => '🧹'],
        'tax' => ['label' => 'Taxes and land rent', 'emoji' => '🧾'],
        'agent' => ['label' => 'Agent (dalali) fees', 'emoji' => '🤝'],
        'building' => ['label' => 'Building and improvements', 'emoji' => '🧱'],
        'other' => ['label' => 'Other', 'emoji' => '📦'],
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['spent_on' => 'immutable_date', 'amount' => 'integer'];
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
}
