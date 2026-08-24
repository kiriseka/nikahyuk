<?php

namespace App\Models;

use Database\Factories\BudgetCategoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'couple_id',
    'name',
    'allocated_budget',
    'icon',
    'sort_order',
])]
class BudgetCategory extends Model
{
    /** @use HasFactory<BudgetCategoryFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'allocated_budget' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function couple(): BelongsTo
    {
        return $this->belongsTo(Couple::class);
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(BudgetExpense::class)->orderBy('due_date')->orderBy('id');
    }

    /**
     * Total actual cost spent in this category.
     */
    public function getTotalSpentAttribute(): int
    {
        return (int) $this->expenses()->sum('actual_cost');
    }

    /**
     * Total amount already paid to vendors in this category.
     */
    public function getTotalPaidAttribute(): int
    {
        return (int) $this->expenses()->sum('amount_paid');
    }

    /**
     * Remaining budget in this category.
     */
    public function getRemainingBudgetAttribute(): int
    {
        return $this->allocated_budget - $this->total_spent;
    }

    /**
     * Default budget category presets for newly created weddings.
     *
     * @return array<array{name: string, icon: string, allocated: int}>
     */
    public static function defaultPresets(): array
    {
        return [
            ['name' => 'Katering & Konsumsi', 'icon' => '🍽️', 'allocated' => 35000000],
            ['name' => 'Gedung & Venue', 'icon' => '🏛️', 'allocated' => 20000000],
            ['name' => 'Dekorasi & Pelaminan', 'icon' => '🌸', 'allocated' => 15000000],
            ['name' => 'Busana & Rias MUA', 'icon' => '👗', 'allocated' => 10000000],
            ['name' => 'Dokumentasi Foto & Video', 'icon' => '📷', 'allocated' => 8000000],
            ['name' => 'Undangan & Souvenir', 'icon' => '💌', 'allocated' => 5000000],
            ['name' => 'Lain-lain & Tak Terduga', 'icon' => '💡', 'allocated' => 5000000],
        ];
    }
}
