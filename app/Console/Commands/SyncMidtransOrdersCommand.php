<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Console\Command;

class SyncMidtransOrdersCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'midtrans:sync {order_number? : Optional specific order number to synchronize}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Synchronize pending order payment statuses directly from Midtrans API';

    /**
     * Execute the console command.
     */
    public function handle(MidtransService $midtransService): int
    {
        $orderNumber = $this->argument('order_number');

        if ($orderNumber) {
            $orders = Order::where('order_number', $orderNumber)->get();
        } else {
            $orders = Order::where('status', Order::STATUS_PENDING)->get();
        }

        if ($orders->isEmpty()) {
            $this->info('Tidak ada order pending yang perlu disinkronkan.');

            return Command::SUCCESS;
        }

        $this->info("Menyinkronkan {$orders->count()} order ke Midtrans API...");

        foreach ($orders as $order) {
            $this->line("Memeriksa Order #{$order->order_number}...");
            $isPaid = $midtransService->syncOrderStatus($order);

            if ($isPaid) {
                $this->info("✓ Order #{$order->order_number} BERHASIL LUNAS. Akun mempelai telah diupgrade ke: {$order->plan_tier_code}");
            } else {
                $this->comment("- Order #{$order->order_number} status saat ini: {$order->fresh()->status}");
            }
        }

        $this->info('Sinkronisasi selesai.');

        return Command::SUCCESS;
    }
}
