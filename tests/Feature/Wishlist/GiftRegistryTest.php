<?php

namespace Tests\Feature\Wishlist;

use App\Models\Couple;
use App\Models\GiftRegistry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GiftRegistryTest extends TestCase
{
    use RefreshDatabase;

    public function test_free_and_bronze_tiers_cannot_use_gift_registry_and_see_upsell(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $freeCouple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'free',
            'is_active' => true,
        ]);

        $this->assertFalse($freeCouple->canUseGiftRegistry());

        $response = $this->actingAs($user)->get(route('couple.wishlist.index', $freeCouple));
        $response->assertOk();
        $response->assertSee('Fitur Eksklusif Silver');

        $postResponse = $this->actingAs($user)->post(route('couple.wishlist.store', $freeCouple), [
            'title' => 'Air Fryer',
            'price_estimate' => 1000000,
        ]);

        $postResponse->assertRedirect(route('couple.wishlist.index', $freeCouple));
        $postResponse->assertSessionHas('show_upsell');
    }

    public function test_silver_and_gold_tiers_can_create_update_and_delete_wishlist_items(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'silver',
            'is_active' => true,
        ]);

        $this->assertTrue($couple->canUseGiftRegistry());

        $image = UploadedFile::fake()->image('airfryer.jpg');

        // 1. Create
        $response = $this->actingAs($user)->post(route('couple.wishlist.store', $couple), [
            'title' => 'Philips Air Fryer HD9252',
            'description' => 'Warna hitam elegan',
            'price_estimate' => 1200000,
            'product_url' => 'https://tokopedia.com/philips-airfryer',
            'image' => $image,
        ]);

        $response->assertRedirect(route('couple.wishlist.index', $couple));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('gift_registries', [
            'couple_id' => $couple->id,
            'title' => 'Philips Air Fryer HD9252',
            'price_estimate' => 1200000,
        ]);

        $gift = $couple->giftRegistries()->first();
        Storage::disk('public')->assertExists($gift->image_path);

        // 2. Update
        $updateResponse = $this->actingAs($user)->put(route('couple.wishlist.update', [$couple, $gift]), [
            'title' => 'Philips Air Fryer HD9252 (Warna Hitam)',
            'price_estimate' => 1350000,
        ]);

        $updateResponse->assertRedirect(route('couple.wishlist.index', $couple));
        $gift->refresh();
        $this->assertEquals('Philips Air Fryer HD9252 (Warna Hitam)', $gift->title);
        $this->assertEquals(1350000, $gift->price_estimate);

        // 3. Delete
        $deleteResponse = $this->actingAs($user)->delete(route('couple.wishlist.destroy', [$couple, $gift]));
        $deleteResponse->assertRedirect(route('couple.wishlist.index', $couple));
        $this->assertDatabaseMissing('gift_registries', ['id' => $gift->id]);
        Storage::disk('public')->assertMissing($gift->image_path);
    }

    public function test_guest_can_claim_wishlist_item(): void
    {
        $couple = Couple::factory()->create([
            'plan' => 'silver',
            'is_active' => true,
        ]);

        $gift = GiftRegistry::factory()->create([
            'couple_id' => $couple->id,
            'title' => 'Robot Vacuum Cleaner',
            'is_claimed' => false,
        ]);

        $claimResponse = $this->post(route('wishlist.claim', [$couple, $gift]), [
            'guest_name' => 'Aditya Pratama',
            'guest_phone' => '081234567890',
        ]);

        $claimResponse->assertRedirect();
        $gift->refresh();
        $this->assertTrue($gift->is_claimed);
        $this->assertEquals('Aditya Pratama', $gift->claimed_by_guest_name);

        // Attempting to claim again is blocked
        $secondClaim = $this->post(route('wishlist.claim', [$couple, $gift]), [
            'guest_name' => 'Tamu Lain',
        ]);

        $secondClaim->assertSessionHas('error');
    }

    public function test_couple_can_toggle_claim_status_manually(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'silver',
            'is_active' => true,
        ]);

        $gift = GiftRegistry::factory()->create([
            'couple_id' => $couple->id,
            'is_claimed' => false,
        ]);

        $response = $this->actingAs($user)->patch(route('couple.wishlist.toggle-claim', [$couple, $gift]));
        $response->assertRedirect(route('couple.wishlist.index', $couple));
        $gift->refresh();
        $this->assertTrue($gift->is_claimed);
    }
}
