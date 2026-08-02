<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\Services\CouponService;
use App\Models\Coupon;

class CouponServiceTest extends TestCase
{
    private CouponService $couponService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->couponService = new CouponService();
    }

    public function test_coupon_percentage_discount_calculation(): void
    {
        $coupon = new Coupon([
            'discount_type' => 'percentage',
            'discount_amount' => 20,
            'max_discount_amount' => 500,
            'min_order_amount' => 500,
            'is_active' => true,
        ]);

        $this->assertEquals(200.00, $coupon->calculateDiscount(1000.00));
        $this->assertEquals(500.00, $coupon->calculateDiscount(3000.00));
    }

    public function test_coupon_flat_discount_calculation(): void
    {
        $coupon = new Coupon([
            'discount_type' => 'flat',
            'discount_amount' => 150,
            'min_order_amount' => 300,
            'is_active' => true,
        ]);

        $this->assertEquals(150.00, $coupon->calculateDiscount(1000.00));
    }
}
