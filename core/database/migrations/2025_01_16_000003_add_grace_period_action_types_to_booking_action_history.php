<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add index on remark field for better performance
        Schema::table('booking_action_histories', function (Blueprint $table) {
            $table->index('remark');
        });

        // Insert seed data for new action types (optional - for reference)
        // The system uses dynamic remark values, so no schema changes needed
        // New action types will be: 'late_checkout' and 'waiver_applied'
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('booking_action_histories', function (Blueprint $table) {
            $table->dropIndex(['remark']);
        });
    }
};