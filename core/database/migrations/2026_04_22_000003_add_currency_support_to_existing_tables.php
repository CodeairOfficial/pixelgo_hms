<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Helper function to check if column exists
        $columnExists = function($tableName, $columnName) {
            $result = DB::select("
                SELECT COLUMN_NAME 
                FROM INFORMATION_SCHEMA.COLUMNS 
                WHERE TABLE_SCHEMA = DATABASE() 
                AND TABLE_NAME = ? 
                AND COLUMN_NAME = ?
            ", [$tableName, $columnName]);
            
            return count($result) > 0;
        };

        // Helper function to check if table exists
        $tableExists = function($tableName) {
            $result = DB::select("
                SELECT TABLE_NAME 
                FROM INFORMATION_SCHEMA.TABLES 
                WHERE TABLE_SCHEMA = DATABASE() 
                AND TABLE_NAME = ?
            ", [$tableName]);
            
            return count($result) > 0;
        };

        // 1. Add currency columns to transactions table
        if ($tableExists('transactions') && !$columnExists('transactions', 'currency')) {
            Schema::table('transactions', function (Blueprint $table) {
                $table->string('currency', 10)->default('USD');
                $table->decimal('base_amount', 28, 8)->nullable();
                $table->decimal('exchange_rate', 20, 8)->nullable();
                $table->string('conversion_source', 50)->nullable();
                $table->unsignedBigInteger('conversion_log_id')->nullable();
                
                $table->index(['currency', 'created_at']);
                $table->index(['conversion_log_id']);
            });
        }

        // 2. Add currency columns to bookings table
        if ($tableExists('bookings') && !$columnExists('bookings', 'currency')) {
            Schema::table('bookings', function (Blueprint $table) {
                // Check if total_amount column exists, if not add currency at the end
                $table->string('currency', 10)->default('USD');
                $table->decimal('base_total_amount', 28, 8)->nullable()->after('currency'); // Total in base currency
                $table->decimal('exchange_rate_at_booking', 20, 8)->nullable()->after('base_total_amount');
                
                $table->index(['currency', 'created_at']);
            });
        }

        // 3. Add currency columns to booking_payments table (if exists)
        if ($tableExists('booking_payments') && !$columnExists('booking_payments', 'currency')) {
            Schema::table('booking_payments', function (Blueprint $table) {
                $table->string('currency', 10)->default('USD');
                $table->decimal('base_amount', 28, 8)->nullable();
                $table->decimal('exchange_rate', 20, 8)->nullable();
                
                $table->index(['currency', 'created_at']);
            });
        }

        // 4. Add currency columns to invoice table (if exists)
        if ($tableExists('invoices') && !$columnExists('invoices', 'currency')) {
            Schema::table('invoices', function (Blueprint $table) {
                $table->string('currency', 10)->default('USD');
                $table->decimal('base_total_amount', 28, 8)->nullable();
                $table->decimal('exchange_rate', 20, 8)->nullable();
                
                $table->index(['currency', 'created_at']);
            });
        }

        // 5. Add currency columns to refunds table (if exists)
        if ($tableExists('refunds') && !$columnExists('refunds', 'currency')) {
            Schema::table('refunds', function (Blueprint $table) {
                $table->string('currency', 10)->default('USD');
                $table->decimal('base_amount', 28, 8)->nullable();
                $table->decimal('exchange_rate', 20, 8)->nullable();
                
                $table->index(['currency', 'created_at']);
            });
        }

        // 6. Add currency columns to owners table for default currency preference
        if ($tableExists('owners') && !$columnExists('owners', 'preferred_currency')) {
            Schema::table('owners', function (Blueprint $table) {
                $table->string('preferred_currency', 10)->default('USD');
                $table->json('supported_currencies')->nullable();
                
                $table->index(['preferred_currency']);
            });
        }

        // 7. Add currency columns to hotels table for property-level currency
        if ($tableExists('hotels') && !$columnExists('hotels', 'currency')) {
            Schema::table('hotels', function (Blueprint $table) {
                $table->string('currency', 10)->default('USD');
                $table->boolean('multi_currency_enabled')->default(false);
                
                $table->index(['currency']);
            });
        }

        // 8. Add currency columns to room_types table for pricing
        if ($tableExists('room_types') && !$columnExists('room_types', 'currency')) {
            Schema::table('room_types', function (Blueprint $table) {
                $table->string('currency', 10)->default('USD');
                $table->decimal('base_price', 28, 8)->nullable();
                
                $table->index(['currency']);
            });
        }

        // 9. Add currency columns to restaurant_items table for pricing
        if ($tableExists('restaurant_items') && !$columnExists('restaurant_items', 'currency')) {
            Schema::table('restaurant_items', function (Blueprint $table) {
                $table->string('currency', 10)->default('USD');
                $table->decimal('base_price', 28, 8)->nullable();
                
                $table->index(['currency']);
            });
        }

        // 10. Add currency columns to bar_items table for pricing
        if ($tableExists('bar_items') && !$columnExists('bar_items', 'currency')) {
            Schema::table('bar_items', function (Blueprint $table) {
                $table->string('currency', 10)->default('USD');
                $table->decimal('base_price', 28, 8)->nullable();
                
                $table->index(['currency']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove currency columns from all tables
        $tables = [
            'transactions' => ['currency', 'base_amount', 'exchange_rate', 'conversion_source', 'conversion_log_id'],
            'bookings' => ['currency', 'base_total_amount', 'exchange_rate_at_booking'],
            'booking_payments' => ['currency', 'base_amount', 'exchange_rate'],
            'invoices' => ['currency', 'base_total_amount', 'exchange_rate'],
            'refunds' => ['currency', 'base_amount', 'exchange_rate'],
            'owners' => ['preferred_currency', 'supported_currencies'],
            'hotels' => ['currency', 'multi_currency_enabled'],
            'room_types' => ['currency', 'base_price'],
            'restaurant_items' => ['currency', 'base_price'],
            'bar_items' => ['currency', 'base_price'],
        ];

        foreach ($tables as $table => $columns) {
            if (Schema::hasTable($table)) {
                Schema::table($table, function (Blueprint $table) use ($columns) {
                    foreach ($columns as $column) {
                        if (Schema::hasColumn($table, $column)) {
                            $table->dropColumn($column);
                        }
                    }
                    
                    // Drop indexes
                    if ($table === 'transactions') {
                        $table->dropIndexIfExists('transactions_currency_created_at_index');
                        $table->dropIndexIfExists('transactions_conversion_log_id_index');
                    } elseif ($table === 'bookings') {
                        $table->dropIndexIfExists('bookings_currency_created_at_index');
                    } elseif ($table === 'booking_payments') {
                        $table->dropIndexIfExists('booking_payments_currency_created_at_index');
                    } elseif ($table === 'invoices') {
                        $table->dropIndexIfExists('invoices_currency_created_at_index');
                    } elseif ($table === 'refunds') {
                        $table->dropIndexIfExists('refunds_currency_created_at_index');
                    } elseif ($table === 'owners') {
                        $table->dropIndexIfExists('owners_preferred_currency_index');
                    } elseif ($table === 'hotels') {
                        $table->dropIndexIfExists('hotels_currency_index');
                    } elseif ($table === 'room_types') {
                        $table->dropIndexIfExists('room_types_currency_index');
                    } elseif ($table === 'restaurant_items') {
                        $table->dropIndexIfExists('restaurant_items_currency_index');
                    } elseif ($table === 'bar_items') {
                        $table->dropIndexIfExists('bar_items_currency_index');
                    }
                });
            }
        }
    }
};