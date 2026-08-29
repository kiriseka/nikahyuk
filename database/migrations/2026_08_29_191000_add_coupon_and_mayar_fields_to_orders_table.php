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
            $table->unsignedInteger('original_amount')->nullable()->after('amount');
            $table->unsignedInteger('discount_amount')->default(0)->after('original_amount');
            $table->foreignId('coupon_id')->nullable()->after('discount_amount')->constrained('coupons')->nullOnDelete();
            $table->string('coupon_code')->nullable()->after('coupon_id');
            $table->string('mayar_invoice_id')->nullable()->index()->after('payment_type');
            $table->string('mayar_transaction_id')->nullable()->index()->after('mayar_invoice_id');
            $table->text('mayar_payment_link')->nullable()->after('mayar_transaction_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->dropForeign(['coupon_id']);
            $table->dropColumn([
                'original_amount',
                'discount_amount',
                'coupon_id',
                'coupon_code',
                'mayar_invoice_id',
                'mayar_transaction_id',
                'mayar_payment_link',
            ]);
        });
    }
};
