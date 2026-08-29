<?php

namespace Database\Seeders;

use App\Models\Coupon;
use Illuminate\Database\Seeder;

class CouponSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $coupons = [
            [
                'code' => 'TEMANHIDUP50',
                'name' => 'Diskon Peluncuran 50%',
                'description' => 'Potongan 50% hingga Rp 100.000 untuk semua upgrade paket pernikahan.',
                'discount_type' => Coupon::TYPE_PERCENTAGE,
                'discount_value' => 50,
                'max_discount_amount' => 100000,
                'min_order_amount' => 0,
                'applicable_plans' => ['bronze', 'silver', 'gold'],
                'usage_limit' => 500,
                'used_count' => 0,
                'usage_limit_per_user' => 1,
                'expires_at' => now()->addMonths(6),
                'is_active' => true,
            ],
            [
                'code' => 'NIKAHHEMAT',
                'name' => 'Hemat Rp 25.000',
                'description' => 'Potongan langsung Rp 25.000 tanpa batas minimal transaksi.',
                'discount_type' => Coupon::TYPE_FIXED,
                'discount_value' => 25000,
                'max_discount_amount' => null,
                'min_order_amount' => 25000,
                'applicable_plans' => ['bronze', 'silver', 'gold'],
                'usage_limit' => 1000,
                'used_count' => 0,
                'usage_limit_per_user' => 1,
                'expires_at' => now()->addMonths(12),
                'is_active' => true,
            ],
            [
                'code' => 'VIPNIKAH',
                'name' => 'Spesial Gold VIP 30%',
                'description' => 'Diskon 30% khusus upgrade ke paket Gold / VIP tanpa watermark.',
                'discount_type' => Coupon::TYPE_PERCENTAGE,
                'discount_value' => 30,
                'max_discount_amount' => 75000,
                'min_order_amount' => 150000,
                'applicable_plans' => ['gold'],
                'usage_limit' => 200,
                'used_count' => 0,
                'usage_limit_per_user' => 1,
                'expires_at' => now()->addMonths(6),
                'is_active' => true,
            ],
        ];

        foreach ($coupons as $couponData) {
            Coupon::updateOrCreate(
                ['code' => $couponData['code']],
                $couponData
            );
        }
    }
}
