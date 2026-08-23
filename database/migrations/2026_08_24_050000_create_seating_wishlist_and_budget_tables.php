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
        // 1. Add tier limits to plan_tiers
        Schema::table('plan_tiers', function (Blueprint $table) {
            $table->boolean('can_seating_chart')->default(false)->after('max_photobooth_photos');
            $table->unsignedSmallInteger('max_seating_tables')->nullable()->after('can_seating_chart');
            $table->boolean('can_gift_registry')->default(false)->after('max_seating_tables');
            $table->unsignedSmallInteger('max_gift_registries')->nullable()->after('can_gift_registry');
            $table->boolean('can_budget_planner')->default(false)->after('max_gift_registries');
            $table->unsignedSmallInteger('max_budget_expenses')->nullable()->after('can_budget_planner');
        });

        // 2. Create seating_tables table
        Schema::create('seating_tables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('couple_id')->constrained()->cascadeOnDelete();
            $table->string('name', 150);
            $table->unsignedSmallInteger('capacity')->default(8);
            $table->string('shape', 50)->default('round'); // round, rectangular, vip
            $table->string('location_zone', 150)->nullable();
            $table->text('notes')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // 3. Add seating_table_id to guests table
        Schema::table('guests', function (Blueprint $table) {
            $table->foreignId('seating_table_id')->nullable()->after('table_number')->constrained('seating_tables')->nullOnDelete();
        });

        // 4. Create gift_registries table
        Schema::create('gift_registries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('couple_id')->constrained()->cascadeOnDelete();
            $table->string('title', 255);
            $table->text('description')->nullable();
            $table->unsignedBigInteger('price_estimate')->nullable();
            $table->string('product_url', 500)->nullable();
            $table->string('image_path')->nullable();
            $table->boolean('is_cashless_crowdfunding')->default(false);
            $table->unsignedBigInteger('target_amount')->nullable();
            $table->unsignedBigInteger('current_amount')->default(0);
            $table->string('claimed_by_guest_name', 150)->nullable();
            $table->string('claimed_by_guest_phone', 50)->nullable();
            $table->boolean('is_claimed')->default(false);
            $table->unsignedSmallInteger('order')->default(0);
            $table->timestamps();
        });

        // 5. Create budget_categories table
        Schema::create('budget_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('couple_id')->constrained()->cascadeOnDelete();
            $table->string('name', 150);
            $table->unsignedBigInteger('allocated_budget')->default(0);
            $table->string('icon', 50)->default('💰');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // 6. Create budget_expenses table
        Schema::create('budget_expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('couple_id')->constrained()->cascadeOnDelete();
            $table->foreignId('budget_category_id')->constrained()->cascadeOnDelete();
            $table->string('vendor_name', 150)->nullable();
            $table->string('item_name', 255);
            $table->unsignedBigInteger('estimated_cost')->default(0);
            $table->unsignedBigInteger('actual_cost')->default(0);
            $table->unsignedBigInteger('amount_paid')->default(0);
            $table->date('due_date')->nullable();
            $table->string('payment_status', 50)->default('unpaid'); // unpaid, partial, paid
            $table->string('receipt_path')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('budget_expenses');
        Schema::dropIfExists('budget_categories');
        Schema::dropIfExists('gift_registries');

        Schema::table('guests', function (Blueprint $table) {
            $table->dropConstrainedForeignId('seating_table_id');
        });

        Schema::dropIfExists('seating_tables');

        Schema::table('plan_tiers', function (Blueprint $table) {
            $table->dropColumn([
                'can_seating_chart',
                'max_seating_tables',
                'can_gift_registry',
                'max_gift_registries',
                'can_budget_planner',
                'max_budget_expenses',
            ]);
        });
    }
};
