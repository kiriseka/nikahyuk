<?php

namespace Database\Factories;

use App\Models\BudgetCategory;
use App\Models\BudgetExpense;
use App\Models\Couple;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BudgetExpense>
 */
class BudgetExpenseFactory extends Factory
{
    protected $model = BudgetExpense::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $est = fake()->numberBetween(1000000, 25000000);
        $act = $est + fake()->numberBetween(-500000, 500000);

        return [
            'couple_id' => Couple::factory(),
            'budget_category_id' => BudgetCategory::factory(),
            'vendor_name' => fake()->company(),
            'item_name' => fake()->sentence(3),
            'estimated_cost' => $est,
            'actual_cost' => $act,
            'amount_paid' => $act,
            'due_date' => fake()->dateTimeBetween('+1 week', '+3 months'),
            'payment_status' => 'paid',
            'receipt_path' => null,
            'notes' => fake()->sentence(),
        ];
    }
}
