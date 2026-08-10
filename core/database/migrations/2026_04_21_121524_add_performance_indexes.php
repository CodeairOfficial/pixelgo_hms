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
        // Helper function to check if index exists
        $indexExists = function($tableName, $indexName) {
            $result = DB::select("SHOW INDEX FROM {$tableName} WHERE Key_name = ?", [$indexName]);
            return count($result) > 0;
        };

        // Add indexes to users table for authentication and user lookup
        if (!$indexExists('users', 'users_email_status_index')) {
            Schema::table('users', function (Blueprint $table) {
                $table->index(['email', 'status'], 'users_email_status_index');
            });
        }

        if (!$indexExists('users', 'users_mobile_status_index')) {
            Schema::table('users', function (Blueprint $table) {
                $table->index(['mobile', 'status'], 'users_mobile_status_index');
            });
        }

        if (!$indexExists('users', 'users_username_index')) {
            Schema::table('users', function (Blueprint $table) {
                $table->index(['username'], 'users_username_index');
            });
        }

        if (!$indexExists('users', 'users_created_at_index')) {
            Schema::table('users', function (Blueprint $table) {
                $table->index(['created_at'], 'users_created_at_index');
            });
        }

        // Add indexes to hotels table for hotel lookup and filtering
        if (!$indexExists('hotels', 'hotels_owner_status_index')) {
            Schema::table('hotels', function (Blueprint $table) {
                $table->index(['owner_id', 'status'], 'hotels_owner_status_index');
            });
        }

        if (!$indexExists('hotels', 'hotels_city_status_index')) {
            Schema::table('hotels', function (Blueprint $table) {
                $table->index(['city_id', 'status'], 'hotels_city_status_index');
            });
        }

        if (!$indexExists('hotels', 'hotels_created_at_index')) {
            Schema::table('hotels', function (Blueprint $table) {
                $table->index(['created_at'], 'hotels_created_at_index');
            });
        }

        // Add indexes to bookings table for booking queries and reports
        if (!$indexExists('bookings', 'bookings_owner_checkin_index')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->index(['owner_id', 'check_in'], 'bookings_owner_checkin_index');
            });
        }

        if (!$indexExists('bookings', 'bookings_user_status_index')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->index(['user_id', 'status'], 'bookings_user_status_index');
            });
        }

        if (!$indexExists('bookings', 'bookings_status_checkin_index')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->index(['status', 'check_in'], 'bookings_status_checkin_index');
            });
        }

        if (!$indexExists('bookings', 'bookings_created_at_index')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->index(['created_at'], 'bookings_created_at_index');
            });
        }

        if (!$indexExists('bookings', 'bookings_number_index')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->index(['booking_number'], 'bookings_number_index');
            });
        }

        // Add indexes to rooms table for room availability queries
        if (!$indexExists('rooms', 'rooms_hotel_type_status_index')) {
            Schema::table('rooms', function (Blueprint $table) {
                $table->index(['hotel_id', 'room_type_id', 'status'], 'rooms_hotel_type_status_index');
            });
        }

        if (!$indexExists('rooms', 'rooms_number_index')) {
            Schema::table('rooms', function (Blueprint $table) {
                $table->index(['room_number'], 'rooms_number_index');
            });
        }

        if (!$indexExists('rooms', 'rooms_status_index')) {
            Schema::table('rooms', function (Blueprint $table) {
                $table->index(['status'], 'rooms_status_index');
            });
        }

        // Add indexes to restaurant_orders table for restaurant reporting
        if (!$indexExists('restaurant_orders', 'restaurant_orders_hotel_status_index')) {
            Schema::table('restaurant_orders', function (Blueprint $table) {
                $table->index(['hotel_id', 'status'], 'restaurant_orders_hotel_status_index');
            });
        }

        if (!$indexExists('restaurant_orders', 'restaurant_orders_table_created_index')) {
            Schema::table('restaurant_orders', function (Blueprint $table) {
                $table->index(['table_id', 'created_at'], 'restaurant_orders_table_created_index');
            });
        }

        if (!$indexExists('restaurant_orders', 'restaurant_orders_created_at_index')) {
            Schema::table('restaurant_orders', function (Blueprint $table) {
                $table->index(['created_at'], 'restaurant_orders_created_at_index');
            });
        }

        // Add indexes to transactions table for financial reporting
        if (!$indexExists('transactions', 'transactions_owner_trx_index')) {
            Schema::table('transactions', function (Blueprint $table) {
                $table->index(['owner_id', 'trx'], 'transactions_owner_trx_index');
            });
        }

        if (!$indexExists('transactions', 'transactions_user_created_index')) {
            Schema::table('transactions', function (Blueprint $table) {
                $table->index(['user_id', 'created_at'], 'transactions_user_created_index');
            });
        }

        if (!$indexExists('transactions', 'transactions_trx_type_index')) {
            Schema::table('transactions', function (Blueprint $table) {
                $table->index(['trx_type', 'created_at'], 'transactions_trx_type_index');
            });
        }

        if (!$indexExists('transactions', 'transactions_amount_index')) {
            Schema::table('transactions', function (Blueprint $table) {
                $table->index(['amount', 'created_at'], 'transactions_amount_index');
            });
        }

        // Add indexes to staff table for HR queries
        if (!$indexExists('staff', 'staff_owner_department_index')) {
            Schema::table('staff', function (Blueprint $table) {
                $table->index(['owner_id', 'department'], 'staff_owner_department_index');
            });
        }

        if (!$indexExists('staff', 'staff_status_position_index')) {
            Schema::table('staff', function (Blueprint $table) {
                $table->index(['status', 'position'], 'staff_status_position_index');
            });
        }

        if (!$indexExists('staff', 'staff_hrm_department_index')) {
            Schema::table('staff', function (Blueprint $table) {
                $table->index(['hrm_department_id'], 'staff_hrm_department_index');
            });
        }

        // Add indexes to hrm_attendances table for attendance reporting
        if (!$indexExists('hrm_attendances', 'attendance_staff_date_index')) {
            Schema::table('hrm_attendances', function (Blueprint $table) {
                $table->index(['staff_id', 'date'], 'attendance_staff_date_index');
            });
        }

        if (!$indexExists('hrm_attendances', 'attendance_hotel_date_index')) {
            Schema::table('hrm_attendances', function (Blueprint $table) {
                $table->index(['hotel_id', 'date'], 'attendance_hotel_date_index');
            });
        }

        if (!$indexExists('hrm_attendances', 'attendance_owner_date_index')) {
            Schema::table('hrm_attendances', function (Blueprint $table) {
                $table->index(['owner_id', 'date'], 'attendance_owner_date_index');
            });
        }

        // Add indexes to owners table for owner management
        if (!$indexExists('owners', 'owners_status_index')) {
            Schema::table('owners', function (Blueprint $table) {
                $table->index(['status'], 'owners_status_index');
            });
        }

        if (!$indexExists('owners', 'owners_created_at_index')) {
            Schema::table('owners', function (Blueprint $table) {
                $table->index(['created_at'], 'owners_created_at_index');
            });
        }

        // Add composite index for room availability queries (frequently used)
        if (!$indexExists('rooms', 'rooms_availability_index')) {
            Schema::table('rooms', function (Blueprint $table) {
                $table->index(['hotel_id', 'status', 'room_type_id'], 'rooms_availability_index');
            });
        }

        // Add composite index for booking search queries
        if (!$indexExists('bookings', 'bookings_search_index')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->index(['owner_id', 'check_in', 'check_out', 'status'], 'bookings_search_index');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop indexes from users table
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndexIfExists('users_email_status_index');
            $table->dropIndexIfExists('users_mobile_status_index');
            $table->dropIndexIfExists('users_username_index');
            $table->dropIndexIfExists('users_created_at_index');
        });

        // Drop indexes from hotels table
        Schema::table('hotels', function (Blueprint $table) {
            $table->dropIndexIfExists('hotels_owner_status_index');
            $table->dropIndexIfExists('hotels_city_status_index');
            $table->dropIndexIfExists('hotels_created_at_index');
        });

        // Drop indexes from bookings table
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropIndexIfExists('bookings_owner_checkin_index');
            $table->dropIndexIfExists('bookings_user_status_index');
            $table->dropIndexIfExists('bookings_status_checkin_index');
            $table->dropIndexIfExists('bookings_created_at_index');
            $table->dropIndexIfExists('bookings_number_index');
            $table->dropIndexIfExists('bookings_search_index');
        });

        // Drop indexes from rooms table
        Schema::table('rooms', function (Blueprint $table) {
            $table->dropIndexIfExists('rooms_hotel_type_status_index');
            $table->dropIndexIfExists('rooms_number_index');
            $table->dropIndexIfExists('rooms_status_index');
            $table->dropIndexIfExists('rooms_availability_index');
        });

        // Drop indexes from restaurant_orders table
        Schema::table('restaurant_orders', function (Blueprint $table) {
            $table->dropIndexIfExists('restaurant_orders_hotel_status_index');
            $table->dropIndexIfExists('restaurant_orders_table_created_index');
            $table->dropIndexIfExists('restaurant_orders_created_at_index');
        });

        // Drop indexes from transactions table
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropIndexIfExists('transactions_owner_trx_index');
            $table->dropIndexIfExists('transactions_user_created_index');
            $table->dropIndexIfExists('transactions_trx_type_index');
            $table->dropIndexIfExists('transactions_amount_index');
        });

        // Drop indexes from staff table
        Schema::table('staff', function (Blueprint $table) {
            $table->dropIndexIfExists('staff_owner_department_index');
            $table->dropIndexIfExists('staff_status_position_index');
            $table->dropIndexIfExists('staff_hrm_department_index');
        });

        // Drop indexes from hrm_attendances table
        Schema::table('hrm_attendances', function (Blueprint $table) {
            $table->dropIndexIfExists('attendance_staff_date_index');
            $table->dropIndexIfExists('attendance_hotel_date_index');
            $table->dropIndexIfExists('attendance_owner_date_index');
        });

        // Drop indexes from owners table
        Schema::table('owners', function (Blueprint $table) {
            $table->dropIndexIfExists('owners_status_index');
            $table->dropIndexIfExists('owners_created_at_index');
        });
    }
};