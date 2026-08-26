<?php

namespace App\Http\Controllers\Couple;

use App\Http\Controllers\Controller;
use App\Models\Couple;
use App\Models\Guest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\View\View;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GuestController extends Controller
{
    /**
     * Display a listing of the guests.
     */
    public function index(Request $request, Couple $couple): View
    {
        $query = $couple->guests()->latest();

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('table_number', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && in_array($request->get('status'), ['pending', 'attending', 'declined'], true)) {
            $query->where('rsvp_status', $request->get('status'));
        }

        if ($request->filled('category') && in_array($request->get('category'), ['regular', 'vip', 'family', 'close_friends'], true)) {
            $query->where('category', $request->get('category'));
        }

        if ($request->filled('wa_status')) {
            if ($request->get('wa_status') === 'sent') {
                $query->where(function ($q) {
                    $q->where('whatsapp_send_status', 'sent')
                        ->orWhereNotNull('whatsapp_sent_at');
                });
            } elseif ($request->get('wa_status') === 'unsent') {
                $query->where(function ($q) {
                    $q->where('whatsapp_send_status', 'unsent')
                        ->orWhereNull('whatsapp_send_status');
                })->whereNull('whatsapp_sent_at');
            }
        }

        $guests = $query->paginate(20)->withQueryString();

        $stats = [
            'total' => $couple->guests()->count(),
            'attending' => $couple->guests()->where('rsvp_status', 'attending')->count(),
            'headcount' => $couple->guests()->where('rsvp_status', 'attending')->sum('party_size'),
            'pending' => $couple->guests()->where('rsvp_status', 'pending')->count(),
            'declined' => $couple->guests()->where('rsvp_status', 'declined')->count(),
            'vip' => $couple->guests()->where('category', 'vip')->count(),
            'family' => $couple->guests()->where('category', 'family')->count(),
            'close_friends' => $couple->guests()->where('category', 'close_friends')->count(),
            'regular' => $couple->guests()->where(function ($q) {
                $q->where('category', 'regular')->orWhereNull('category');
            })->count(),
            'whatsapp_sent' => $couple->totalGuestsWhatsappSent(),
            'whatsapp_unsent' => $couple->totalGuestsWhatsappUnsent(),
        ];

        return view('couple.guests.index', compact('couple', 'guests', 'stats'));
    }

    /**
     * Show the form for creating a new guest.
     */
    public function create(Request $request, Couple $couple): View|RedirectResponse
    {
        if (! $couple->canAddGuest(1)) {
            return redirect()->route('couple.guests.index', $couple)
                ->with('error', "Kuota tamu untuk Paket {$couple->plan_label} telah mencapai batas maksimum ({$couple->guests_limit} tamu). Silakan upgrade paket akun Anda untuk menambah tamu.")
                ->with('show_upsell', [
                    'title' => '👥 Kuota Daftar Tamu Penuh',
                    'message' => "Kuota tamu untuk Paket {$couple->plan_label} telah mencapai batas maksimum ({$couple->guests_limit} tamu). Tingkatkan paket Anda untuk mengundang lebih banyak kerabat.",
                    'icon' => '👥',
                ]);
        }

        return view('couple.guests.form', compact('couple'));
    }

    /**
     * Store a newly created guest.
     */
    public function store(Request $request, Couple $couple): RedirectResponse
    {
        if (! $couple->canAddGuest(1)) {
            return redirect()->route('couple.guests.index', $couple)
                ->with('error', "Kuota tamu untuk Paket {$couple->plan_label} telah mencapai batas maksimum ({$couple->guests_limit} tamu). Silakan upgrade paket akun Anda untuk menambah lebih banyak tamu.")
                ->with('show_upsell', [
                    'title' => '👥 Kuota Daftar Tamu Penuh',
                    'message' => "Kuota tamu untuk Paket {$couple->plan_label} telah mencapai batas maksimum ({$couple->guests_limit} tamu). Tingkatkan paket Anda untuk mengundang lebih banyak kerabat.",
                    'icon' => '👥',
                ]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'party_size' => ['required', 'integer', 'min:1', 'max:20'],
            'rsvp_status' => ['required', 'in:pending,attending,declined'],
            'category' => ['nullable', 'in:regular,vip,family,close_friends'],
            'table_number' => ['nullable', 'string', 'max:50'],
            'dietary_notes' => ['nullable', 'string', 'max:500'],
            'custom_greeting' => ['nullable', 'string', 'max:1000'],
        ]);

        if (! $couple->canUseSegmentation()) {
            if ($request->filled('table_number') || ($request->filled('category') && $request->input('category') !== 'regular')) {
                return back()->withInput()->withErrors([
                    'category' => 'Fitur segmentasi kategori tamu (VIP, Keluarga, Sahabat) dan penataan nomor meja hanya tersedia untuk Paket Silver dan Gold VIP. Silakan upgrade paket akun Anda.',
                ])->with('show_upsell', [
                    'title' => '🏷️ Fitur Kategori & Nomor Meja Terkunci',
                    'message' => 'Fitur pengelompokan tamu VIP, Keluarga, Sahabat, dan penataan nomor meja tersedia mulai dari Paket Silver (Rp 99.000) dan Gold VIP.',
                    'icon' => '🏷️',
                    'plan' => 'silver',
                ]);
            }
            $validated['category'] = 'regular';
            $validated['table_number'] = null;
        } else {
            $validated['category'] = $validated['category'] ?? 'regular';
        }

        $couple->guests()->create([
            ...$validated,
            'unique_token' => Str::random(32),
            'responded_at' => $validated['rsvp_status'] !== 'pending' ? now() : null,
        ]);

        return redirect()->route('couple.guests.index', $couple)
            ->with('success', 'Tamu berhasil ditambahkan.');
    }

    /**
     * Show the form for editing a guest.
     */
    public function edit(Request $request, Couple $couple, Guest $guest): View
    {
        abort_unless($guest->couple_id === $couple->id, 404);

        return view('couple.guests.form', compact('couple', 'guest'));
    }

    /**
     * Update an existing guest.
     */
    public function update(Request $request, Couple $couple, Guest $guest): RedirectResponse
    {
        abort_unless($guest->couple_id === $couple->id, 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'party_size' => ['required', 'integer', 'min:1', 'max:20'],
            'rsvp_status' => ['required', 'in:pending,attending,declined'],
            'category' => ['nullable', 'in:regular,vip,family,close_friends'],
            'table_number' => ['nullable', 'string', 'max:50'],
            'dietary_notes' => ['nullable', 'string', 'max:500'],
            'custom_greeting' => ['nullable', 'string', 'max:1000'],
        ]);

        if (! $couple->canUseSegmentation()) {
            if ($request->filled('table_number') || ($request->filled('category') && $request->input('category') !== 'regular')) {
                return back()->withInput()->withErrors([
                    'category' => 'Fitur segmentasi kategori tamu (VIP, Keluarga, Sahabat) dan penataan nomor meja hanya tersedia untuk Paket Silver dan Gold VIP. Silakan upgrade paket akun Anda.',
                ])->with('show_upsell', [
                    'title' => '🏷️ Fitur Kategori & Nomor Meja Terkunci',
                    'message' => 'Fitur pengelompokan tamu VIP, Keluarga, Sahabat, dan penataan nomor meja tersedia mulai dari Paket Silver (Rp 99.000) dan Gold VIP.',
                    'icon' => '🏷️',
                    'plan' => 'silver',
                ]);
            }
            $validated['category'] = 'regular';
            $validated['table_number'] = null;
        } else {
            $validated['category'] = $validated['category'] ?? ($guest->category ?? 'regular');
        }

        if ($guest->rsvp_status === 'pending' && $validated['rsvp_status'] !== 'pending') {
            $validated['responded_at'] = now();
        }

        $guest->update($validated);

        return redirect()->route('couple.guests.index', $couple)
            ->with('success', 'Data tamu berhasil diperbarui.');
    }

    /**
     * Remove a guest from storage.
     */
    public function destroy(Request $request, Couple $couple, Guest $guest): RedirectResponse
    {
        abort_unless($guest->couple_id === $couple->id, 404);

        $guest->delete();

        return redirect()->route('couple.guests.index', $couple)
            ->with('success', 'Tamu berhasil dihapus.');
    }

    /**
     * Show the bulk import page.
     */
    public function importForm(Request $request, Couple $couple): View|RedirectResponse
    {
        if (! $couple->canAddGuest(1)) {
            return redirect()->route('couple.guests.index', $couple)
                ->with('error', "Kuota tamu untuk Paket {$couple->plan_label} telah mencapai batas maksimum ({$couple->guests_limit} tamu). Silakan upgrade paket akun Anda untuk mengimpor tamu baru.")
                ->with('show_upsell', [
                    'title' => '👥 Kuota Tamu Telah Penuh',
                    'message' => "Paket <strong>{$couple->plan_label}</strong> Anda telah mencapai batas maksimal <strong>{$couple->guests_limit} tamu</strong>.<br><br>Upgrade ke <strong>Paket Bronze (100 Tamu)</strong>, <strong>Silver (350 Tamu)</strong>, atau <strong>Gold VIP (Unlimited Tamu)</strong> untuk mengimpor seluruh daftar tamu Anda!",
                    'icon' => '👥',
                ]);
        }

        return view('couple.guests.import', compact('couple'));
    }

    /**
     * Process bulk import from Excel (xlsx, xls), CSV, or raw text input.
     */
    public function import(Request $request, Couple $couple): RedirectResponse
    {
        $request->validate([
            'excel_file' => [
                'nullable',
                'file',
                'max:10240',
                function ($attribute, $value, $fail) {
                    if ($value instanceof UploadedFile) {
                        $ext = strtolower($value->getClientOriginalExtension());
                        if (! in_array($ext, ['xlsx', 'xls', 'csv', 'txt'])) {
                            $fail('File excel harus berupa file dengan ekstensi: .xlsx, .xls, .csv, atau .txt.');
                        }
                    }
                },
            ],
            'raw_text' => ['nullable', 'string', 'max:50000'],
        ]);

        if (! $request->hasFile('excel_file') && ! $request->filled('raw_text')) {
            return back()->withErrors(['excel_file' => 'Silakan upload file Excel (.xlsx) atau tempelkan daftar nama tamu.']);
        }

        $rows = [];

        if ($request->hasFile('excel_file')) {
            $file = $request->file('excel_file');
            try {
                $spreadsheet = IOFactory::load($file->getRealPath());
                $worksheet = $spreadsheet->getActiveSheet();
                $data = $worksheet->toArray(null, true, true, true);
            } catch (\Throwable $e) {
                return back()->withErrors(['excel_file' => 'Gagal membaca file spreadsheet. Pastikan file berformat Excel (.xlsx / .xls) atau CSV yang valid.']);
            }

            $isFirstRow = true;
            foreach ($data as $row) {
                // Read columns A: Nama, B: No HP, C: Pax, D: Catatan Makanan, E: Kategori, F: Nomor Meja
                $name = trim((string) ($row['A'] ?? ''));
                $phone = trim((string) ($row['B'] ?? ''));
                $partySize = trim((string) ($row['C'] ?? ''));
                $dietary = trim((string) ($row['D'] ?? ''));
                $catRaw = strtolower(trim((string) ($row['E'] ?? '')));
                $tableNumber = trim((string) ($row['F'] ?? ''));

                // Skip header row if it contains column labels
                if ($isFirstRow) {
                    $isFirstRow = false;
                    if (str_contains(strtolower($name), 'nama') || str_contains(strtolower($name), 'tamu') || str_contains(strtolower($name), 'name')) {
                        continue;
                    }
                }

                $category = match (true) {
                    str_contains($catRaw, 'vip') => 'vip',
                    str_contains($catRaw, 'keluarga') || str_contains($catRaw, 'family') => 'family',
                    str_contains($catRaw, 'sahabat') || str_contains($catRaw, 'teman') || str_contains($catRaw, 'friend') => 'close_friends',
                    default => 'regular',
                };

                if (! empty($name)) {
                    $rows[] = [
                        'name' => $name,
                        'phone' => ! empty($phone) ? $phone : null,
                        'party_size' => is_numeric($partySize) && (int) $partySize > 0 ? (int) $partySize : 1,
                        'dietary_notes' => ! empty($dietary) ? $dietary : null,
                        'category' => $category,
                        'table_number' => ! empty($tableNumber) ? $tableNumber : null,
                    ];
                }
            }
        } elseif ($request->filled('raw_text')) {
            $lines = explode("\n", (string) $request->input('raw_text'));
            foreach ($lines as $line) {
                $line = trim($line);
                if (empty($line)) {
                    continue;
                }

                $parts = str_getcsv($line);
                $name = trim($parts[0] ?? '');
                $phone = isset($parts[1]) && trim($parts[1]) !== '' ? trim($parts[1]) : null;
                $partySize = isset($parts[2]) && is_numeric(trim($parts[2])) ? (int) trim($parts[2]) : 1;
                $dietary = isset($parts[3]) && trim($parts[3]) !== '' ? trim($parts[3]) : null;
                $catRaw = isset($parts[4]) ? strtolower(trim($parts[4])) : '';
                $tableNumber = isset($parts[5]) && trim($parts[5]) !== '' ? trim($parts[5]) : null;

                $category = match (true) {
                    str_contains($catRaw, 'vip') => 'vip',
                    str_contains($catRaw, 'keluarga') || str_contains($catRaw, 'family') => 'family',
                    str_contains($catRaw, 'sahabat') || str_contains($catRaw, 'teman') || str_contains($catRaw, 'friend') => 'close_friends',
                    default => 'regular',
                };

                if (! empty($name)) {
                    $rows[] = [
                        'name' => $name,
                        'phone' => $phone,
                        'party_size' => $partySize ?: 1,
                        'dietary_notes' => $dietary,
                        'category' => $category,
                        'table_number' => $tableNumber,
                    ];
                }
            }
        }

        if (! empty($rows) && ! $couple->canAddGuest(count($rows))) {
            $remaining = max(0, ($couple->guests_limit ?? 999999) - $couple->guests()->count());
            $importCount = count($rows);

            return back()->withErrors(['excel_file' => "Jumlah tamu yang diimpor ({$importCount} tamu) melebihi sisa kuota akun Anda ({$remaining} tamu tersisa pada Paket {$couple->plan_label}). Silakan upgrade paket untuk kuota lebih besar."])
                ->with('show_upsell', [
                    'title' => '👥 Kuota Tamu Terlampaui',
                    'message' => "Jumlah data impor ({$importCount} baris) melebihi kuota <strong>Paket {$couple->plan_label}</strong>.<br><br>Upgrade paket untuk kuota tamu lebih besar!",
                    'icon' => '👥',
                ]);
        }

        $canSegment = $couple->canUseSegmentation();
        $count = 0;
        foreach ($rows as $row) {
            $couple->guests()->create([
                'name' => $row['name'],
                'phone' => $row['phone'],
                'party_size' => $row['party_size'],
                'dietary_notes' => $row['dietary_notes'] ?? null,
                'category' => $canSegment ? ($row['category'] ?? 'regular') : 'regular',
                'table_number' => $canSegment ? ($row['table_number'] ?? null) : null,
                'rsvp_status' => 'pending',
                'unique_token' => Str::random(32),
            ]);
            $count++;
        }

        return redirect()->route('couple.guests.index', $couple)
            ->with('success', "{$count} tamu berhasil diimpor ke dalam sistem.");
    }

    /**
     * Download an Excel template (.xlsx) for bulk guest import.
     */
    public function downloadTemplate(Couple $couple): StreamedResponse
    {
        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Template Daftar Tamu');

        // Headers
        $headers = [
            'A1' => 'Nama Tamu (Wajib)',
            'B1' => 'Nomor WhatsApp (Opsional)',
            'C1' => 'Jumlah Undangan / Pax',
            'D1' => 'Catatan Makanan (Opsional)',
            'E1' => 'Kategori (VIP / Keluarga / Sahabat / Reguler)',
            'F1' => 'Nomor Meja (Opsional)',
        ];

        foreach ($headers as $cell => $value) {
            $sheet->setCellValue($cell, $value);
        }

        // Header Styling
        $headerStyle = [
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 11,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '292524'], // Dark Stone
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'D6D3D1'],
                ],
            ],
        ];
        $sheet->getStyle('A1:F1')->applyFromArray($headerStyle);
        $sheet->getRowDimension(1)->setRowHeight(28);

        // Example Rows
        $sampleData = [
            ['Budi Santoso & Keluarga', '6281234567890', 2, 'Halal', 'Keluarga', 'Meja A-1'],
            ['Bpk. Ir. H. Bambang Wijaya (VIP)', '6289876543210', 2, 'Vegetarian', 'VIP', 'VIP 01'],
            ['Siti Nurhaliza & Pasangan', '6281112223334', 2, '', 'Sahabat', 'Meja B-3'],
            ['Ahmad Fauzi', '6285556667778', 1, '', 'Reguler', ''],
        ];

        $rowIndex = 2;
        foreach ($sampleData as $row) {
            $sheet->setCellValueExplicit('A'.$rowIndex, $row[0], DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('B'.$rowIndex, $row[1], DataType::TYPE_STRING);
            $sheet->setCellValue('C'.$rowIndex, $row[2]);
            $sheet->setCellValueExplicit('D'.$rowIndex, $row[3], DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('E'.$rowIndex, $row[4], DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('F'.$rowIndex, $row[5], DataType::TYPE_STRING);

            $sheet->getStyle("A{$rowIndex}:F{$rowIndex}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN)->getColor()->setRGB('E7E5E4');
            $sheet->getStyle("C{$rowIndex}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("E{$rowIndex}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("F{$rowIndex}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $rowIndex++;
        }

        // Auto-fit column widths
        foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $filename = 'template-tamu-temanhidup.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /**
     * Export all guests to a beautifully formatted Excel (.xlsx) file.
     */
    public function export(Request $request, Couple $couple): StreamedResponse
    {
        $guests = $couple->guests()->orderBy('name')->get();

        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Daftar Tamu Undangan');

        // Document Title Row
        $sheet->setCellValue('A1', "Daftar Tamu Pernikahan: {$couple->bride_name} & {$couple->groom_name}");
        $sheet->mergeCells('A1:J1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14)->setColor(new Color('292524'));
        $sheet->getRowDimension(1)->setRowHeight(30);
        $sheet->getStyle('A1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

        // Table Headers
        $headers = [
            'A2' => 'No',
            'B2' => 'Nama Tamu',
            'C2' => 'Nomor WhatsApp',
            'D2' => 'Kategori',
            'E2' => 'Nomor Meja',
            'F2' => 'Jumlah Pax',
            'G2' => 'Status RSVP',
            'H2' => 'Catatan Makanan',
            'I2' => 'Link Undangan Tamu',
            'J2' => 'Link Kirim WhatsApp',
        ];

        foreach ($headers as $cell => $value) {
            $sheet->setCellValue($cell, $value);
        }

        $headerStyle = [
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 10,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '292524'], // Dark Stone
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '78716C'],
                ],
            ],
        ];
        $sheet->getStyle('A2:J2')->applyFromArray($headerStyle);
        $sheet->getRowDimension(2)->setRowHeight(24);

        $rowNum = 3;
        $index = 1;
        foreach ($guests as $guest) {
            $inviteUrl = route('invite.show', ['couple' => $couple->slug, 't' => $guest->unique_token, 'to' => $guest->name]);
            $statusLabel = match ($guest->rsvp_status) {
                'attending' => 'HADIR',
                'declined' => 'TIDAK HADIR',
                default => 'MENUNGGU',
            };

            $sheet->setCellValue('A'.$rowNum, $index);
            $sheet->setCellValueExplicit('B'.$rowNum, $guest->name, DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('C'.$rowNum, $guest->phone ?? '-', DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('D'.$rowNum, $guest->category_label, DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('E'.$rowNum, $guest->table_number ?? '-', DataType::TYPE_STRING);
            $sheet->setCellValue('F'.$rowNum, $guest->party_size);
            $sheet->setCellValue('G'.$rowNum, $statusLabel);
            $sheet->setCellValueExplicit('H'.$rowNum, $guest->dietary_notes ?: '-', DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('I'.$rowNum, $inviteUrl, DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('J'.$rowNum, $guest->whatsapp_link, DataType::TYPE_STRING);

            // Row styling
            $sheet->getStyle("A{$rowNum}:J{$rowNum}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN)->getColor()->setRGB('E7E5E4');
            $sheet->getStyle("A{$rowNum}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("C{$rowNum}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("D{$rowNum}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("E{$rowNum}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("F{$rowNum}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("G{$rowNum}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            // Color badge for RSVP status
            if ($guest->rsvp_status === 'attending') {
                $sheet->getStyle("G{$rowNum}")->getFont()->setColor(new Color('15803D'))->setBold(true);
            } elseif ($guest->rsvp_status === 'declined') {
                $sheet->getStyle("G{$rowNum}")->getFont()->setColor(new Color('DC2626'));
            } else {
                $sheet->getStyle("G{$rowNum}")->getFont()->setColor(new Color('D97706'));
            }

            $rowNum++;
            $index++;
        }

        // Auto-fit column widths
        foreach (range('A', 'J') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $filename = "daftar-tamu-{$couple->slug}.xlsx";

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
