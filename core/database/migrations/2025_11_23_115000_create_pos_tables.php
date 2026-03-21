<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('pos_sales')) {
            Schema::create('pos_sales', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('owner_id');
                $table->unsignedBigInteger('user_id');
                $table->decimal('total', 18, 2)->default(0);
                $table->string('status')->default('paid');
                $table->timestamps();
            });
        }
        if (!Schema::hasTable('pos_sale_items')) {
            Schema::create('pos_sale_items', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('sale_id');
                $table->string('description');
                $table->decimal('amount', 18, 2)->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        
    }
};

