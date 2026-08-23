<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('plan_tiers', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // free, bronze, silver, gold
            $table->string('name'); // Free / Trial, Bronze / Hemat, Silver / Pro, Gold / VIP
            $table->unsignedInteger('price')->default(0); // in IDR
            $table->unsignedInteger('max_guests')->nullable(); // null = unlimited
            $table->unsignedInteger('max_gallery_photos')->nullable(); // null = unlimited
            $table->unsignedInteger('max_events')->nullable(); // null = unlimited
            $table->unsignedInteger('max_gift_accounts')->nullable(); // null = unlimited
            $table->boolean('can_remove_watermark')->default(false);
            $table->boolean('can_custom_music')->default(false);
            $table->boolean('can_calendar_sync')->default(false);
            $table->boolean('can_guest_segmentation')->default(false);
            $table->boolean('can_whatsapp_blaster')->default(false);
            $table->json('allowed_template_tiers')->nullable(); // ["free"], ["free","bronze"], etc.
            $table->string('badge_color')->default('stone');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plan_tiers');
    }
};
