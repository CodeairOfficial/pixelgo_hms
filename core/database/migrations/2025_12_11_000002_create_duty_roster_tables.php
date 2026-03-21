<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // 1. Employee Work Shifts (Definitions)
        Schema::create('dr_shifts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->default(0);
            $table->unsignedBigInteger('hotel_id')->default(0);
            $table->string('shift_name')->nullable();
            $table->time('shift_start')->nullable();
            $table->time('shift_end')->nullable();
            $table->string('shift_duration')->nullable(); // Could be calculated, but keeping as per module
            $table->boolean('is_active')->default(1);
            $table->timestamps();
        });

        // 2. Duty Rosters (Schedules/Patterns)
        Schema::create('dr_rosters', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->default(0);
            $table->unsignedBigInteger('hotel_id')->default(0);
            $table->string('roster_entry_id')->nullable(); // Custom ID or reference
            $table->foreignId('shift_id')->nullable()->constrained('dr_shifts')->onDelete('set null');
            $table->dateTime('roster_start')->nullable();
            $table->dateTime('roster_end')->nullable();
            $table->integer('roster_days')->default(0);
            $table->timestamps();
        });

        // 3. Employee Roster Assignments (Actual Assignments)
        Schema::create('dr_assigned_rosters', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->default(0);
            $table->unsignedBigInteger('hotel_id')->default(0);
            $table->foreignId('roster_id')->nullable()->constrained('dr_rosters')->onDelete('cascade');
            
            // Link to existing Staff table
            $table->foreignId('staff_id')->nullable()->constrained('staff')->onDelete('cascade');
            
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            
            $table->integer('is_complete')->default(0)->comment('0=pending, 1=attend, 2=leave, 3=absent');
            $table->boolean('is_edited')->default(0);
            $table->text('remarks')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('dr_assigned_rosters');
        Schema::dropIfExists('dr_rosters');
        Schema::dropIfExists('dr_shifts');
    }
};
