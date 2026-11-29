<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Additive only: adds outlet_id to reviews and user_id to guest_wishlist.
     */
    public function up(): void
    {
        if (Schema::hasTable('reviews') && !Schema::hasColumn('reviews', 'outlet_id')) {
            Schema::table('reviews', function (Blueprint $table) {
                $table->unsignedBigInteger('outlet_id')->nullable()->after('hotel_id')->index();
            });
        }

        if (Schema::hasTable('guest_wishlist') && !Schema::hasColumn('guest_wishlist', 'user_id')) {
            Schema::table('guest_wishlist', function (Blueprint $table) {
                $table->unsignedBigInteger('user_id')->nullable()->after('guest_id')->index();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('reviews') && Schema::hasColumn('reviews', 'outlet_id')) {
            Schema::table('reviews', function (Blueprint $table) {
                $table->dropColumn('outlet_id');
            });
        }

        if (Schema::hasTable('guest_wishlist') && Schema::hasColumn('guest_wishlist', 'user_id')) {
            Schema::table('guest_wishlist', function (Blueprint $table) {
                $table->dropColumn('user_id');
            });
        }
    }
};
