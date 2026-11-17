<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Additive only: creates night_audits table if not exists.
     */
    public function up(): void
    {
        if (!Schema::hasTable('night_audits')) {
            Schema::create('night_audits', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('owner_id')->index();
                $table->unsignedBigInteger('hotel_id')->nullable()->index();
                $table->unsignedBigInteger('outlet_id')->nullable()->index();
                $table->date('audit_date')->index();
                $table->integer('total_rooms')->default(0);
                $table->integer('occupied_rooms')->default(0);
                $table->decimal('occupancy_rate', 5, 2)->default(0.00);
                $table->decimal('room_revenue', 12, 2)->default(0.00);
                $table->decimal('fnb_revenue', 12, 2)->default(0.00);
                $table->decimal('other_revenue', 12, 2)->default(0.00);
                $table->decimal('total_revenue', 12, 2)->default(0.00);
                $table->decimal('total_tax', 12, 2)->default(0.00);
                $table->decimal('total_payments_collected', 12, 2)->default(0.00);
                $table->integer('pending_checkouts_count')->default(0);
                $table->integer('no_shows_count')->default(0);
                $table->unsignedBigInteger('performed_by')->nullable();
                $table->string('status', 30)->default('completed'); // completed, in_progress, discrepancy
                $table->text('notes')->nullable();
                $table->longText('audit_summary')->nullable(); // json summary
                $table->timestamps();

                $table->unique(['owner_id', 'hotel_id', 'audit_date'], 'owner_hotel_audit_date_unique');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('night_audits');
    }
};
