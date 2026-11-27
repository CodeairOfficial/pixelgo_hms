<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('housekeeping_tasks')) {
            // The first create (2025_11_23_200001) already built the table
            // but without the columns the HousekeepingTask model uses.
            // Add only the missing ones; floor/type are added by
            // 2025_11_24_110700.
            Schema::table('housekeeping_tasks', function (Blueprint $table) {
                if (!Schema::hasColumn('housekeeping_tasks', 'instructions')) {
                    $table->text('instructions')->nullable()->after('title');
                }
                if (!Schema::hasColumn('housekeeping_tasks', 'scheduled_for')) {
                    $table->timestamp('scheduled_for')->nullable()->after('status');
                }
                if (!Schema::hasColumn('housekeeping_tasks', 'created_by')) {
                    $table->unsignedBigInteger('created_by')->nullable()->after('scheduled_for');
                }
            });
            return;
        }
        Schema::create('housekeeping_tasks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id');
            $table->unsignedBigInteger('hotel_id')->nullable();
            $table->unsignedBigInteger('room_id')->nullable();
            $table->string('floor')->nullable();
            $table->enum('type', ['room_cleaning','floor_cleaning','floor_all_rooms'])->default('room_cleaning');
            $table->string('title');
            $table->text('instructions')->nullable();
            $table->string('priority')->default('medium');
            $table->string('status')->default('pending');
            $table->timestamp('scheduled_for')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('assigned_staff_id')->nullable();
            $table->timestamps();

            $table->index(['owner_id','hotel_id','room_id','status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('housekeeping_tasks');
    }
};
