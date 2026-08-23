<?php

namespace App\Http\Controllers\Couple;

use App\Http\Controllers\Controller;
use App\Models\Couple;
use App\Models\Guest;
use App\Models\SeatingTable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SeatingTableController extends Controller
{
    /**
     * Display the seating chart planner.
     */
    public function index(Couple $couple): View
    {
        $canUse = $couple->canUseSeatingChart();
        $tables = $couple->seatingTables()->with('guests')->get();
        $totalTables = $tables->count();
        $tablesLimit = $couple->seating_tables_limit;
        $canAddTable = $couple->canAddSeatingTable();

        // Calculate total seating capacity & occupied seats
        $totalCapacity = $tables->sum('capacity');
        $totalAssignedGuests = $tables->sum(fn ($t) => $t->guests->sum('party_size'));
        $totalAssignedPax = $totalAssignedGuests;

        // Unassigned guests list for quick assignment modal/dropdown
        $unassignedGuests = $couple->guests()
            ->whereNull('seating_table_id')
            ->orderBy('name')
            ->get();

        return view('couple.seating.index', compact(
            'couple',
            'canUse',
            'tables',
            'totalTables',
            'tablesLimit',
            'canAddTable',
            'totalCapacity',
            'totalAssignedPax',
            'unassignedGuests'
        ));
    }

    /**
     * Create a new seating table.
     */
    public function store(Request $request, Couple $couple): RedirectResponse
    {
        if (! $couple->canAddSeatingTable()) {
            return redirect()->route('couple.seating.index', $couple)
                ->with('show_upsell', true)
                ->with('error', 'Batas maksimal meja untuk paket Anda telah tercapai. Silakan upgrade ke paket Gold VIP untuk meja tanpa batas.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'capacity' => ['required', 'integer', 'min:1', 'max:50'],
            'shape' => ['required', 'string', 'in:round,rectangular,vip'],
            'location_zone' => ['nullable', 'string', 'max:150'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $maxSort = (int) $couple->seatingTables()->max('sort_order');

        $couple->seatingTables()->create([
            'name' => $validated['name'],
            'capacity' => $validated['capacity'],
            'shape' => $validated['shape'],
            'location_zone' => $validated['location_zone'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'sort_order' => $maxSort + 1,
        ]);

        return redirect()->route('couple.seating.index', $couple)
            ->with('success', "Meja '{$validated['name']}' berhasil ditambahkan.");
    }

    /**
     * Update an existing seating table.
     */
    public function update(Request $request, Couple $couple, SeatingTable $seatingTable): RedirectResponse
    {
        abort_if($seatingTable->couple_id !== $couple->id, 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'capacity' => ['required', 'integer', 'min:1', 'max:50'],
            'shape' => ['required', 'string', 'in:round,rectangular,vip'],
            'location_zone' => ['nullable', 'string', 'max:150'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $seatingTable->update($validated);

        return redirect()->route('couple.seating.index', $couple)
            ->with('success', "Data Meja '{$seatingTable->name}' berhasil diperbarui.");
    }

    /**
     * Delete a seating table and unassign its guests.
     */
    public function destroy(Couple $couple, SeatingTable $seatingTable): RedirectResponse
    {
        abort_if($seatingTable->couple_id !== $couple->id, 403);

        $name = $seatingTable->name;

        // Unassign guests
        $couple->guests()->where('seating_table_id', $seatingTable->id)->update([
            'seating_table_id' => null,
        ]);

        $seatingTable->delete();

        return redirect()->route('couple.seating.index', $couple)
            ->with('success', "Meja '{$name}' telah dihapus dan tamu telah dipindahkan ke daftar belum memiliki meja.");
    }

    /**
     * Bulk assign guests to a specific table.
     */
    public function assignGuests(Request $request, Couple $couple, SeatingTable $seatingTable): RedirectResponse
    {
        abort_if($seatingTable->couple_id !== $couple->id, 403);

        $validated = $request->validate([
            'guest_ids' => ['required', 'array', 'min:1'],
            'guest_ids.*' => ['integer', 'exists:guests,id'],
        ]);

        $couple->guests()
            ->whereIn('id', $validated['guest_ids'])
            ->update([
                'seating_table_id' => $seatingTable->id,
                'table_number' => $seatingTable->name,
            ]);

        return redirect()->route('couple.seating.index', $couple)
            ->with('success', count($validated['guest_ids']).' tamu berhasil ditempatkan di '.$seatingTable->name.'.');
    }

    /**
     * Unassign a guest from their seating table.
     */
    public function unassignGuest(Couple $couple, Guest $guest): RedirectResponse
    {
        abort_if($guest->couple_id !== $couple->id, 403);

        $guest->update([
            'seating_table_id' => null,
            'table_number' => null,
        ]);

        return redirect()->route('couple.seating.index', $couple)
            ->with('success', "Tamu '{$guest->name}' telah dilepaskan dari meja.");
    }

    /**
     * Export the seating arrangement as CSV for the on-site usher team.
     */
    public function exportCsv(Couple $couple): StreamedResponse
    {
        abort_if(! $couple->canUseSeatingChart(), 403);

        $filename = 'Denah-Meja-'.$couple->slug.'-'.date('Ymd-His').'.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $tables = $couple->seatingTables()->with('guests')->get();

        return response()->stream(function () use ($tables) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM

            fputcsv($handle, [
                'Nama Meja',
                'Bentuk',
                'Kapasitas Kursi',
                'Terisi (Pax)',
                'Zona Lokasi',
                'Nama Tamu',
                'Kategori Tamu',
                'Jumlah Pax',
                'Status Kehadiran',
            ]);

            foreach ($tables as $table) {
                if ($table->guests->isEmpty()) {
                    fputcsv($handle, [
                        $table->name,
                        $table->shape,
                        $table->capacity,
                        0,
                        $table->location_zone ?? '-',
                        '(Meja Masih Kosong)',
                        '-',
                        '-',
                        '-',
                    ]);
                } else {
                    foreach ($table->guests as $guest) {
                        fputcsv($handle, [
                            $table->name,
                            $table->shape,
                            $table->capacity,
                            $table->occupied_seats_count,
                            $table->location_zone ?? '-',
                            $guest->name,
                            $guest->category_label ?? $guest->category,
                            $guest->party_size ?? 1,
                            $guest->checkin_status === 'checked_in' ? 'Hadir' : 'Belum Check-in',
                        ]);
                    }
                }
            }

            fclose($handle);
        }, 200, $headers);
    }
}
