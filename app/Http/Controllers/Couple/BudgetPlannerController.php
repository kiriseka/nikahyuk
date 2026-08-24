<?php

namespace App\Http\Controllers\Couple;

use App\Http\Controllers\Controller;
use App\Models\BudgetCategory;
use App\Models\BudgetExpense;
use App\Models\Couple;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BudgetPlannerController extends Controller
{
    /**
     * Display the smart wedding budget & expense planner.
     */
    public function index(Request $request, Couple $couple): View
    {
        $canUse = $couple->canUseBudgetPlanner();

        if ($canUse) {
            $couple->initializeDefaultBudgetCategories();
        }

        $categories = $couple->budgetCategories()->with('expenses')->get();
        $expensesQuery = $couple->budgetExpenses()->with('category');

        // Filter by category or payment status
        if ($request->filled('category_id')) {
            $expensesQuery->where('budget_category_id', $request->query('category_id'));
        }
        if ($request->filled('status')) {
            $expensesQuery->where('payment_status', $request->query('status'));
        }

        $expenses = $expensesQuery->paginate(20)->withQueryString();
        $allExpenses = $couple->budgetExpenses()->get();

        $totalAllocatedBudget = $categories->sum('allocated_budget');
        $totalActualSpent = $allExpenses->sum('actual_cost');
        $totalAmountPaid = $allExpenses->sum('amount_paid');
        $totalRemainingBudget = $totalAllocatedBudget - $totalActualSpent;
        $totalUnpaidBills = max(0, $totalActualSpent - $totalAmountPaid);

        $totalExpensesCount = $allExpenses->count();
        $expensesLimit = $couple->budget_expenses_limit;
        $canAddExpense = $couple->canAddBudgetExpense();

        return view('couple.budget.index', compact(
            'couple',
            'canUse',
            'categories',
            'expenses',
            'totalAllocatedBudget',
            'totalActualSpent',
            'totalAmountPaid',
            'totalRemainingBudget',
            'totalUnpaidBills',
            'totalExpensesCount',
            'expensesLimit',
            'canAddExpense'
        ));
    }

    /**
     * Store a new custom budget category.
     */
    public function storeCategory(Request $request, Couple $couple): RedirectResponse
    {
        abort_if(! $couple->canUseBudgetPlanner(), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'allocated_budget' => ['required', 'integer', 'min:0'],
            'icon' => ['nullable', 'string', 'max:10'],
        ]);

        $maxSort = (int) $couple->budgetCategories()->max('sort_order');

        $couple->budgetCategories()->create([
            'name' => $validated['name'],
            'allocated_budget' => $validated['allocated_budget'],
            'icon' => $validated['icon'] ?: '💰',
            'sort_order' => $maxSort + 1,
        ]);

        return redirect()->route('couple.budget.index', $couple)
            ->with('success', "Kategori anggaran '{$validated['name']}' berhasil ditambahkan.");
    }

    /**
     * Update a budget category.
     */
    public function updateCategory(Request $request, Couple $couple, BudgetCategory $budgetCategory): RedirectResponse
    {
        abort_if($budgetCategory->couple_id !== $couple->id, 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'allocated_budget' => ['required', 'integer', 'min:0'],
            'icon' => ['nullable', 'string', 'max:10'],
        ]);

        $budgetCategory->update([
            'name' => $validated['name'],
            'allocated_budget' => $validated['allocated_budget'],
            'icon' => $validated['icon'] ?: '💰',
        ]);

        return redirect()->route('couple.budget.index', $couple)
            ->with('success', "Kategori '{$budgetCategory->name}' berhasil diperbarui.");
    }

    /**
     * Delete a budget category and cascade its expenses.
     */
    public function destroyCategory(Couple $couple, BudgetCategory $budgetCategory): RedirectResponse
    {
        abort_if($budgetCategory->couple_id !== $couple->id, 403);

        $name = $budgetCategory->name;
        $budgetCategory->delete();

        return redirect()->route('couple.budget.index', $couple)
            ->with('success', "Kategori '{$name}' dan pengeluaran terkait telah dihapus.");
    }

    /**
     * Store a new vendor expense record.
     */
    public function storeExpense(Request $request, Couple $couple): RedirectResponse
    {
        if (! $couple->canAddBudgetExpense()) {
            return redirect()->route('couple.budget.index', $couple)
                ->with('show_upsell', true)
                ->with('error', 'Batas maksimal pos pengeluaran untuk paket Anda telah tercapai. Silakan upgrade ke paket Gold VIP untuk pos tanpa batas.');
        }

        $validated = $request->validate([
            'budget_category_id' => ['required', 'integer', 'exists:budget_categories,id'],
            'vendor_name' => ['nullable', 'string', 'max:150'],
            'item_name' => ['required', 'string', 'max:255'],
            'estimated_cost' => ['required', 'integer', 'min:0'],
            'actual_cost' => ['required', 'integer', 'min:0'],
            'amount_paid' => ['required', 'integer', 'min:0'],
            'due_date' => ['nullable', 'date'],
            'payment_status' => ['required', 'string', 'in:unpaid,partial,paid'],
            'receipt' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $receiptPath = null;
        if ($request->hasFile('receipt')) {
            $receiptPath = $request->file('receipt')->store("couples/{$couple->id}/receipts", 'public');
        }

        $couple->budgetExpenses()->create([
            'budget_category_id' => $validated['budget_category_id'],
            'vendor_name' => $validated['vendor_name'] ?? null,
            'item_name' => $validated['item_name'],
            'estimated_cost' => $validated['estimated_cost'],
            'actual_cost' => $validated['actual_cost'],
            'amount_paid' => $validated['amount_paid'],
            'due_date' => $validated['due_date'] ?? null,
            'payment_status' => $validated['payment_status'],
            'receipt_path' => $receiptPath,
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('couple.budget.index', $couple)
            ->with('success', "Pengeluaran '{$validated['item_name']}' berhasil dicatat.");
    }

    /**
     * Update an existing expense record.
     */
    public function updateExpense(Request $request, Couple $couple, BudgetExpense $budgetExpense): RedirectResponse
    {
        abort_if($budgetExpense->couple_id !== $couple->id, 403);

        $validated = $request->validate([
            'budget_category_id' => ['required', 'integer', 'exists:budget_categories,id'],
            'vendor_name' => ['nullable', 'string', 'max:150'],
            'item_name' => ['required', 'string', 'max:255'],
            'estimated_cost' => ['required', 'integer', 'min:0'],
            'actual_cost' => ['required', 'integer', 'min:0'],
            'amount_paid' => ['required', 'integer', 'min:0'],
            'due_date' => ['nullable', 'date'],
            'payment_status' => ['required', 'string', 'in:unpaid,partial,paid'],
            'receipt' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $receiptPath = $budgetExpense->receipt_path;
        if ($request->hasFile('receipt')) {
            if ($receiptPath && Storage::disk('public')->exists($receiptPath)) {
                Storage::disk('public')->delete($receiptPath);
            }
            $receiptPath = $request->file('receipt')->store("couples/{$couple->id}/receipts", 'public');
        }

        $budgetExpense->update([
            'budget_category_id' => $validated['budget_category_id'],
            'vendor_name' => $validated['vendor_name'] ?? null,
            'item_name' => $validated['item_name'],
            'estimated_cost' => $validated['estimated_cost'],
            'actual_cost' => $validated['actual_cost'],
            'amount_paid' => $validated['amount_paid'],
            'due_date' => $validated['due_date'] ?? null,
            'payment_status' => $validated['payment_status'],
            'receipt_path' => $receiptPath,
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('couple.budget.index', $couple)
            ->with('success', "Pengeluaran '{$budgetExpense->item_name}' berhasil diperbarui.");
    }

    /**
     * Delete an expense record.
     */
    public function destroyExpense(Couple $couple, BudgetExpense $budgetExpense): RedirectResponse
    {
        abort_if($budgetExpense->couple_id !== $couple->id, 403);

        $name = $budgetExpense->item_name;

        if ($budgetExpense->receipt_path && Storage::disk('public')->exists($budgetExpense->receipt_path)) {
            Storage::disk('public')->delete($budgetExpense->receipt_path);
        }

        $budgetExpense->delete();

        return redirect()->route('couple.budget.index', $couple)
            ->with('success', "Pengeluaran '{$name}' telah dihapus.");
    }

    /**
     * Export the financial budget ledger as CSV.
     */
    public function exportCsv(Couple $couple): StreamedResponse
    {
        abort_if(! $couple->canUseBudgetPlanner(), 403);

        $filename = 'Anggaran-Pernikahan-'.$couple->slug.'-'.date('Ymd-His').'.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $expenses = $couple->budgetExpenses()->with('category')->get();

        return response()->stream(function () use ($expenses) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM

            fputcsv($handle, [
                'Kategori',
                'Nama Pengeluaran / Item',
                'Vendor',
                'Estimasi Biaya (IDR)',
                'Realisasi Biaya (IDR)',
                'Sudah Dibayar (IDR)',
                'Sisa Tagihan (IDR)',
                'Jatuh Tempo',
                'Status Pembayaran',
                'Catatan',
            ]);

            foreach ($expenses as $expense) {
                fputcsv($handle, [
                    $expense->category?->name ?? 'Lain-lain',
                    $expense->item_name,
                    $expense->vendor_name ?? '-',
                    $expense->estimated_cost,
                    $expense->actual_cost,
                    $expense->amount_paid,
                    $expense->remaining_balance,
                    $expense->due_date ? $expense->due_date->format('Y-m-d') : '-',
                    $expense->status_label,
                    $expense->notes ?? '-',
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }
}
