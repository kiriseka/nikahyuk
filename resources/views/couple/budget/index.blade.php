@extends('couple.layouts.dashboard')

@section('title', 'Anggaran & Biaya Pernikahan - ' . ($couple->bride_nickname ?? 'Wedding'))

@section('dashboard-content')
<div x-data="{
    createExpenseModalOpen: false,
    editExpenseModalOpen: false,
    createCategoryModalOpen: false,
    editingExpense: {
        id: null,
        budget_category_id: '',
        vendor_name: '',
        item_name: '',
        estimated_cost: '',
        actual_cost: '',
        amount_paid: '',
        due_date: '',
        payment_status: 'unpaid',
        notes: ''
    },
    openEditExpenseModal(expense) {
        this.editingExpense = {
            id: expense.id,
            budget_category_id: expense.budget_category_id,
            vendor_name: expense.vendor_name || '',
            item_name: expense.item_name,
            estimated_cost: expense.estimated_cost,
            actual_cost: expense.actual_cost,
            amount_paid: expense.amount_paid,
            due_date: expense.due_date ? expense.due_date.substring(0, 10) : '',
            payment_status: expense.payment_status,
            notes: expense.notes || ''
        };
        this.editExpenseModalOpen = true;
    }
}" class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-stone-900 flex items-center gap-2">
                <span>📊</span> Anggaran &amp; Pengeluaran Pernikahan
            </h1>
            <p class="text-xs sm:text-sm text-stone-500 mt-1">
                Pantau rencana alokasi dana, realisasi tagihan vendor, dan jatuh tempo pembayaran DP/pelunasan.
            </p>
        </div>

        <div class="flex items-center gap-2">
            @if($canUse)
                <a href="{{ route('couple.budget.export-csv', $couple) }}"
                   class="px-3.5 py-2 rounded-xl bg-white border border-stone-300 hover:bg-stone-50 text-stone-700 text-xs font-semibold flex items-center gap-1.5 transition-colors shadow-2xs">
                    <span>📄</span>
                    <span>Ekspor CSV</span>
                </a>

                @if($canAddExpense)
                    <button @click="createExpenseModalOpen = true"
                            type="button"
                            class="px-4 py-2 rounded-xl bg-stone-900 hover:bg-stone-800 text-white text-xs font-bold uppercase tracking-wider flex items-center gap-1.5 transition-colors shadow-2xs cursor-pointer">
                        <span>➕</span>
                        <span>Catat Pengeluaran</span>
                    </button>
                @else
                    <button @click="$dispatch('open-upgrade-modal')"
                            type="button"
                            class="px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-stone-950 text-xs font-bold uppercase tracking-wider flex items-center gap-1.5 transition-colors shadow-2xs cursor-pointer">
                        <span>⭐</span>
                        <span>Kuota Penuh (Upgrade)</span>
                    </button>
                @endif
            @endif
        </div>
    </div>

    {{-- UPSELL BANNER (If Tier cannot use Budget Planner) --}}
    @if(! $canUse)
        <div class="p-6 rounded-3xl bg-gradient-to-br from-amber-500/10 via-amber-500/5 to-transparent border border-amber-300/80 shadow-sm space-y-4">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-2xl bg-amber-500 text-white flex items-center justify-center text-2xl shrink-0 shadow-md">
                    📊
                </div>
                <div class="space-y-1">
                    <h3 class="text-base font-bold text-stone-900">
                        Fitur Eksklusif Bronze, Silver &amp; Gold VIP
                    </h3>
                    <p class="text-xs text-stone-600 leading-relaxed max-w-2xl">
                        Kelola seluruh anggaran pernikahan Anda, pantau pengeluaran pos katering, gedung, MUA, dan simpan bukti transfer dengan aman.
                    </p>
                </div>
            </div>
            <div class="pt-2">
                <a href="{{ route('couple.upgrade.show', $couple) }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 bg-amber-500 hover:bg-amber-600 text-stone-950 font-bold text-xs uppercase tracking-wider rounded-xl transition-all shadow-md">
                    <span>Upgrade Paket Sekarang &rarr;</span>
                </a>
            </div>
        </div>
    @else

        {{-- 4 FINANCIAL METRIC CARDS --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <div class="bg-white rounded-2xl border border-stone-200/80 p-4 shadow-2xs">
                <div class="flex items-center justify-between text-stone-500 text-xs mb-1">
                    <span>Target Anggaran</span>
                    <span>🎯</span>
                </div>
                <div class="text-lg sm:text-xl font-bold text-stone-900 font-mono">
                    Rp {{ number_format($totalAllocatedBudget, 0, ',', '.') }}
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-stone-200/80 p-4 shadow-2xs">
                <div class="flex items-center justify-between text-stone-500 text-xs mb-1">
                    <span>Realisasi Pengeluaran</span>
                    <span>🧾</span>
                </div>
                <div class="text-lg sm:text-xl font-bold text-stone-900 font-mono">
                    Rp {{ number_format($totalActualSpent, 0, ',', '.') }}
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-stone-200/80 p-4 shadow-2xs">
                <div class="flex items-center justify-between text-stone-500 text-xs mb-1">
                    <span>Sudah Dibayar</span>
                    <span>💳</span>
                </div>
                <div class="text-lg sm:text-xl font-bold text-emerald-700 font-mono">
                    Rp {{ number_format($totalAmountPaid, 0, ',', '.') }}
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-stone-200/80 p-4 shadow-2xs">
                <div class="flex items-center justify-between text-stone-500 text-xs mb-1">
                    <span>Sisa Tagihan Belum Lunas</span>
                    <span>⏳</span>
                </div>
                <div class="text-lg sm:text-xl font-bold text-rose-600 font-mono">
                    Rp {{ number_format($totalUnpaidBills, 0, ',', '.') }}
                </div>
            </div>
        </div>

        {{-- CATEGORIES BUDGET BREAKDOWN --}}
        <div class="bg-white rounded-3xl border border-stone-200/80 p-5 shadow-2xs space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-bold text-stone-900 flex items-center gap-2">
                    <span>📂</span> Alokasi Anggaran per Kategori
                </h3>
                <button @click="createCategoryModalOpen = true" type="button" class="text-xs text-stone-600 hover:text-stone-900 font-semibold">
                    + Tambah Kategori
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach($categories as $category)
                    @php
                        $spent = $category->total_spent;
                        $alloc = $category->allocated_budget;
                        $pct = $alloc > 0 ? min(100, round(($spent / $alloc) * 100)) : 0;
                        $isOverBudget = $spent > $alloc && $alloc > 0;
                    @endphp
                    <div class="p-3.5 rounded-2xl bg-stone-50 border border-stone-200/70 space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-xs text-stone-900 flex items-center gap-1.5 truncate">
                                <span>{{ $category->icon }}</span>
                                <span class="truncate">{{ $category->name }}</span>
                            </span>
                            <span class="text-[11px] font-mono {{ $isOverBudget ? 'text-rose-600 font-bold' : 'text-stone-500' }}">
                                {{ $pct }}%
                            </span>
                        </div>

                        <div class="w-full bg-stone-200 rounded-full h-1.5 overflow-hidden">
                            <div class="h-1.5 rounded-full {{ $isOverBudget ? 'bg-rose-500' : ($pct >= 90 ? 'bg-amber-500' : 'bg-emerald-500') }}"
                                 style="width: {{ $pct }}%"></div>
                        </div>

                        <div class="flex items-center justify-between text-[10px] text-stone-500 font-mono">
                            <span>Terpakai: Rp {{ number_format($spent, 0, ',', '.') }}</span>
                            <span>Target: Rp {{ number_format($alloc, 0, ',', '.') }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- EXPENSES LEDGER TABLE --}}
        <div class="bg-white rounded-3xl border border-stone-200/80 overflow-hidden shadow-2xs">
            <div class="p-4 border-b border-stone-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h3 class="text-sm font-bold text-stone-900 flex items-center gap-2">
                        <span>🧾</span> Riwayat &amp; Rincian Pengeluaran
                    </h3>
                    <span class="text-[11px] text-stone-500">
                        {{ $totalExpensesCount }} Pengeluaran tercatat (Kuota: {{ $expensesLimit ?? '∞' }})
                    </span>
                </div>

                {{-- Filter by Category / Status --}}
                <div class="flex items-center gap-2 text-xs">
                    <form method="GET" action="{{ route('couple.budget.index', $couple) }}" class="flex items-center gap-2">
                        <select name="status" onchange="this.form.submit()" class="text-xs bg-stone-50 border border-stone-200 rounded-xl px-2.5 py-1.5 text-stone-700">
                            <option value="">Semua Status</option>
                            <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Lunas</option>
                            <option value="partial" {{ request('status') === 'partial' ? 'selected' : '' }}>DP / Cicilan</option>
                            <option value="unpaid" {{ request('status') === 'unpaid' ? 'selected' : '' }}>Belum Dibayar</option>
                        </select>
                    </form>
                </div>
            </div>

            @if($expenses->isEmpty())
                <div class="p-12 text-center text-stone-500 text-xs space-y-3">
                    <div class="text-3xl">🧾</div>
                    <p>Belum ada rincian pengeluaran yang dicatat.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-stone-50 text-stone-500 font-semibold border-b border-stone-200">
                            <tr>
                                <th class="p-3.5 pl-5">Pengeluaran &amp; Vendor</th>
                                <th class="p-3.5">Kategori</th>
                                <th class="p-3.5">Realisasi Biaya</th>
                                <th class="p-3.5">Sudah Dibayar</th>
                                <th class="p-3.5">Sisa Tagihan</th>
                                <th class="p-3.5">Jatuh Tempo</th>
                                <th class="p-3.5">Status</th>
                                <th class="p-3.5 pr-5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100 text-stone-700">
                            @foreach($expenses as $expense)
                                <tr class="hover:bg-stone-50/60 transition-colors">
                                    <td class="p-3.5 pl-5">
                                        <div class="font-bold text-stone-900">{{ $expense->item_name }}</div>
                                        @if($expense->vendor_name)
                                            <div class="text-[11px] text-stone-500">🏢 {{ $expense->vendor_name }}</div>
                                        @endif
                                        @if($expense->receipt_url)
                                            <a href="{{ $expense->receipt_url }}" target="_blank" class="inline-flex items-center gap-1 text-[10px] text-blue-600 hover:underline pt-0.5">
                                                <span>📎 Bukti Bayar</span>
                                            </a>
                                        @endif
                                    </td>
                                    <td class="p-3.5">
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-stone-100 text-[10px] font-semibold text-stone-700">
                                            {{ $expense->category?->icon }} {{ $expense->category?->name ?? 'Lain-lain' }}
                                        </span>
                                    </td>
                                    <td class="p-3.5 font-mono font-semibold">
                                        Rp {{ number_format($expense->actual_cost, 0, ',', '.') }}
                                    </td>
                                    <td class="p-3.5 font-mono text-emerald-700 font-semibold">
                                        Rp {{ number_format($expense->amount_paid, 0, ',', '.') }}
                                    </td>
                                    <td class="p-3.5 font-mono {{ $expense->remaining_balance > 0 ? 'text-rose-600 font-bold' : 'text-stone-400' }}">
                                        Rp {{ number_format($expense->remaining_balance, 0, ',', '.') }}
                                    </td>
                                    <td class="p-3.5 text-[11px]">
                                        {{ $expense->due_date ? $expense->due_date->translatedFormat('d M Y') : '-' }}
                                    </td>
                                    <td class="p-3.5">
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $expense->status_badge_class }}">
                                            {{ $expense->status_label }}
                                        </span>
                                    </td>
                                    <td class="p-3.5 pr-5 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <button @click="openEditExpenseModal({{ json_encode($expense) }})" type="button" class="text-stone-400 hover:text-stone-700 text-xs">
                                                ✏️
                                            </button>
                                            <form method="POST" action="{{ route('couple.budget.expenses.destroy', [$couple, $expense]) }}"
                                                  onsubmit="return confirm('Hapus catatan pengeluaran {{ $expense->item_name }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-stone-400 hover:text-rose-600 text-xs cursor-pointer">
                                                    🗑️
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="p-4 border-t border-stone-100">
                    {{ $expenses->links() }}
                </div>
            @endif
        </div>

    @endif

    {{-- MODAL 1: Create Expense Record --}}
    <div x-show="createExpenseModalOpen"
         x-cloak
         @keydown.escape.window="createExpenseModalOpen = false"
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-stone-950/80 backdrop-blur-sm"
         style="display: none;">
        
        <div x-show="createExpenseModalOpen"
             @click.stop
             class="bg-white rounded-3xl border border-stone-200 shadow-2xl w-full max-w-lg overflow-hidden text-left p-6 space-y-4">
            
            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold text-stone-900 flex items-center gap-2">
                    <span>➕</span> Catat Pengeluaran Baru
                </h3>
                <button @click="createExpenseModalOpen = false" type="button" class="text-stone-400 hover:text-stone-700 p-1">✕</button>
            </div>

            <form method="POST" action="{{ route('couple.budget.expenses.store', $couple) }}" enctype="multipart/form-data" class="space-y-3.5 text-xs">
                @csrf

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Kategori Pengeluaran *</label>
                    <select name="budget_category_id" required class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->icon }} {{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Nama Item / Pengeluaran *</label>
                        <input type="text" name="item_name" required placeholder="Contoh: DP Gedung 30%"
                               class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                    </div>

                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Nama Vendor (Opsional)</label>
                        <input type="text" name="vendor_name" placeholder="Contoh: Gedung Puri Ardhya"
                               class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Estimasi (IDR) *</label>
                        <input type="number" name="estimated_cost" required value="0"
                               class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                    </div>

                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Realisasi (IDR) *</label>
                        <input type="number" name="actual_cost" required value="0"
                               class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                    </div>

                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Sudah Dibayar *</label>
                        <input type="number" name="amount_paid" required value="0"
                               class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Status Pembayaran *</label>
                        <select name="payment_status" required class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                            <option value="unpaid">Belum Dibayar</option>
                            <option value="partial">DP / Sebagian</option>
                            <option value="paid">Lunas</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Jatuh Tempo (Opsional)</label>
                        <input type="date" name="due_date"
                               class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Unggah Bukti Transfer / Invoice (Opsional)</label>
                    <input type="file" name="receipt" accept="image/*,.pdf"
                           class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-2 py-1.5 focus:outline-none">
                </div>

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Catatan Tambahan (Opsional)</label>
                    <input type="text" name="notes" placeholder="Catatan termin pelunasan..."
                           class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                </div>

                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" @click="createExpenseModalOpen = false" class="px-4 py-2.5 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-xl font-semibold transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 bg-stone-900 hover:bg-stone-800 text-white rounded-xl font-bold uppercase tracking-wider transition-colors cursor-pointer shadow-2xs">
                        Simpan Pengeluaran
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL 2: Edit Expense Record --}}
    <div x-show="editExpenseModalOpen"
         x-cloak
         @keydown.escape.window="editExpenseModalOpen = false"
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-stone-950/80 backdrop-blur-sm"
         style="display: none;">
        
        <div x-show="editExpenseModalOpen"
             @click.stop
             class="bg-white rounded-3xl border border-stone-200 shadow-2xl w-full max-w-lg overflow-hidden text-left p-6 space-y-4">
            
            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold text-stone-900 flex items-center gap-2">
                    <span>✏️</span> Edit Catatan Pengeluaran
                </h3>
                <button @click="editExpenseModalOpen = false" type="button" class="text-stone-400 hover:text-stone-700 p-1">✕</button>
            </div>

            <form method="POST" :action="'{{ url('couples/' . $couple->slug . '/budget/expenses') }}/' + editingExpense.id" enctype="multipart/form-data" class="space-y-3.5 text-xs">
                @csrf
                @method('PUT')

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Kategori Pengeluaran *</label>
                    <select name="budget_category_id" x-model="editingExpense.budget_category_id" required class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->icon }} {{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Nama Item *</label>
                        <input type="text" name="item_name" x-model="editingExpense.item_name" required
                               class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                    </div>

                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Nama Vendor</label>
                        <input type="text" name="vendor_name" x-model="editingExpense.vendor_name"
                               class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Estimasi (IDR) *</label>
                        <input type="number" name="estimated_cost" x-model="editingExpense.estimated_cost" required
                               class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                    </div>

                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Realisasi (IDR) *</label>
                        <input type="number" name="actual_cost" x-model="editingExpense.actual_cost" required
                               class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                    </div>

                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Sudah Dibayar *</label>
                        <input type="number" name="amount_paid" x-model="editingExpense.amount_paid" required
                               class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Status Pembayaran *</label>
                        <select name="payment_status" x-model="editingExpense.payment_status" required class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                            <option value="unpaid">Belum Dibayar</option>
                            <option value="partial">DP / Sebagian</option>
                            <option value="paid">Lunas</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Jatuh Tempo</label>
                        <input type="date" name="due_date" x-model="editingExpense.due_date"
                               class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Ganti Bukti Bayar / Nota</label>
                    <input type="file" name="receipt" accept="image/*,.pdf"
                           class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-2 py-1.5 focus:outline-none">
                </div>

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Catatan</label>
                    <input type="text" name="notes" x-model="editingExpense.notes"
                           class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                </div>

                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" @click="editExpenseModalOpen = false" class="px-4 py-2.5 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-xl font-semibold transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 bg-stone-900 hover:bg-stone-800 text-white rounded-xl font-bold uppercase tracking-wider transition-colors cursor-pointer shadow-2xs">
                        Perbarui Pengeluaran
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL 3: Create Budget Category --}}
    <div x-show="createCategoryModalOpen"
         x-cloak
         @keydown.escape.window="createCategoryModalOpen = false"
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-stone-950/80 backdrop-blur-sm"
         style="display: none;">
        
        <div x-show="createCategoryModalOpen"
             @click.stop
             class="bg-white rounded-3xl border border-stone-200 shadow-2xl w-full max-w-md overflow-hidden text-left p-6 space-y-4">
            
            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold text-stone-900 flex items-center gap-2">
                    <span>📂</span> Tambah Kategori Anggaran
                </h3>
                <button @click="createCategoryModalOpen = false" type="button" class="text-stone-400 hover:text-stone-700 p-1">✕</button>
            </div>

            <form method="POST" action="{{ route('couple.budget.categories.store', $couple) }}" class="space-y-3.5 text-xs">
                @csrf

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Nama Kategori *</label>
                    <input type="text" name="name" required placeholder="Contoh: Entertainment &amp; Band"
                           class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div class="col-span-2">
                        <label class="block font-semibold text-stone-700 mb-1">Target Anggaran (IDR) *</label>
                        <input type="number" name="allocated_budget" required value="5000000"
                               class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                    </div>

                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Ikon Emoji</label>
                        <input type="text" name="icon" value="💰" maxlength="5"
                               class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 text-center focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                    </div>
                </div>

                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" @click="createCategoryModalOpen = false" class="px-4 py-2.5 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-xl font-semibold transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 bg-stone-900 hover:bg-stone-800 text-white rounded-xl font-bold uppercase tracking-wider transition-colors cursor-pointer shadow-2xs">
                        Simpan Kategori
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
