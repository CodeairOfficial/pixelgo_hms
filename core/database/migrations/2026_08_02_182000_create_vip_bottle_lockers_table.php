<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('vip_bottle_lockers')) {
            Schema::create('vip_bottle_lockers', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('owner_id')->index();
                $table->unsignedBigInteger('outlet_id')->nullable()->index();
                $table->string('guest_name');
                $table->string('guest_phone')->index();
                $table->string('bottle_name');
                $table->integer('capacity_ml')->default(750);
                $table->integer('remaining_ml')->default(750);
                $table->string('locker_number', 50);
                $table->date('expiry_date')->nullable();
                $table->string('status', 20)->default('stored')->comment('stored|claimed|expired');
                $table->text('notes')->nullable();
                $table->timestamps();

                $table->foreign('owner_id')->references('id')->on('owners')->onDelete('cascade');
                $table->foreign('outlet_id')->references('id')->on('business_outlets')->onDelete('set null');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('vip_bottle_lockers');
    }
};
