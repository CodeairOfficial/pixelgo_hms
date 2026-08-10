<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('excise_daily_registers')) {
            Schema::create('excise_daily_registers', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('owner_id')->index();
                $table->unsignedBigInteger('outlet_id')->nullable()->index();
                $table->date('date')->index();
                $table->unsignedBigInteger('bar_item_id')->index();
                $table->string('item_name');
                $table->integer('opening_bottles')->default(0);
                $table->integer('opening_ml')->default(0);
                $table->integer('dispensed_ml')->default(0);
                $table->integer('closing_bottles')->default(0);
                $table->integer('closing_ml')->default(0);
                $table->integer('wastage_ml')->default(0);
                $table->timestamps();

                $table->foreign('owner_id')->references('id')->on('owners')->onDelete('cascade');
                $table->foreign('outlet_id')->references('id')->on('business_outlets')->onDelete('set null');
                $table->unique(['owner_id', 'outlet_id', 'date', 'bar_item_id'], 'excise_unique_daily_record');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('excise_daily_registers');
    }
};
