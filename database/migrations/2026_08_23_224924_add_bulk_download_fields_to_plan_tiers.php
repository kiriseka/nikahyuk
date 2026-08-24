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
            $table->boolean('can_bulk_download_album')->default(false)->after('max_budget_expenses');
            $table->unsignedInteger('max_bulk_download_photos')->nullable()->after('can_bulk_download_album');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('plan_tiers', function (Blueprint $table) {
            $table->dropColumn([
                'can_bulk_download_album',
                'max_bulk_download_photos',
            ]);
        });
    }
};
