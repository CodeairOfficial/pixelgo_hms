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
        // 1. Add template_id to vendor_websites
        if (Schema::hasTable('vendor_websites')) {
            Schema::table('vendor_websites', function (Blueprint $table) {
                if (!Schema::hasColumn('vendor_websites', 'template_id')) {
                    $table->unsignedBigInteger('template_id')->nullable()->after('hotel_id');
                    // We can add foreign key constraint if templates table is guaranteed to exist
                    // $table->foreign('template_id')->references('id')->on('templates')->onDelete('set null');
                }
            });
        }

        // 2. Add onboarding fields to owners
        if (Schema::hasTable('owners')) {
            Schema::table('owners', function (Blueprint $table) {
                if (!Schema::hasColumn('owners', 'setup_step')) {
                    $table->integer('setup_step')->default(0)->comment('0:Init, 1:Plan, 2:Payment, 3:Subdomain, 4:Template, 5:Complete');
                }
                if (!Schema::hasColumn('owners', 'is_free_trial')) {
                    $table->boolean('is_free_trial')->default(false);
                }
                if (!Schema::hasColumn('owners', 'trial_ends_at')) {
                    $table->timestamp('trial_ends_at')->nullable();
                }
                if (!Schema::hasColumn('owners', 'plan_id')) {
                    $table->unsignedBigInteger('plan_id')->nullable(); // Assuming there's a plans table or logic
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('vendor_websites')) {
            Schema::table('vendor_websites', function (Blueprint $table) {
                if (Schema::hasColumn('vendor_websites', 'template_id')) {
                    $table->dropColumn('template_id');
                }
            });
        }

        if (Schema::hasTable('owners')) {
            Schema::table('owners', function (Blueprint $table) {
                $columns = ['setup_step', 'is_free_trial', 'trial_ends_at', 'plan_id'];
                foreach ($columns as $col) {
                    if (Schema::hasColumn('owners', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
