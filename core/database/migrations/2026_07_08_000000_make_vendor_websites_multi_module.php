<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vendor_websites', function (Blueprint $table) {
            $table->string('website_type')->default('unified')->after('hotel_id')->comment('unified|single-module');
            $table->dropForeign(['hotel_id']);
        });

        Schema::table('vendor_websites', function (Blueprint $table) {
            $table->unsignedBigInteger('hotel_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('vendor_websites', function (Blueprint $table) {
            $table->dropColumn('website_type');
            $table->unsignedBigInteger('hotel_id')->nullable(false)->change();
            $table->foreign('hotel_id')->references('id')->on('hotels')->onDelete('cascade');
        });
    }
};
