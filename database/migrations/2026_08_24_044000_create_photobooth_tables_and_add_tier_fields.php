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
        // 1. Add photobooth permissions to plan_tiers
        Schema::table('plan_tiers', function (Blueprint $table) {
            $table->boolean('can_photobooth')->default(false)->after('can_qr_checkin');
            $table->unsignedSmallInteger('max_photobooth_frames')->nullable()->after('can_photobooth');
            $table->unsignedSmallInteger('max_photobooth_photos')->nullable()->after('max_photobooth_frames');
        });

        // 2. Create photobooth_frames table
        Schema::create('photobooth_frames', function (Blueprint $table) {
            $table->id();
            $table->foreignId('couple_id')->constrained()->cascadeOnDelete();
            $table->string('name', 150);
            $table->string('frame_path');
            $table->string('aspect_ratio', 20)->default('1:1'); // 1:1, 4:5, 9:16
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('order')->default(0);
            $table->timestamps();
        });

        // 3. Create photobooth_photos table
        Schema::create('photobooth_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('couple_id')->constrained()->cascadeOnDelete();
            $table->foreignId('guest_id')->nullable()->constrained()->nullOnDelete();
            $table->string('guest_name', 150);
            $table->string('photo_path');
            $table->text('caption')->nullable();
            $table->boolean('is_approved')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('photobooth_photos');
        Schema::dropIfExists('photobooth_frames');

        Schema::table('plan_tiers', function (Blueprint $table) {
            $table->dropColumn(['can_photobooth', 'max_photobooth_frames', 'max_photobooth_photos']);
        });
    }
};
