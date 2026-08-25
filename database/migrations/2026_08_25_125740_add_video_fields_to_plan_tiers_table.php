<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('plan_tiers', function (Blueprint $table) {
            $table->boolean('can_video')->default(false)->after('can_bulk_download_album');
            $table->unsignedSmallInteger('max_videos')->nullable()->after('can_video'); // null = unlimited
        });

        // Seed correct defaults for existing rows based on tier code
        $videoDefaults = [
            'free' => ['can_video' => false, 'max_videos' => 0],
            'bronze' => ['can_video' => false, 'max_videos' => 0],
            'silver' => ['can_video' => true,  'max_videos' => 1],
            'gold' => ['can_video' => true,  'max_videos' => 3],
        ];

        foreach ($videoDefaults as $code => $values) {
            DB::table('plan_tiers')->where('code', $code)->update($values);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('plan_tiers', function (Blueprint $table) {
            $table->dropColumn(['can_video', 'max_videos']);
        });
    }
};
