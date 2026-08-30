<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('coupons')) {
            Schema::create('coupons', function (Blueprint $table) {
                $table->id();
                $table->string('code')->unique();
                $table->string('name');
                $table->text('description')->nullable();
                $table->string('discount_type')->default('fixed'); // 'percentage' or 'fixed'
                $table->unsignedBigInteger('discount_value'); // percentage number (e.g. 20 for 20%) or nominal (e.g. 50000)
                $table->unsignedBigInteger('max_discount_amount')->nullable();
                $table->unsignedBigInteger('min_order_amount')->default(0);
                $table->string('target_user_type')->default('all'); // 'all', 'new_users_only', 'old_users_only'
                $table->json('target_roles')->nullable(); // ['couple', 'wo', 'vendor']
                $table->json('target_plan_tiers')->nullable(); // ['bronze', 'silver', 'gold'] or null for all
                $table->unsignedInteger('max_uses_total')->nullable(); // null for unlimited
                $table->unsignedInteger('max_uses_per_user')->default(1);
                $table->unsignedInteger('used_count')->default(0);
                $table->timestamp('starts_at')->nullable();
                $table->timestamp('expires_at')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        } else {
            Schema::table('coupons', function (Blueprint $table) {
                if (! Schema::hasColumn('coupons', 'target_user_type')) {
                    $table->string('target_user_type')->default('all')->after('min_order_amount');
                }
                if (! Schema::hasColumn('coupons', 'target_roles')) {
                    $table->json('target_roles')->nullable()->after('target_user_type');
                }
                if (! Schema::hasColumn('coupons', 'target_plan_tiers')) {
                    $table->json('target_plan_tiers')->nullable()->after('target_roles');
                }
                if (! Schema::hasColumn('coupons', 'max_uses_total')) {
                    $table->unsignedInteger('max_uses_total')->nullable()->after('target_plan_tiers');
                }
                if (! Schema::hasColumn('coupons', 'max_uses_per_user')) {
                    $table->unsignedInteger('max_uses_per_user')->default(1)->after('max_uses_total');
                }
                if (! Schema::hasColumn('coupons', 'starts_at')) {
                    $table->timestamp('starts_at')->nullable()->after('used_count');
                }
            });

            // Backfill target_plan_tiers from applicable_plans if exists
            if (Schema::hasColumn('coupons', 'applicable_plans') && Schema::hasColumn('coupons', 'target_plan_tiers')) {
                DB::statement('UPDATE coupons SET target_plan_tiers = applicable_plans WHERE target_plan_tiers IS NULL AND applicable_plans IS NOT NULL');
            }
            if (Schema::hasColumn('coupons', 'usage_limit') && Schema::hasColumn('coupons', 'max_uses_total')) {
                DB::statement('UPDATE coupons SET max_uses_total = usage_limit WHERE max_uses_total IS NULL AND usage_limit IS NOT NULL');
            }
            if (Schema::hasColumn('coupons', 'usage_limit_per_user') && Schema::hasColumn('coupons', 'max_uses_per_user')) {
                DB::statement('UPDATE coupons SET max_uses_per_user = usage_limit_per_user WHERE max_uses_per_user IS NULL AND usage_limit_per_user IS NOT NULL');
            }
        }

        if (! Schema::hasTable('coupon_usages')) {
            Schema::create('coupon_usages', function (Blueprint $table) {
                $table->id();
                $table->foreignId('coupon_id')->constrained('coupons')->cascadeOnDelete();
                $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();
                $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
                $table->foreignId('couple_id')->nullable()->constrained('couples')->cascadeOnDelete();
                $table->unsignedBigInteger('discount_amount')->default(0);
                $table->unsignedBigInteger('final_amount')->default(0);
                $table->timestamp('used_at')->useCurrent();
                $table->timestamps();
            });
        }

        Schema::table('orders', function (Blueprint $table) {
            if (! Schema::hasColumn('orders', 'coupon_id')) {
                $table->foreignId('coupon_id')->nullable()->after('plan_tier_code')->constrained('coupons')->nullOnDelete();
            }
            if (! Schema::hasColumn('orders', 'coupon_code')) {
                $table->string('coupon_code')->nullable()->after('coupon_id');
            }
            if (! Schema::hasColumn('orders', 'original_amount')) {
                $table->unsignedBigInteger('original_amount')->nullable()->after('amount');
            }
            if (! Schema::hasColumn('orders', 'discount_amount')) {
                $table->unsignedBigInteger('discount_amount')->default(0)->after('original_amount');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'coupon_id')) {
                $table->dropForeign(['coupon_id']);
                $table->dropColumn(['coupon_id', 'coupon_code', 'original_amount', 'discount_amount']);
            }
        });

        Schema::dropIfExists('coupon_usages');
    }
};
