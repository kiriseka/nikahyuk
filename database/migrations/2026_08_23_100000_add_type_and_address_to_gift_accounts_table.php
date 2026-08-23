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
        Schema::table('gift_accounts', function (Blueprint $table) {
            $table->string('type')->default('bank_transfer')->after('couple_id');
            $table->string('account_number')->nullable()->change();
            $table->string('account_name')->nullable()->change();
            $table->string('phone_number')->nullable()->after('account_name');
            $table->text('address')->nullable()->after('phone_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gift_accounts', function (Blueprint $table) {
            $table->dropColumn(['type', 'phone_number', 'address']);
        });
    }
};
