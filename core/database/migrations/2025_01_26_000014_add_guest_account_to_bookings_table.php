<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema:: table('bookings', function (Blueprint $table) {
            if (! Schema::hasColumn('bookings', 'guest_account_id')) {
                $table->unsignedBigInteger('guest_account_id')->nullable()->after('guest_id');
                $table->foreign('guest_account_id')->references('id')->on('guest_accounts')->onDelete('set null');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'guest_account_id')) {
                $table->dropForeign(['guest_account_id']);
                $table->dropColumn('guest_account_id');
            }
        });
    }
};