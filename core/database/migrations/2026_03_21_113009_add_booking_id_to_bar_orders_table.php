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
        // Handled in create_bar_orders_table directly to avoid conflicts
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Handled in create_bar_orders_table directly
    }
};
