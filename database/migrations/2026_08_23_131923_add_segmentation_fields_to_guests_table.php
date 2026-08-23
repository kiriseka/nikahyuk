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
        Schema::table('guests', function (Blueprint $table) {
            $table->string('category', 50)->default('regular')->after('rsvp_status')->index();
            $table->string('table_number', 50)->nullable()->after('party_size');
            $table->text('custom_greeting')->nullable()->after('dietary_notes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('guests', function (Blueprint $table) {
            $table->dropColumn(['category', 'table_number', 'custom_greeting']);
        });
    }
};
