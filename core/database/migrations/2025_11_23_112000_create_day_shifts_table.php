<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('day_shifts')) {
            Schema::create('day_shifts', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('owner_id');
                $table->unsignedBigInteger('opened_by');
                $table->unsignedBigInteger('closed_by')->nullable();
                $table->decimal('opening_balance', 18, 2)->default(0);
                $table->decimal('closing_balance', 18, 2)->default(0);
                $table->text('opening_note')->nullable();
                $table->text('closing_note')->nullable();
                $table->dateTime('opened_at');
                $table->dateTime('closed_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        
    }
};

