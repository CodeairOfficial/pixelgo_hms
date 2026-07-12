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
        // 1. Add GST fields to resellers
        if (Schema::hasTable('resellers')) {
            Schema::table('resellers', function (Blueprint $table) {
                if (!Schema::hasColumn('resellers', 'gstin')) {
                    $table->string('gstin', 15)->nullable()->after('mobile');
                }
                if (!Schema::hasColumn('resellers', 'state_code')) {
                    $table->string('state_code', 2)->nullable()->after('gstin');
                }
            });
        }

        // 2. Add GST fields to reseller_transactions
        if (Schema::hasTable('reseller_transactions')) {
            Schema::table('reseller_transactions', function (Blueprint $table) {
                if (!Schema::hasColumn('reseller_transactions', 'cgst_amount')) {
                    $table->decimal('cgst_amount', 28, 8)->default(0)->after('amount');
                }
                if (!Schema::hasColumn('reseller_transactions', 'sgst_amount')) {
                    $table->decimal('sgst_amount', 28, 8)->default(0)->after('cgst_amount');
                }
                if (!Schema::hasColumn('reseller_transactions', 'igst_amount')) {
                    $table->decimal('igst_amount', 28, 8)->default(0)->after('sgst_amount');
                }
                if (!Schema::hasColumn('reseller_transactions', 'gst_amount')) {
                    $table->decimal('gst_amount', 28, 8)->default(0)->after('igst_amount');
                }
                if (!Schema::hasColumn('reseller_transactions', 'tax_percent')) {
                    $table->decimal('tax_percent', 5, 2)->default(18.0)->after('gst_amount');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('reseller_transactions')) {
            Schema::table('reseller_transactions', function (Blueprint $table) {
                $table->dropColumn(['cgst_amount', 'sgst_amount', 'igst_amount', 'gst_amount', 'tax_percent']);
            });
        }

        if (Schema::hasTable('resellers')) {
            Schema::table('resellers', function (Blueprint $table) {
                $table->dropColumn(['gstin', 'state_code']);
            });
        }
    }
};
