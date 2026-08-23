<?php

namespace Tests\Feature\Couple;

use App\Models\Couple;
use App\Models\GiftAccount;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GiftAccountManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_couple_can_view_gift_accounts_page(): void
    {
        $template = Template::factory()->create(['slug' => 'sunda-blue', 'name' => 'Sunda Blue']);
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'template_id' => $template->id,
        ]);

        GiftAccount::factory()->create([
            'couple_id' => $couple->id,
            'type' => 'bank_transfer',
            'bank_name' => 'BCA',
            'account_number' => '1234567890',
            'account_name' => 'Budi Santoso',
        ]);

        $response = $this->actingAs($user)->get(route('couple.gift-accounts.index', $couple));

        $response->assertOk();
        $response->assertSee('Rekening &amp; Hadiah Digital', false);
        $response->assertSee('BCA');
        $response->assertSee('1234567890');
    }

    public function test_couple_can_create_bank_transfer_gift(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->post(route('couple.gift-accounts.store', $couple), [
            'type' => 'bank_transfer',
            'bank_name' => 'Bank Mandiri',
            'account_number' => '1400012345678',
            'account_name' => 'Ani Rahayu',
        ]);

        $response->assertRedirect(route('couple.gift-accounts.index', $couple));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('gift_accounts', [
            'couple_id' => $couple->id,
            'type' => 'bank_transfer',
            'bank_name' => 'Bank Mandiri',
            'account_number' => '1400012345678',
            'account_name' => 'Ani Rahayu',
        ]);
    }

    public function test_couple_can_create_qris_gift_with_image(): void
    {
        Storage::fake('public');
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create(['user_id' => $user->id]);

        $file = UploadedFile::fake()->image('qris_bca.png', 300, 300);

        $response = $this->actingAs($user)->post(route('couple.gift-accounts.store', $couple), [
            'type' => 'qris',
            'bank_name' => 'QRIS All Payment',
            'account_name' => 'Budi & Ani',
            'qr_code' => $file,
        ]);

        $response->assertRedirect(route('couple.gift-accounts.index', $couple));
        $response->assertSessionHas('success');

        $account = GiftAccount::where('couple_id', $couple->id)->where('type', 'qris')->first();
        $this->assertNotNull($account);
        $this->assertSame('QRIS All Payment', $account->bank_name);
        $this->assertNotNull($account->qr_code_path);
        Storage::disk('public')->assertExists($account->qr_code_path);
    }

    public function test_couple_can_create_physical_gift_address(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->post(route('couple.gift-accounts.store', $couple), [
            'type' => 'address',
            'bank_name' => 'Alamat Rumah Bersama',
            'account_name' => 'Budi & Ani',
            'phone_number' => '081234567890',
            'address' => 'Jl. Kenanga No. 45, RT 01/RW 03, Jakarta Selatan',
        ]);

        $response->assertRedirect(route('couple.gift-accounts.index', $couple));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('gift_accounts', [
            'couple_id' => $couple->id,
            'type' => 'address',
            'bank_name' => 'Alamat Rumah Bersama',
            'account_name' => 'Budi & Ani',
            'phone_number' => '081234567890',
            'address' => 'Jl. Kenanga No. 45, RT 01/RW 03, Jakarta Selatan',
        ]);
    }

    public function test_couple_can_update_gift_account(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create(['user_id' => $user->id]);

        $gift = GiftAccount::factory()->create([
            'couple_id' => $couple->id,
            'type' => 'bank_transfer',
            'bank_name' => 'BCA Lama',
            'account_number' => '11111111',
            'account_name' => 'Nama Lama',
        ]);

        $response = $this->actingAs($user)->put(route('couple.gift-accounts.update', [$couple, $gift]), [
            'type' => 'bank_transfer',
            'bank_name' => 'BCA Baru',
            'account_number' => '99999999',
            'account_name' => 'Nama Baru',
        ]);

        $response->assertRedirect(route('couple.gift-accounts.index', $couple));
        $response->assertSessionHas('success');

        $gift->refresh();
        $this->assertSame('BCA Baru', $gift->bank_name);
        $this->assertSame('99999999', $gift->account_number);
    }

    public function test_couple_can_delete_gift_account_and_file(): void
    {
        Storage::fake('public');
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create(['user_id' => $user->id]);

        $qrFile = UploadedFile::fake()->image('test_qr.png');
        $qrPath = $qrFile->store("qr/{$couple->id}", 'public');

        $gift = GiftAccount::factory()->create([
            'couple_id' => $couple->id,
            'type' => 'qris',
            'qr_code_path' => $qrPath,
        ]);

        Storage::disk('public')->assertExists($qrPath);

        $response = $this->actingAs($user)->delete(route('couple.gift-accounts.destroy', [$couple, $gift]));

        $response->assertRedirect(route('couple.gift-accounts.index', $couple));
        $this->assertDatabaseMissing('gift_accounts', ['id' => $gift->id]);
        Storage::disk('public')->assertMissing($qrPath);
    }

    public function test_public_invitation_displays_all_gift_types(): void
    {
        $template = Template::factory()->create(['slug' => 'sunda-blue', 'name' => 'Sunda Blue']);
        $couple = Couple::factory()->create([
            'template_id' => $template->id,
            'slug' => 'budi-dan-ani',
        ]);

        GiftAccount::factory()->create([
            'couple_id' => $couple->id,
            'type' => 'bank_transfer',
            'bank_name' => 'Bank Mandiri',
            'account_number' => '14000888999',
            'account_name' => 'Budi Santoso',
        ]);

        GiftAccount::factory()->create([
            'couple_id' => $couple->id,
            'type' => 'address',
            'bank_name' => 'Kado Fisik Rumah',
            'account_name' => 'Ani Rahayu',
            'phone_number' => '081299887766',
            'address' => 'Jl. Cempaka Putih Tengah No. 10',
        ]);

        $response = $this->get(route('invite.show', $couple));

        $response->assertOk();
        $response->assertSee('Bank Mandiri');
        $response->assertSee('14000888999');
        $response->assertSee('Kado Fisik Rumah');
        $response->assertSee('Jl. Cempaka Putih Tengah No. 10');
        $response->assertSee('Salin Alamat');
    }
}
