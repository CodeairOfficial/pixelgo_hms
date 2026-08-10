<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hotel_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('hotel_settings', 'hotel_id')) {
                $table->unsignedBigInteger('hotel_id')->nullable()->after('owner_id');
                $table->foreign('hotel_id')->references('id')->on('hotels')->onDelete('cascade');
                $table->index(['owner_id', 'hotel_id']);
            }
        });

        Schema::table('room_types', function (Blueprint $table) {
            if (!Schema::hasColumn('room_types', 'hotel_id')) {
                $table->unsignedBigInteger('hotel_id')->nullable()->after('owner_id');
                $table->foreign('hotel_id')->references('id')->on('hotels')->onDelete('cascade');
                $table->index(['owner_id', 'hotel_id']);
            }
        });

        Schema::table('rooms', function (Blueprint $table) {
            if (!Schema::hasColumn('rooms', 'hotel_id')) {
                $table->unsignedBigInteger('hotel_id')->nullable()->after('owner_id');
                $table->foreign('hotel_id')->references('id')->on('hotels')->onDelete('cascade');
                $table->index(['owner_id', 'hotel_id']);
            }
        });

        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'hotel_id')) {
                $table->unsignedBigInteger('hotel_id')->nullable()->after('owner_id');
                $table->foreign('hotel_id')->references('id')->on('hotels')->onDelete('cascade');
                $table->index(['owner_id', 'hotel_id']);
            }
        });

        Schema::table('booked_rooms', function (Blueprint $table) {
            if (!Schema::hasColumn('booked_rooms', 'hotel_id')) {
                $table->unsignedBigInteger('hotel_id')->nullable()->after('room_type_id');
                $table->foreign('hotel_id')->references('id')->on('hotels')->onDelete('cascade');
                $table->index(['hotel_id', 'booked_for']);
            }
        });

        $settings = DB::table('hotel_settings')->get();
        foreach ($settings as $setting) {
            $hotel = DB::table('hotels')->where('owner_id', $setting->owner_id)->orderBy('id')->first();
            if (!$hotel) {
                $name = isset($setting->hotel_name) && $setting->hotel_name ? $setting->hotel_name : 'Default Hotel';
                $slug = Str::slug($name);
                $hotelId = DB::table('hotels')->insertGetId([
                    'owner_id' => $setting->owner_id,
                    'name' => $name,
                    'slug' => $slug,
                    'city_id' => isset($setting->city_id) ? $setting->city_id : null,
                    'location_id' => isset($setting->location_id) ? $setting->location_id : null,
                    'is_default' => true,
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                $hotelId = $hotel->id;
            }

            DB::table('hotel_settings')->where('id', $setting->id)->update(['hotel_id' => $hotelId]);
            DB::table('room_types')->where('owner_id', $setting->owner_id)->update(['hotel_id' => $hotelId]);
            DB::table('rooms')->where('owner_id', $setting->owner_id)->update(['hotel_id' => $hotelId]);
            DB::table('bookings')->where('owner_id', $setting->owner_id)->update(['hotel_id' => $hotelId]);

            $bookingIds = DB::table('bookings')->where('owner_id', $setting->owner_id)->pluck('id');
            if ($bookingIds->count() > 0) {
                DB::table('booked_rooms')->whereIn('booking_id', $bookingIds)->update(['hotel_id' => $hotelId]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('booked_rooms', function (Blueprint $table) {
            if (Schema::hasColumn('booked_rooms', 'hotel_id')) {
                $table->dropForeign(['hotel_id']);
                $table->dropColumn('hotel_id');
            }
        });

        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'hotel_id')) {
                $table->dropForeign(['hotel_id']);
                $table->dropColumn('hotel_id');
            }
        });

        Schema::table('rooms', function (Blueprint $table) {
            if (Schema::hasColumn('rooms', 'hotel_id')) {
                $table->dropForeign(['hotel_id']);
                $table->dropColumn('hotel_id');
            }
        });

        Schema::table('room_types', function (Blueprint $table) {
            if (Schema::hasColumn('room_types', 'hotel_id')) {
                $table->dropForeign(['hotel_id']);
                $table->dropColumn('hotel_id');
            }
        });

        Schema::table('hotel_settings', function (Blueprint $table) {
            if (Schema::hasColumn('hotel_settings', 'hotel_id')) {
                $table->dropForeign(['hotel_id']);
                $table->dropColumn('hotel_id');
            }
        });
    }
};
