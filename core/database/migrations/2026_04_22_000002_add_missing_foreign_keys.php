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

        $ensureColumnTypeAndNullability = function (string $tableName, string $columnName, string $targetTable, string $targetColumn = 'id', bool $nullable = true) use ($tableExists, $columnExists) {
            if (!$tableExists($tableName) || !$columnExists($tableName, $columnName) || !$tableExists($targetTable) || !$columnExists($targetTable, $targetColumn)) {
                return;
            }

            $target = DB::select("
                SELECT COLUMN_TYPE, IS_NULLABLE
                FROM INFORMATION_SCHEMA.COLUMNS
                WHERE TABLE_SCHEMA = DATABASE()
                AND TABLE_NAME = ?
                AND COLUMN_NAME = ?
                LIMIT 1
            ", [$targetTable, $targetColumn]);

            if (!count($target)) {
                return;
            }

            $targetType = $target[0]->COLUMN_TYPE;

            $current = DB::select("
                SELECT COLUMN_TYPE, IS_NULLABLE
                FROM INFORMATION_SCHEMA.COLUMNS
                WHERE TABLE_SCHEMA = DATABASE()
                AND TABLE_NAME = ?
                AND COLUMN_NAME = ?
                LIMIT 1
            ", [$tableName, $columnName]);

            if (!count($current)) {
                return;
            }

            $currentType = $current[0]->COLUMN_TYPE;
            $currentNullable = $current[0]->IS_NULLABLE === 'YES';

            $needsAlter = $currentType !== $targetType || $currentNullable !== $nullable;
            if ($needsAlter) {
                try {
                    $nullSql = $nullable ? 'NULL' : 'NOT NULL';
                    DB::statement("ALTER TABLE `{$tableName}` MODIFY `{$columnName}` {$targetType} {$nullSql}");
                } catch (\Throwable $e) {
                }
            }

            try {
                $hasIndex = DB::select("
                    SELECT 1
                    FROM INFORMATION_SCHEMA.STATISTICS
                    WHERE TABLE_SCHEMA = DATABASE()
                    AND TABLE_NAME = ?
                    AND COLUMN_NAME = ?
                    LIMIT 1
                ", [$tableName, $columnName]);

                if (!count($hasIndex)) {
                    DB::statement("ALTER TABLE `{$tableName}` ADD INDEX `{$tableName}_{$columnName}_index` (`{$columnName}`)");
                }
            } catch (\Throwable $e) {
            }
        };

        // 1. Add hotel_id foreign keys to core business tables
        if ($tableExists('bookings') && $columnExists('bookings', 'hotel_id') && !$foreignKeyExistsOnColumn('bookings', 'hotel_id')) {
            try {
                Schema::table('bookings', function (Blueprint $table) {
                    $table->foreign('hotel_id')->references('id')->on('hotels')->onDelete('cascade');
                });
            } catch (\Throwable $e) {
            }
        }

        if ($tableExists('rooms') && $columnExists('rooms', 'hotel_id') && !$foreignKeyExistsOnColumn('rooms', 'hotel_id')) {
            try {
                Schema::table('rooms', function (Blueprint $table) {
                    $table->foreign('hotel_id')->references('id')->on('hotels')->onDelete('cascade');
                });
            } catch (\Throwable $e) {
            }
        }

        if ($tableExists('restaurant_orders') && $columnExists('restaurant_orders', 'hotel_id') && !$foreignKeyExistsOnColumn('restaurant_orders', 'hotel_id')) {
            try {
                Schema::table('restaurant_orders', function (Blueprint $table) {
                    $table->foreign('hotel_id')->references('id')->on('hotels')->onDelete('cascade');
                });
            } catch (\Throwable $e) {
            }
        }

        if ($tableExists('bar_orders') && $columnExists('bar_orders', 'hotel_id') && !$foreignKeyExistsOnColumn('bar_orders', 'hotel_id')) {
            try {
                Schema::table('bar_orders', function (Blueprint $table) {
                    $table->foreign('hotel_id')->references('id')->on('hotels')->onDelete('cascade');
                });
            } catch (\Throwable $e) {
            }
        }

        // 2. Add user_id foreign keys for audit trails
        if ($tableExists('bookings') && $columnExists('bookings', 'user_id') && !$foreignKeyExistsOnColumn('bookings', 'user_id')) {
            $ensureColumnTypeAndNullability('bookings', 'user_id', 'users', 'id', true);
            try {
                Schema::table('bookings', function (Blueprint $table) {
                    $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
                });
            } catch (\Throwable $e) {
            }
        }

        if ($tableExists('transactions') && $columnExists('transactions', 'user_id') && !$foreignKeyExistsOnColumn('transactions', 'user_id')) {
            $ensureColumnTypeAndNullability('transactions', 'user_id', 'users', 'id', true);
            try {
                Schema::table('transactions', function (Blueprint $table) {
                    $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
                });
            } catch (\Throwable $e) {
            }
        }

        // 3. Add room_id foreign key consistency
        if ($tableExists('bookings') && $columnExists('bookings', 'room_id') && !$foreignKeyExistsOnColumn('bookings', 'room_id')) {
            try {
                Schema::table('bookings', function (Blueprint $table) {
                    $table->foreign('room_id')->references('id')->on('rooms')->onDelete('restrict');
                });
            } catch (\Throwable $e) {
            }
        }

        // 4. Add owner_id foreign keys where missing
        if ($tableExists('hotels') && $columnExists('hotels', 'owner_id') && !$foreignKeyExistsOnColumn('hotels', 'owner_id')) {
            try {
                Schema::table('hotels', function (Blueprint $table) {
                    $table->foreign('owner_id')->references('id')->on('owners')->onDelete('cascade');
                });
            } catch (\Throwable $e) {
            }
        }

        if ($tableExists('rooms') && $columnExists('rooms', 'owner_id') && !$foreignKeyExistsOnColumn('rooms', 'owner_id')) {
            try {
                Schema::table('rooms', function (Blueprint $table) {
                    $table->foreign('owner_id')->references('id')->on('owners')->onDelete('cascade');
                });
            } catch (\Throwable $e) {
            }
        }

        // 5. Add booking_id foreign keys to related tables
        if ($tableExists('booking_payments') && $columnExists('booking_payments', 'booking_id') && !$foreignKeyExistsOnColumn('booking_payments', 'booking_id')) {
            try {
                Schema::table('booking_payments', function (Blueprint $table) {
                    $table->foreign('booking_id')->references('id')->on('bookings')->onDelete('cascade');
                });
            } catch (\Throwable $e) {
            }
        }

        if ($tableExists('booking_guests') && $columnExists('booking_guests', 'booking_id') && !$foreignKeyExistsOnColumn('booking_guests', 'booking_id')) {
            try {
                Schema::table('booking_guests', function (Blueprint $table) {
                    $table->foreign('booking_id')->references('id')->on('bookings')->onDelete('cascade');
                });
            } catch (\Throwable $e) {
            }
        }

        // 6. Add payment gateway foreign keys
        if ($tableExists('payment_gateways') && $columnExists('payment_gateways', 'owner_id') && !$foreignKeyExistsOnColumn('payment_gateways', 'owner_id')) {
            try {
                Schema::table('payment_gateways', function (Blueprint $table) {
                    $table->foreign('owner_id')->references('id')->on('owners')->onDelete('cascade');
                });
            } catch (\Throwable $e) {
            }
        }

        // 7. Add notification foreign keys
        if ($tableExists('notifications') && $columnExists('notifications', 'user_id') && !$foreignKeyExistsOnColumn('notifications', 'user_id')) {
            $ensureColumnTypeAndNullability('notifications', 'user_id', 'users', 'id', false);
            try {
                Schema::table('notifications', function (Blueprint $table) {
                    $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
                });
            } catch (\Throwable $e) {
            }
        }

        if ($tableExists('notifications') && $columnExists('notifications', 'owner_id') && !$foreignKeyExistsOnColumn('notifications', 'owner_id')) {
            try {
                Schema::table('notifications', function (Blueprint $table) {
                    $table->foreign('owner_id')->references('id')->on('owners')->onDelete('cascade');
                });
            } catch (\Throwable $e) {
            }
        }

        // 8. Add audit log foreign keys
        if ($tableExists('audit_logs') && $columnExists('audit_logs', 'user_id') && !$foreignKeyExistsOnColumn('audit_logs', 'user_id')) {
            $ensureColumnTypeAndNullability('audit_logs', 'user_id', 'users', 'id', true);
            try {
                Schema::table('audit_logs', function (Blueprint $table) {
                    $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
                });
            } catch (\Throwable $e) {
            }
        }

        // 9. Add settings foreign keys
        if ($tableExists('hotel_settings') && $columnExists('hotel_settings', 'hotel_id') && !$foreignKeyExistsOnColumn('hotel_settings', 'hotel_id')) {
            try {
                Schema::table('hotel_settings', function (Blueprint $table) {
                    $table->foreign('hotel_id')->references('id')->on('hotels')->onDelete('cascade');
                });
            } catch (\Throwable $e) {
            }
        }

        // 10. Add room type foreign keys
        if ($tableExists('room_types') && $columnExists('room_types', 'hotel_id') && !$foreignKeyExistsOnColumn('room_types', 'hotel_id')) {
            try {
                Schema::table('room_types', function (Blueprint $table) {
                    $table->foreign('hotel_id')->references('id')->on('hotels')->onDelete('cascade');
                });
            } catch (\Throwable $e) {
            }
        }

        if ($tableExists('room_types') && $columnExists('room_types', 'owner_id') && !$foreignKeyExistsOnColumn('room_types', 'owner_id')) {
            try {
                Schema::table('room_types', function (Blueprint $table) {
                    $table->foreign('owner_id')->references('id')->on('owners')->onDelete('cascade');
                });
            } catch (\Throwable $e) {
            }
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
