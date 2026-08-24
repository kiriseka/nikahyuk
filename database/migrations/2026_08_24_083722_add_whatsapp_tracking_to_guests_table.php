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
            $table->timestamp('whatsapp_sent_at')->nullable()->after('custom_greeting');
            $table->string('whatsapp_send_status', 20)->default('unsent')->after('whatsapp_sent_at');
            $table->unsignedInteger('whatsapp_sent_count')->default(0)->after('whatsapp_send_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('guests', function (Blueprint $table) {
            $table->dropColumn(['whatsapp_sent_at', 'whatsapp_send_status', 'whatsapp_sent_count']);
        });
    }
};
