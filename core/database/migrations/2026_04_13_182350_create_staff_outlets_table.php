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
        Schema::create('staff_outlets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('staff_id')->comment('owner_id where parent_id > 0');
            $table->unsignedBigInteger('hotel_id');
            $table->timestamps();

            $table->unique(['staff_id', 'hotel_id']);
            $table->foreign('staff_id')->references('id')->on('owners')->onDelete('cascade');
            $table->foreign('hotel_id')->references('id')->on('hotels')->onDelete('cascade');
        });
        
        // Migrate existing JSON data to the pivot table
        $staffs = \Illuminate\Support\Facades\DB::table('owners')->whereNotNull('allowed_hotel_ids')->get();
        foreach ($staffs as $staff) {
            $ids = json_decode($staff->allowed_hotel_ids, true);
            if (is_array($ids)) {
                foreach ($ids as $hid) {
                    \Illuminate\Support\Facades\DB::table('staff_outlets')->insertOrIgnore([
                        'staff_id' => $staff->id,
                        'hotel_id' => $hid,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_outlets');
    }
};
