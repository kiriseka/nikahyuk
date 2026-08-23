<?php

namespace App\Models;

use Database\Factories\BudgetExpenseFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'couple_id',
    'budget_category_id',
    'vendor_name',
    'item_name',
    'estimated_cost',
    'actual_cost',
    'amount_paid',
    'due_date',
    'payment_status',
    'receipt_path',
    'notes',
])]
class BudgetExpense extends Model
{
    /** @use HasFactory<BudgetExpenseFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'estimated_cost' => 'integer',
            'actual_cost' => 'integer',
            'amount_paid' => 'integer',
            'due_date' => 'date',
        ];
    }

    public function couple(): BelongsTo
    {
        return $this->belongsTo(Couple::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(BudgetCategory::class, 'budget_category_id');
    }

    /**
     * Outstanding unpaid balance for this expense.
     */
    public function getRemainingBalanceAttribute(): int
    {
        return max(0, $this->actual_cost - $this->amount_paid);
    }

    /**
     * Public receipt URL.
     */
    public function getReceiptUrlAttribute(): ?string
    {
        if (! $this->receipt_path) {
            return null;
        }

        if (filter_var($this->receipt_path, FILTER_VALIDATE_URL)) {
            return $this->receipt_path;
        }

        return Storage::disk('public')->url($this->receipt_path);
    }

    /**
     * Badge CSS class for payment status.
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->payment_status) {
            'paid' => 'bg-emerald-100 text-emerald-800 border border-emerald-300',
            'partial' => 'bg-amber-100 text-amber-900 border border-amber-300',
            default => 'bg-rose-100 text-rose-800 border border-rose-200',
        };
    }

    /**
     * Human-readable label for payment status.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->payment_status) {
            'paid' => 'Lunas',
            'partial' => 'DP / Cicilan',
            default => 'Belum Dibayar',
        };
    }
}
