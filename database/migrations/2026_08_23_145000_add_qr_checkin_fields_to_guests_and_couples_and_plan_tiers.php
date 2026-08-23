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
        Schema::table('plan_tiers', function (Blueprint $table) {
            $table->boolean('can_qr_checkin')->default(false)->after('can_guest_segmentation');
        });

        Schema::table('couples', function (Blueprint $table) {
            $table->string('reception_pin', 10)->nullable()->after('whatsapp_template');
            $table->integer('total_souvenirs_stocked')->default(0)->after('reception_pin');
            $table->boolean('enable_souvenir_tracking')->default(true)->after('total_souvenirs_stocked');
            $table->boolean('enable_physical_gift_tracking')->default(true)->after('enable_souvenir_tracking');
        });

        Schema::table('guests', function (Blueprint $table) {
            $table->string('checkin_status', 30)->default('pending')->after('rsvp_status');
            $table->timestamp('checked_in_at')->nullable()->after('checkin_status');
            $table->string('checked_in_by', 100)->nullable()->after('checked_in_at');
            $table->integer('actual_pax')->nullable()->after('checked_in_by');
            $table->boolean('souvenir_claimed')->default(false)->after('actual_pax');
            $table->timestamp('souvenir_claimed_at')->nullable()->after('souvenir_claimed');
            $table->boolean('physical_gift_received')->default(false)->after('souvenir_claimed_at');
            $table->string('physical_gift_note', 255)->nullable()->after('physical_gift_received');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('guests', function (Blueprint $table) {
            $table->dropColumn([
                'checkin_status',
                'checked_in_at',
                'checked_in_by',
                'actual_pax',
                'souvenir_claimed',
                'souvenir_claimed_at',
                'physical_gift_received',
                'physical_gift_note',
            ]);
        });

        Schema::table('couples', function (Blueprint $table) {
            $table->dropColumn([
                'reception_pin',
                'total_souvenirs_stocked',
                'enable_souvenir_tracking',
                'enable_physical_gift_tracking',
            ]);
        });

        Schema::table('plan_tiers', function (Blueprint $table) {
            $table->dropColumn('can_qr_checkin');
        });
    }
};
