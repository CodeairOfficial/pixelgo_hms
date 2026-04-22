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
        // Helper function to check if foreign key exists on column (checks any foreign key on the column)
        $foreignKeyExistsOnColumn = function($tableName, $columnName) {
            $result = DB::select("
                SELECT CONSTRAINT_NAME
                FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
                WHERE TABLE_SCHEMA = DATABASE()
                AND TABLE_NAME = ?
                AND COLUMN_NAME = ?
                AND REFERENCED_TABLE_NAME IS NOT NULL
            ", [$tableName, $columnName]);
            
            return count($result) > 0;
        };

        // Helper function to check if specific foreign key constraint exists
        $foreignKeyConstraintExists = function($tableName, $constraintName) {
            $result = DB::select("
                SELECT CONSTRAINT_NAME
                FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
                WHERE TABLE_SCHEMA = DATABASE()
                AND TABLE_NAME = ?
                AND CONSTRAINT_NAME = ?
                AND REFERENCED_TABLE_NAME IS NOT NULL
            ", [$tableName, $constraintName]);
            
            return count($result) > 0;
        };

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

        // 1. Add hotel_id foreign keys to core business tables
        if ($tableExists('bookings') && $columnExists('bookings', 'hotel_id') && !$foreignKeyExistsOnColumn('bookings', 'hotel_id')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->foreign('hotel_id')->references('id')->on('hotels')->onDelete('cascade');
            });
        }

        if ($tableExists('rooms') && $columnExists('rooms', 'hotel_id') && !$foreignKeyExistsOnColumn('rooms', 'hotel_id')) {
            Schema::table('rooms', function (Blueprint $table) {
                $table->foreign('hotel_id')->references('id')->on('hotels')->onDelete('cascade');
            });
        }

        if ($tableExists('restaurant_orders') && $columnExists('restaurant_orders', 'hotel_id') && !$foreignKeyExistsOnColumn('restaurant_orders', 'hotel_id')) {
            Schema::table('restaurant_orders', function (Blueprint $table) {
                $table->foreign('hotel_id')->references('id')->on('hotels')->onDelete('cascade');
            });
        }

        if ($tableExists('bar_orders') && $columnExists('bar_orders', 'hotel_id') && !$foreignKeyExistsOnColumn('bar_orders', 'hotel_id')) {
            Schema::table('bar_orders', function (Blueprint $table) {
                $table->foreign('hotel_id')->references('id')->on('hotels')->onDelete('cascade');
            });
        }

        // 2. Add user_id foreign keys for audit trails
        if ($tableExists('bookings') && $columnExists('bookings', 'user_id') && !$foreignKeyExistsOnColumn('bookings', 'user_id')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            });
        }

        if ($tableExists('transactions') && $columnExists('transactions', 'user_id') && !$foreignKeyExistsOnColumn('transactions', 'user_id')) {
            Schema::table('transactions', function (Blueprint $table) {
                $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            });
        }

        // 3. Add room_id foreign key consistency
        if ($tableExists('bookings') && $columnExists('bookings', 'room_id') && !$foreignKeyExistsOnColumn('bookings', 'room_id')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->foreign('room_id')->references('id')->on('rooms')->onDelete('restrict');
            });
        }

        // 4. Add owner_id foreign keys where missing
        if ($tableExists('hotels') && $columnExists('hotels', 'owner_id') && !$foreignKeyExistsOnColumn('hotels', 'owner_id')) {
            Schema::table('hotels', function (Blueprint $table) {
                $table->foreign('owner_id')->references('id')->on('owners')->onDelete('cascade');
            });
        }

        if ($tableExists('rooms') && $columnExists('rooms', 'owner_id') && !$foreignKeyExistsOnColumn('rooms', 'owner_id')) {
            Schema::table('rooms', function (Blueprint $table) {
                $table->foreign('owner_id')->references('id')->on('owners')->onDelete('cascade');
            });
        }

        // 5. Add booking_id foreign keys to related tables
        if ($tableExists('booking_payments') && $columnExists('booking_payments', 'booking_id') && !$foreignKeyExistsOnColumn('booking_payments', 'booking_id')) {
            Schema::table('booking_payments', function (Blueprint $table) {
                $table->foreign('booking_id')->references('id')->on('bookings')->onDelete('cascade');
            });
        }

        if ($tableExists('booking_guests') && $columnExists('booking_guests', 'booking_id') && !$foreignKeyExistsOnColumn('booking_guests', 'booking_id')) {
            Schema::table('booking_guests', function (Blueprint $table) {
                $table->foreign('booking_id')->references('id')->on('bookings')->onDelete('cascade');
            });
        }

        // 6. Add payment gateway foreign keys
        if ($tableExists('payment_gateways') && $columnExists('payment_gateways', 'owner_id') && !$foreignKeyExistsOnColumn('payment_gateways', 'owner_id')) {
            Schema::table('payment_gateways', function (Blueprint $table) {
                $table->foreign('owner_id')->references('id')->on('owners')->onDelete('cascade');
            });
        }

        // 7. Add notification foreign keys
        if ($tableExists('notifications') && $columnExists('notifications', 'user_id') && !$foreignKeyExistsOnColumn('notifications', 'user_id')) {
            Schema::table('notifications', function (Blueprint $table) {
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            });
        }

        if ($tableExists('notifications') && $columnExists('notifications', 'owner_id') && !$foreignKeyExistsOnColumn('notifications', 'owner_id')) {
            Schema::table('notifications', function (Blueprint $table) {
                $table->foreign('owner_id')->references('id')->on('owners')->onDelete('cascade');
            });
        }

        // 8. Add audit log foreign keys
        if ($tableExists('audit_logs') && $columnExists('audit_logs', 'user_id') && !$foreignKeyExistsOnColumn('audit_logs', 'user_id')) {
            Schema::table('audit_logs', function (Blueprint $table) {
                $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            });
        }

        // 9. Add settings foreign keys
        if ($tableExists('hotel_settings') && $columnExists('hotel_settings', 'hotel_id') && !$foreignKeyExistsOnColumn('hotel_settings', 'hotel_id')) {
            Schema::table('hotel_settings', function (Blueprint $table) {
                $table->foreign('hotel_id')->references('id')->on('hotels')->onDelete('cascade');
            });
        }

        // 10. Add room type foreign keys
        if ($tableExists('room_types') && $columnExists('room_types', 'hotel_id') && !$foreignKeyExistsOnColumn('room_types', 'hotel_id')) {
            Schema::table('room_types', function (Blueprint $table) {
                $table->foreign('hotel_id')->references('id')->on('hotels')->onDelete('cascade');
            });
        }

        if ($tableExists('room_types') && $columnExists('room_types', 'owner_id') && !$foreignKeyExistsOnColumn('room_types', 'owner_id')) {
            Schema::table('room_types', function (Blueprint $table) {
                $table->foreign('owner_id')->references('id')->on('owners')->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop all foreign keys that were added
        $constraints = [
            'bookings' => ['fk_bookings_hotel_id', 'fk_bookings_user_id', 'fk_bookings_room_id'],
            'rooms' => ['fk_rooms_hotel_id', 'fk_rooms_owner_id'],
            'restaurant_orders' => ['fk_restaurant_orders_hotel_id'],
            'bar_orders' => ['fk_bar_orders_hotel_id'],
            'transactions' => ['fk_transactions_user_id'],
            'hotels' => ['fk_hotels_owner_id'],
            'booking_payments' => ['fk_booking_payments_booking_id'],
            'booking_guests' => ['fk_booking_guests_booking_id'],
            'payment_gateways' => ['fk_payment_gateways_owner_id'],
            'notifications' => ['fk_notifications_user_id', 'fk_notifications_owner_id'],
            'audit_logs' => ['fk_audit_logs_user_id'],
            'hotel_settings' => ['fk_hotel_settings_hotel_id'],
            'room_types' => ['fk_room_types_hotel_id', 'fk_room_types_owner_id'],
        ];

        foreach ($constraints as $table => $foreignKeys) {
            foreach ($foreignKeys as $foreignKey) {
                if (Schema::hasTable($table)) {
                    Schema::table($table, function (Blueprint $table) use ($foreignKey) {
                        $table->dropForeignIfExists($foreignKey);
                    });
                }
            }
        }
    }
};