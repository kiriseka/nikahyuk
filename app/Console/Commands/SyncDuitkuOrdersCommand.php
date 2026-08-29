<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Services\DuitkuService;
use Illuminate\Console\Command;

class SyncDuitkuOrdersCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'duitku:sync-orders {--hours=48 : Look back hours for pending orders}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Synchronize live pending order payment statuses from Duitku API';

    /**
     * Execute the console command.
     */
    public function handle(DuitkuService $duitkuService): int
    {
        $hours = (int) $this->option('hours');

        $pendingOrders = Order::query()
            ->where('status', Order::STATUS_PENDING)
            ->where('created_at', '>=', now()->subHours($hours))
            ->get();

        $this->info("Found {$pendingOrders->count()} pending order(s) within the last {$hours} hours.");

        $syncedCount = 0;
        $paidCount = 0;

        foreach ($pendingOrders as $order) {
            $this->line("Checking Order #{$order->order_number} (Amount: {$order->amount_formatted})...");

            $isPaid = $duitkuService->syncOrderStatus($order);

            if ($isPaid) {
                $paidCount++;
                $this->info("✓ Order #{$order->order_number} settled and couple upgraded!");
            } else {
                $this->line("  Order #{$order->order_number} current status: {$order->fresh()->status}");
            }

            $syncedCount++;
        }

        $this->info("Sync completed: {$syncedCount} orders inspected, {$paidCount} newly paid.");

        return Command::SUCCESS;
    }
}
