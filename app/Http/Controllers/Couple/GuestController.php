<?php

namespace App\Http\Controllers\Couple;

use App\Http\Controllers\Controller;
use App\Models\Couple;
use App\Models\Guest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && in_array($request->get('status'), ['pending', 'attending', 'declined'], true)) {
            $query->where('rsvp_status', $request->get('status'));
        }

        $guests = $query->paginate(20)->withQueryString();

        $stats = [
            'total' => $couple->guests()->count(),
            'attending' => $couple->guests()->where('rsvp_status', 'attending')->count(),
            'headcount' => $couple->guests()->where('rsvp_status', 'attending')->sum('party_size'),
            'pending' => $couple->guests()->where('rsvp_status', 'pending')->count(),
            'declined' => $couple->guests()->where('rsvp_status', 'declined')->count(),
        ];

        return view('couple.guests.index', compact('couple', 'guests', 'stats'));
    }

    /**
     * Show the form for creating a new guest.
     */
    public function create(Request $request, Couple $couple): View
    {
        return view('couple.guests.form', compact('couple'));
    }

    /**
     * Store a newly created guest.
     */
    public function store(Request $request, Couple $couple): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'party_size' => ['required', 'integer', 'min:1', 'max:20'],
            'rsvp_status' => ['required', 'in:pending,attending,declined'],
            'dietary_notes' => ['nullable', 'string', 'max:500'],
        ]);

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
            'dietary_notes' => ['nullable', 'string', 'max:500'],
        ]);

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
    public function importForm(Request $request, Couple $couple): View
    {
        return view('couple.guests.import', compact('couple'));
    }

    /**
     * Process bulk import from Excel (xlsx, xls), CSV, or raw text input.
     */
    public function import(Request $request, Couple $couple): RedirectResponse
    {
        $request->validate([
            'excel_file' => ['nullable', 'file', 'mimes:xlsx,xls,csv,txt', 'max:10240'],
            'raw_text' => ['nullable', 'string', 'max:50000'],
        ]);

        if (! $request->hasFile('excel_file') && ! $request->filled('raw_text')) {
            return back()->withErrors(['excel_file' => 'Silakan upload file Excel (.xlsx) atau tempelkan daftar nama tamu.']);
        }

        $rows = [];

        if ($request->hasFile('excel_file')) {
            $file = $request->file('excel_file');
            $spreadsheet = IOFactory::load($file->getRealPath());
            $worksheet = $spreadsheet->getActiveSheet();
            $data = $worksheet->toArray(null, true, true, true);

            $isFirstRow = true;
            foreach ($data as $row) {
                // Read columns A: Nama, B: No HP, C: Pax, D: Catatan Makanan
                $name = trim((string) ($row['A'] ?? ''));
                $phone = trim((string) ($row['B'] ?? ''));
                $partySize = trim((string) ($row['C'] ?? ''));
                $dietary = trim((string) ($row['D'] ?? ''));

                // Skip header row if it contains column labels
                if ($isFirstRow) {
                    $isFirstRow = false;
                    if (str_contains(strtolower($name), 'nama') || str_contains(strtolower($name), 'tamu') || str_contains(strtolower($name), 'name')) {
                        continue;
                    }
                }

                if (! empty($name)) {
                    $rows[] = [
                        'name' => $name,
                        'phone' => ! empty($phone) ? $phone : null,
                        'party_size' => is_numeric($partySize) && (int) $partySize > 0 ? (int) $partySize : 1,
                        'dietary_notes' => ! empty($dietary) ? $dietary : null,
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

                if (! empty($name)) {
                    $rows[] = [
                        'name' => $name,
                        'phone' => $phone,
                        'party_size' => $partySize ?: 1,
                        'dietary_notes' => $dietary,
                    ];
                }
            }
        }

        $count = 0;
        foreach ($rows as $row) {
            $couple->guests()->create([
                'name' => $row['name'],
                'phone' => $row['phone'],
                'party_size' => $row['party_size'],
                'dietary_notes' => $row['dietary_notes'] ?? null,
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
        $sheet->getStyle('A1:D1')->applyFromArray($headerStyle);
        $sheet->getRowDimension(1)->setRowHeight(28);

        // Example Rows
        $sampleData = [
            ['Budi Santoso & Keluarga', '6281234567890', 2, 'Halal'],
            ['Siti Nurhaliza & Pasangan', '6289876543210', 2, 'Vegetarian'],
            ['Keluarga Besar Bpk. Hendra', '6281112223334', 4, ''],
            ['Ahmad Fauzi', '6285556667778', 1, ''],
        ];

        $rowIndex = 2;
        foreach ($sampleData as $row) {
            $sheet->setCellValueExplicit('A'.$rowIndex, $row[0], DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('B'.$rowIndex, $row[1], DataType::TYPE_STRING);
            $sheet->setCellValue('C'.$rowIndex, $row[2]);
            $sheet->setCellValueExplicit('D'.$rowIndex, $row[3], DataType::TYPE_STRING);

            $sheet->getStyle("A{$rowIndex}:D{$rowIndex}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN)->getColor()->setRGB('E7E5E4');
            $sheet->getStyle("C{$rowIndex}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $rowIndex++;
        }

        // Auto-fit column widths
        foreach (['A', 'B', 'C', 'D'] as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $filename = 'template-tamu-nikahyuk.xlsx';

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
        $sheet->mergeCells('A1:H1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14)->setColor(new Color('292524'));
        $sheet->getRowDimension(1)->setRowHeight(30);
        $sheet->getStyle('A1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

        // Table Headers
        $headers = [
            'A2' => 'No',
            'B2' => 'Nama Tamu',
            'C2' => 'Nomor WhatsApp',
            'D2' => 'Jumlah Pax',
            'E2' => 'Status RSVP',
            'F2' => 'Catatan Makanan',
            'G2' => 'Link Undangan Tamu',
            'H2' => 'Link Kirim WhatsApp',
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
        $sheet->getStyle('A2:H2')->applyFromArray($headerStyle);
        $sheet->getRowDimension(2)->setRowHeight(24);

        $rowNum = 3;
        $index = 1;
        foreach ($guests as $guest) {
            $inviteUrl = route('invite.show', ['couple' => $couple->slug, 'to' => $guest->name]);
            $statusLabel = match ($guest->rsvp_status) {
                'attending' => 'HADIR',
                'declined' => 'TIDAK HADIR',
                default => 'MENUNGGU',
            };

            $sheet->setCellValue('A'.$rowNum, $index);
            $sheet->setCellValueExplicit('B'.$rowNum, $guest->name, DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('C'.$rowNum, $guest->phone ?? '-', DataType::TYPE_STRING);
            $sheet->setCellValue('D'.$rowNum, $guest->party_size);
            $sheet->setCellValue('E'.$rowNum, $statusLabel);
            $sheet->setCellValueExplicit('F'.$rowNum, $guest->dietary_notes ?: '-', DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('G'.$rowNum, $inviteUrl, DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('H'.$rowNum, $guest->whatsapp_link, DataType::TYPE_STRING);

            // Row styling
            $sheet->getStyle("A{$rowNum}:H{$rowNum}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN)->getColor()->setRGB('E7E5E4');
            $sheet->getStyle("A{$rowNum}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("C{$rowNum}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("D{$rowNum}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("E{$rowNum}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            // Color badge for RSVP status
            if ($guest->rsvp_status === 'attending') {
                $sheet->getStyle("E{$rowNum}")->getFont()->setColor(new Color('15803D'))->setBold(true);
            } elseif ($guest->rsvp_status === 'declined') {
                $sheet->getStyle("E{$rowNum}")->getFont()->setColor(new Color('DC2626'));
            } else {
                $sheet->getStyle("E{$rowNum}")->getFont()->setColor(new Color('D97706'));
            }

            $rowNum++;
            $index++;
        }

        // Auto-fit column widths
        foreach (range('A', 'H') as $col) {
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
