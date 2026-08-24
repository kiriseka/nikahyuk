<?php

namespace Tests\Feature;

use App\Models\Couple;
use App\Models\Guest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Tests\TestCase;

class GuestManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_couple_can_view_their_guest_list(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create(['user_id' => $user->id]);
        $guest = Guest::factory()->create(['couple_id' => $couple->id, 'name' => 'Fulan bin Fulan']);

        $response = $this->actingAs($user)->get(route('couple.guests.index', $couple));

        $response->assertOk();
        $response->assertSee('Fulan bin Fulan');
    }

    public function test_couple_can_create_a_guest(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->post(route('couple.guests.store', $couple), [
            'name' => 'Ahmad Subari',
            'phone' => '628123456789',
            'party_size' => 2,
            'rsvp_status' => 'pending',
            'dietary_notes' => 'Tanpa kacang',
        ]);

        $response->assertRedirect(route('couple.guests.index', $couple));
        $this->assertDatabaseHas('guests', [
            'couple_id' => $couple->id,
            'name' => 'Ahmad Subari',
            'phone' => '628123456789',
            'party_size' => 2,
            'dietary_notes' => 'Tanpa kacang',
        ]);
    }

    public function test_couple_can_update_their_guest(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create(['user_id' => $user->id]);
        $guest = Guest::factory()->create(['couple_id' => $couple->id, 'name' => 'Nama Lama']);

        $response = $this->actingAs($user)->put(route('couple.guests.update', [$couple, $guest]), [
            'name' => 'Nama Baru',
            'phone' => '628999999999',
            'party_size' => 3,
            'rsvp_status' => 'attending',
            'dietary_notes' => 'Vegetarian',
        ]);

        $response->assertRedirect(route('couple.guests.index', $couple));
        $this->assertDatabaseHas('guests', [
            'id' => $guest->id,
            'name' => 'Nama Baru',
            'rsvp_status' => 'attending',
            'party_size' => 3,
        ]);
    }

    public function test_couple_can_delete_their_guest(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create(['user_id' => $user->id]);
        $guest = Guest::factory()->create(['couple_id' => $couple->id]);

        $response = $this->actingAs($user)->delete(route('couple.guests.destroy', [$couple, $guest]));

        $response->assertRedirect(route('couple.guests.index', $couple));
        $this->assertDatabaseMissing('guests', ['id' => $guest->id]);
    }

    public function test_couple_cannot_manage_another_couples_guest(): void
    {
        $user1 = User::factory()->couple()->create();
        $couple1 = Couple::factory()->create(['user_id' => $user1->id]);

        $user2 = User::factory()->couple()->create();
        $couple2 = Couple::factory()->create(['user_id' => $user2->id]);
        $guest2 = Guest::factory()->create(['couple_id' => $couple2->id]);

        // User1 tries to delete Guest2 via couple1 url
        $response = $this->actingAs($user1)->delete(route('couple.guests.destroy', [$couple1, $guest2]));
        $response->assertNotFound();

        // User1 tries to delete Guest2 via couple2 url
        $response = $this->actingAs($user1)->delete(route('couple.guests.destroy', [$couple2, $guest2]));
        $response->assertForbidden();

        $this->assertDatabaseHas('guests', ['id' => $guest2->id]);
    }

    public function test_couple_can_bulk_import_guests_from_text(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create(['user_id' => $user->id]);

        $rawText = "Tamu Pertama, 6281111111, 2\nTamu Kedua, 6282222222, 1\nTamu Ketiga Saja";

        $response = $this->actingAs($user)->post(route('couple.guests.import.process', $couple), [
            'raw_text' => $rawText,
        ]);

        $response->assertRedirect(route('couple.guests.index', $couple));
        $this->assertDatabaseHas('guests', ['couple_id' => $couple->id, 'name' => 'Tamu Pertama', 'phone' => '6281111111', 'party_size' => 2]);
        $this->assertDatabaseHas('guests', ['couple_id' => $couple->id, 'name' => 'Tamu Kedua', 'phone' => '6282222222', 'party_size' => 1]);
        $this->assertDatabaseHas('guests', ['couple_id' => $couple->id, 'name' => 'Tamu Ketiga Saja', 'party_size' => 1]);
    }

    public function test_couple_can_download_excel_template(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->get(route('couple.guests.template', $couple));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }

    public function test_couple_can_export_guests_to_excel(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create(['user_id' => $user->id]);
        Guest::factory()->create(['couple_id' => $couple->id, 'name' => 'Tamu Spesial']);

        $response = $this->actingAs($user)->get(route('couple.guests.export', $couple));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }

    public function test_couple_can_bulk_import_guests_from_excel_file(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create(['user_id' => $user->id]);

        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'Nama Tamu');
        $sheet->setCellValue('B1', 'Nomor WhatsApp');
        $sheet->setCellValue('C1', 'Jumlah Pax');
        $sheet->setCellValue('A2', 'Rian Hidayat');
        $sheet->setCellValue('B2', '628123456780');
        $sheet->setCellValue('C2', '2');

        $writer = new Xlsx($spreadsheet);
        $tempPath = tempnam(sys_get_temp_dir(), 'test_guest_').'.xlsx';
        $writer->save($tempPath);

        $uploadedFile = new UploadedFile(
            $tempPath,
            'daftar_tamu.xlsx',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            null,
            true
        );

        $response = $this->actingAs($user)->post(route('couple.guests.import.process', $couple), [
            'excel_file' => $uploadedFile,
        ]);

        $response->assertRedirect(route('couple.guests.index', $couple));
        $this->assertDatabaseHas('guests', [
            'couple_id' => $couple->id,
            'name' => 'Rian Hidayat',
            'phone' => '628123456780',
            'party_size' => 2,
        ]);

        @unlink($tempPath);
    }
}
