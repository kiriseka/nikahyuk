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
        Schema::table('events', function (Blueprint $table) {
            $table->text('address')->nullable()->after('location');
            $table->string('maps_url', 2000)->nullable()->after('address');
            $table->json('allowed_categories')->nullable()->after('maps_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['address', 'maps_url', 'allowed_categories']);
        });
    }
};
