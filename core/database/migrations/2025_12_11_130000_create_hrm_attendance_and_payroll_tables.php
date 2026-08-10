<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('hrm_attendances', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->default(0);
            $table->unsignedBigInteger('hotel_id')->default(0);
            $table->unsignedBigInteger('staff_id');
            $table->date('date');
            $table->dateTime('clock_in')->nullable();
            $table->dateTime('clock_out')->nullable();
            $table->string('status')->default('present')->comment('present, late, absent, on_leave');
            $table->text('note')->nullable();
            $table->timestamps();
        });

        Schema::create('hrm_payrolls', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->default(0);
            $table->unsignedBigInteger('hotel_id')->default(0);
            $table->unsignedBigInteger('staff_id');
            $table->string('month', 7); // YYYY-MM
            $table->integer('year');
            $table->decimal('basic_salary', 18, 8)->default(0);
            $table->decimal('allowances', 18, 8)->default(0);
            $table->decimal('deductions', 18, 8)->default(0);
            $table->decimal('net_salary', 18, 8)->default(0);
            $table->tinyInteger('status')->default(0)->comment('0: Pending, 1: Paid');
            $table->dateTime('payment_date')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('hrm_payrolls');
        Schema::dropIfExists('hrm_attendances');
    }
};
