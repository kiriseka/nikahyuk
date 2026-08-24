<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WahaService
{
    protected string $baseUrl;

    protected ?string $apiKey;

    public function __construct(?string $baseUrl = null, ?string $apiKey = null)
    {
        $this->baseUrl = rtrim($baseUrl ?: config('services.waha.base_url', env('WAHA_BASE_URL', 'http://127.0.0.1:3000')), '/');
        $this->apiKey = $apiKey ?: config('services.waha.api_key', env('WAHA_API_KEY'));
    }

    /**
     * Build HTTP client with base configuration.
     */
    protected function client(int $timeout = 25)
    {
        $headers = [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ];

        if (! empty($this->apiKey)) {
            $headers['X-Api-Key'] = $this->apiKey;
        }

        return Http::withHeaders($headers)->timeout($timeout);
    }

    /**
     * Check if WAHA server is reachable and valid.
     *
     * @return array{connected: bool, message: string, version: ?string, engine: ?string}
     */
    public function checkConnection(): array
    {
        if (empty($this->baseUrl)) {
            return [
                'connected' => false,
                'message' => 'WAHA_BASE_URL belum diatur di file .env',
                'version' => null,
                'engine' => null,
            ];
        }

        try {
            $response = $this->client()->get("{$this->baseUrl}/api/version");

            if ($response->successful()) {
                $data = $response->json();

                return [
                    'connected' => true,
                    'message' => 'Terhubung ke WAHA Server',
                    'version' => $data['version'] ?? 'waha-core',
                    'engine' => $data['engine'] ?? 'NOWEB',
                ];
            }

            if ($response->status() === 401 || $response->status() === 403) {
                return [
                    'connected' => false,
                    'message' => 'WAHA Server merespons tapi WAHA_API_KEY tidak cocok (Unauthorized)',
                    'version' => null,
                    'engine' => null,
                ];
            }

            return [
                'connected' => false,
                'message' => 'WAHA Server merespons dengan status HTTP '.$response->status(),
                'version' => null,
                'engine' => null,
            ];
        } catch (\Throwable $e) {
            return [
                'connected' => false,
                'message' => 'Gagal menghubungi WAHA Server: '.$e->getMessage(),
                'version' => null,
                'engine' => null,
            ];
        }
    }

    /**
     * Get all sessions from WAHA.
     */
    public function getSessions(): array
    {
        try {
            $response = $this->client()->get("{$this->baseUrl}/api/sessions", ['all' => 'true']);
            if ($response->successful()) {
                return $response->json() ?? [];
            }
        } catch (\Throwable $e) {
            Log::error('WAHA getSessions error: '.$e->getMessage());
        }

        return [];
    }

    /**
     * Get session status for a specific couple session name.
     *
     * @return array{status: string, me: ?array, qr: ?string}
     */
    public function getSession(string $sessionName): ?array
    {
        try {
            $response = $this->client()->get("{$this->baseUrl}/api/sessions/{$sessionName}");
            if ($response->successful()) {
                return $response->json();
            }
        } catch (\Throwable $e) {
            Log::error("WAHA getSession [{$sessionName}] error: ".$e->getMessage());
        }

        return null;
    }

    /**
     * Start a session or get existing one. If session is stopped or failed, restart it.
     */
    public function startSession(string $sessionName): array
    {
        try {
            $existing = $this->getSession($sessionName);

            if ($existing) {
                $status = $existing['status'] ?? 'STOPPED';

                if (in_array($status, ['FAILED', 'STOPPED'], true)) {
                    return $this->restartSession($sessionName);
                }

                if ($status === 'SCAN_QR_CODE') {
                    $qr = $this->getQrCode($sessionName);
                    if ($qr) {
                        return [
                            'success' => true,
                            'data' => $existing,
                        ];
                    }

                    // QR might have timed out, restart session to generate fresh QR
                    return $this->restartSession($sessionName);
                }

                if ($status === 'WORKING') {
                    return [
                        'success' => true,
                        'data' => $existing,
                    ];
                }
            }

            $response = $this->client()->post("{$this->baseUrl}/api/sessions/start", [
                'name' => $sessionName,
            ]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                ];
            }

            // Fallback: try create session if start endpoint returns 404/400
            $createResponse = $this->client()->post("{$this->baseUrl}/api/sessions", [
                'name' => $sessionName,
            ]);

            if ($createResponse->successful()) {
                return [
                    'success' => true,
                    'data' => $createResponse->json(),
                ];
            }

            return [
                'success' => false,
                'message' => $response->json('message') ?? 'Gagal memulai sesi WAHA',
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Restart an existing WAHA session.
     */
    public function restartSession(string $sessionName): array
    {
        try {
            // Try restart endpoint
            $restartRes = $this->client()->post("{$this->baseUrl}/api/sessions/{$sessionName}/restart");
            if ($restartRes->successful()) {
                return [
                    'success' => true,
                    'data' => $restartRes->json(),
                ];
            }

            // Fallback: Stop then Start
            $this->client()->post("{$this->baseUrl}/api/sessions/{$sessionName}/stop");
            usleep(300000); // 300ms

            $startRes = $this->client()->post("{$this->baseUrl}/api/sessions/start", [
                'name' => $sessionName,
            ]);

            if ($startRes->successful()) {
                return [
                    'success' => true,
                    'data' => $startRes->json(),
                ];
            }

            return [
                'success' => false,
                'message' => $startRes->json('message') ?? 'Gagal me-restart sesi WAHA',
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Get QR Code image formatted as a displayable Data URI (data:image/png;base64,...).
     */
    public function getQrCode(string $sessionName): ?string
    {
        try {
            // Path 1: GET /api/{session}/auth/qr
            $response = $this->client()->get("{$this->baseUrl}/api/{$sessionName}/auth/qr");

            if ($response->successful()) {
                $contentType = $response->header('Content-Type') ?? '';

                if (str_contains($contentType, 'image/')) {
                    return 'data:'.$contentType.';base64,'.base64_encode($response->body());
                }

                $json = $response->json();
                if (is_array($json)) {
                    $mimetype = $json['mimetype'] ?? 'image/png';
                    $data = $json['data'] ?? $json['qr'] ?? $json['raw'] ?? null;

                    if (! empty($data)) {
                        if (str_starts_with($data, 'data:image/')) {
                            return $data;
                        }

                        return 'data:'.$mimetype.';base64,'.$data;
                    }
                }
            }

            // Path 2: GET /api/screenshot?session={session}
            $screenshotResponse = $this->client()->get("{$this->baseUrl}/api/screenshot", ['session' => $sessionName]);
            if ($screenshotResponse->successful()) {
                $contentType = $screenshotResponse->header('Content-Type') ?? 'image/png';
                if (str_contains($contentType, 'image/')) {
                    return 'data:'.$contentType.';base64,'.base64_encode($screenshotResponse->body());
                }
            }
        } catch (\Throwable $e) {
            Log::error("WAHA getQrCode [{$sessionName}] error: ".$e->getMessage());
        }

        return null;
    }

    /**
     * Send a WhatsApp text message to a recipient.
     *
     * @return array{success: bool, message_id: ?string, error: ?string}
     */
    public function sendText(string $sessionName, string $phoneNumber, string $message): array
    {
        $cleanPhone = preg_replace('/[^0-9]/', '', $phoneNumber);

        // Convert leading 0 to 62
        if (str_starts_with($cleanPhone, '0')) {
            $cleanPhone = '62'.substr($cleanPhone, 1);
        }

        if (empty($cleanPhone)) {
            return [
                'success' => false,
                'message_id' => null,
                'error' => 'Nomor telepon tidak valid',
            ];
        }

        $chatId = "{$cleanPhone}@c.us";

        try {
            $response = $this->client(50)->post("{$this->baseUrl}/api/sendText", [
                'session' => $sessionName,
                'chatId' => $chatId,
                'text' => $message,
            ]);

            if ($response->successful()) {
                $data = $response->json();

                return [
                    'success' => true,
                    'message_id' => $data['id'] ?? null,
                    'error' => null,
                ];
            }

            return [
                'success' => false,
                'message_id' => null,
                'error' => $response->json('message') ?? 'Gagal mengirim pesan via WAHA',
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message_id' => null,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Stop and logout a session.
     */
    public function logoutSession(string $sessionName): bool
    {
        try {
            $response = $this->client()->post("{$this->baseUrl}/api/sessions/{$sessionName}/logout");
            if ($response->successful()) {
                return true;
            }

            $stopResponse = $this->client()->post("{$this->baseUrl}/api/sessions/{$sessionName}/stop");

            return $stopResponse->successful();
        } catch (\Throwable $e) {
            Log::error("WAHA logoutSession [{$sessionName}] error: ".$e->getMessage());

            return false;
        }
    }
}
