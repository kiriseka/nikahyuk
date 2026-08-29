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
        Schema::create('coupons', function (Blueprint $table): void {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('discount_type')->default('percentage'); // percentage | fixed
            $table->unsignedInteger('discount_value'); // e.g. 50 (50%) or 25000 (Rp 25.000)
            $table->unsignedInteger('max_discount_amount')->nullable(); // max discount in IDR for percentage
            $table->unsignedInteger('min_order_amount')->default(0); // minimum purchase amount in IDR
            $table->json('applicable_plans')->nullable(); // ['bronze', 'silver', 'gold'] or null for all
            $table->unsignedInteger('usage_limit')->nullable(); // total allowed global redemptions
            $table->unsignedInteger('used_count')->default(0);
            $table->unsignedInteger('usage_limit_per_user')->nullable()->default(1);
            $table->dateTime('expires_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
