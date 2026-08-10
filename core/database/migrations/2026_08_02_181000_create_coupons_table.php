<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('coupons')) {
            Schema::create('coupons', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('owner_id')->index();
                $table->unsignedBigInteger('outlet_id')->nullable()->index();
                $table->string('code', 50)->index();
                $table->string('discount_type', 20)->default('percentage')->comment('percentage|flat');
                $table->decimal('discount_amount', 10, 2)->default(0);
                $table->decimal('min_order_amount', 10, 2)->default(0);
                $table->decimal('max_discount_amount', 10, 2)->nullable();
                $table->timestamp('valid_from')->nullable();
                $table->timestamp('valid_until')->nullable();
                $table->integer('usage_limit')->default(0)->comment('0 = unlimited');
                $table->integer('used_count')->default(0);
                $table->boolean('is_active')->default(true)->index();
                $table->timestamps();

                $table->foreign('owner_id')->references('id')->on('owners')->onDelete('cascade');
                $table->foreign('outlet_id')->references('id')->on('business_outlets')->onDelete('set null');
                $table->unique(['owner_id', 'code']);
            });
        }

        if (!Schema::hasTable('coupon_redemptions')) {
            Schema::create('coupon_redemptions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('coupon_id')->index();
                $table->unsignedBigInteger('owner_id')->index();
                $table->unsignedBigInteger('outlet_id')->nullable()->index();
                $table->string('order_type', 50)->comment('pos|bar|booking|banquet');
                $table->unsignedBigInteger('order_id')->nullable();
                $table->decimal('order_amount', 10, 2);
                $table->decimal('discount_applied', 10, 2);
                $table->string('guest_phone')->nullable();
                $table->timestamps();

                $table->foreign('coupon_id')->references('id')->on('coupons')->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('coupon_redemptions');
        Schema::dropIfExists('coupons');
    }
};
