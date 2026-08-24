<?php

namespace Tests\Feature\Budget;

use App\Models\BudgetCategory;
use App\Models\BudgetExpense;
use App\Models\Couple;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BudgetPlannerTest extends TestCase
{
    use RefreshDatabase;

    public function test_free_tier_cannot_use_budget_planner_and_sees_upsell(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $freeCouple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'free',
            'is_active' => true,
        ]);

        $this->assertFalse($freeCouple->canUseBudgetPlanner());

        $response = $this->actingAs($user)->get(route('couple.budget.index', $freeCouple));
        $response->assertOk();
        $response->assertSee('Fitur Eksklusif Bronze');
    }

    public function test_bronze_silver_and_gold_can_access_and_initialize_default_categories(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'silver',
            'is_active' => true,
        ]);

        $this->assertTrue($couple->canUseBudgetPlanner());

        $response = $this->actingAs($user)->get(route('couple.budget.index', $couple));
        $response->assertOk();

        // Check that 7 default presets are auto-initialized
        $this->assertEquals(7, $couple->budgetCategories()->count());
        $this->assertDatabaseHas('budget_categories', [
            'couple_id' => $couple->id,
            'name' => 'Katering & Konsumsi',
        ]);
    }

    public function test_couple_can_create_update_and_delete_budget_expense(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'silver',
            'is_active' => true,
        ]);

        $category = BudgetCategory::factory()->create(['couple_id' => $couple->id, 'name' => 'Gedung']);
        $receipt = UploadedFile::fake()->create('invoice_gedung.pdf', 500);

        // 1. Create expense
        $response = $this->actingAs($user)->post(route('couple.budget.expenses.store', $couple), [
            'budget_category_id' => $category->id,
            'vendor_name' => 'Gedung Puri Ardhya',
            'item_name' => 'DP Gedung 30%',
            'estimated_cost' => 15000000,
            'actual_cost' => 15000000,
            'amount_paid' => 5000000,
            'payment_status' => 'partial',
            'due_date' => now()->addMonth()->format('Y-m-d'),
            'receipt' => $receipt,
        ]);

        $response->assertRedirect(route('couple.budget.index', $couple));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('budget_expenses', [
            'couple_id' => $couple->id,
            'item_name' => 'DP Gedung 30%',
            'amount_paid' => 5000000,
            'payment_status' => 'partial',
        ]);

        $expense = $couple->budgetExpenses()->first();
        $this->assertEquals(10000000, $expense->remaining_balance);
        Storage::disk('public')->assertExists($expense->receipt_path);

        // 2. Update to Lunas
        $updateResponse = $this->actingAs($user)->put(route('couple.budget.expenses.update', [$couple, $expense]), [
            'budget_category_id' => $category->id,
            'vendor_name' => 'Gedung Puri Ardhya',
            'item_name' => 'Pelunasan Gedung 100%',
            'estimated_cost' => 15000000,
            'actual_cost' => 15000000,
            'amount_paid' => 15000000,
            'payment_status' => 'paid',
            'due_date' => now()->addMonth()->format('Y-m-d'),
        ]);

        $updateResponse->assertRedirect(route('couple.budget.index', $couple));
        $expense->refresh();
        $this->assertEquals('paid', $expense->payment_status);
        $this->assertEquals(0, $expense->remaining_balance);

        // 3. Delete expense
        $deleteResponse = $this->actingAs($user)->delete(route('couple.budget.expenses.destroy', [$couple, $expense]));
        $deleteResponse->assertRedirect(route('couple.budget.index', $couple));
        $this->assertDatabaseMissing('budget_expenses', ['id' => $expense->id]);
    }

    public function test_couple_can_export_budget_ledger_as_csv(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'silver',
            'is_active' => true,
        ]);

        $category = BudgetCategory::factory()->create(['couple_id' => $couple->id]);
        BudgetExpense::factory()->create([
            'couple_id' => $couple->id,
            'budget_category_id' => $category->id,
            'item_name' => 'MUA Pengantin & Orang Tua',
        ]);

        $response = $this->actingAs($user)->get(route('couple.budget.export-csv', $couple));
        $response->assertOk();
        $this->assertEquals('text/csv; charset=UTF-8', $response->headers->get('content-type'));
    }
}
