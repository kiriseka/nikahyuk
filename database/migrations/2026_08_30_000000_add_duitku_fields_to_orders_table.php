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
        Schema::table('orders', function (Blueprint $table): void {
            $table->string('reference')->nullable()->after('status')->index();
            $table->text('payment_url')->nullable()->after('reference');
            $table->string('va_number')->nullable()->after('payment_url');
            $table->text('qr_string')->nullable()->after('va_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->dropColumn(['reference', 'payment_url', 'va_number', 'qr_string']);
        });
    }
};
