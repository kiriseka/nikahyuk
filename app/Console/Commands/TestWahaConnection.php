<?php

namespace App\Console\Commands;

use App\Services\WahaService;
use Illuminate\Console\Command;

class TestWahaConnection extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'waha:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test connection to the configured WAHA (WhatsApp HTTP API) server';

    /**
     * Execute the console command.
     */
    public function handle(WahaService $waha): int
    {
        $baseUrl = config('services.waha.base_url', env('WAHA_BASE_URL'));
        $apiKey = config('services.waha.api_key', env('WAHA_API_KEY'));

        $this->info('=== Uji Koneksi WAHA Server ===');
        $this->line('Base URL : '.($baseUrl ?: '(belum diatur)'));
        $this->line('API Key  : '.($apiKey ? substr($apiKey, 0, 4).'****' : '(kosong)'));
        $this->newLine();

        $this->comment('Sedang menghubungi WAHA Server...');
        $result = $waha->checkConnection();

        if ($result['connected']) {
            $this->info('✅ SUKSES: Server WAHA Terhubung!');
            $this->table(['Parameter', 'Nilai'], [
                ['Status', '🟢 Online / Connected'],
                ['Version', $result['version']],
                ['Engine', $result['engine']],
            ]);

            $sessions = $waha->getSessions();
            $this->line('Jumlah Sesi di Server: '.count($sessions));

            if (! empty($sessions)) {
                $sessionRows = [];
                foreach ($sessions as $s) {
                    $sessionRows[] = [
                        $s['name'] ?? '-',
                        $s['status'] ?? '-',
                        isset($s['me']['id']) ? $s['me']['id'] : '-',
                        isset($s['me']['pushName']) ? $s['me']['pushName'] : '-',
                    ];
                }
                $this->table(['Session Name', 'Status', 'Phone ID', 'Push Name'], $sessionRows);
            }

            return Command::SUCCESS;
        }

        $this->error('❌ GAGAL KONEKSI:');
        $this->error($result['message']);
        $this->newLine();
        $this->comment('Tips Troubleshooting:');
        $this->line('1. Pastikan Docker WAHA aktif: docker ps | grep waha');
        $this->line('2. Pastikan port 3000 sudah dibuka di firewall aaPanel.');
        $this->line('3. Pastikan WAHA_BASE_URL dan WAHA_API_KEY di .env sudah sesuai.');

        return Command::FAILURE;
    }
}
