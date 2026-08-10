<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('passes')) {
            Schema::create('passes', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('owner_id')->index();
                $table->unsignedBigInteger('outlet_id')->nullable()->index();
                $table->string('module_type', 50)->comment('hotel|restaurant|bar|banquet|resort');
                $table->string('pass_code', 50)->unique();
                $table->string('token_hash', 64)->unique();
                $table->string('pass_type', 50)->comment('cover_charge|event_entry|day_pass|vip_table');
                $table->string('guest_name')->nullable();
                $table->string('guest_phone')->nullable();
                $table->decimal('original_balance', 10, 2)->default(0);
                $table->decimal('remaining_balance', 10, 2)->default(0);
                $table->timestamp('valid_from')->useCurrent();
                $table->timestamp('valid_until')->nullable();
                $table->boolean('is_expired')->default(false)->index();
                $table->boolean('is_cross_outlet')->default(false);
                $table->json('metadata')->nullable();
                $table->timestamps();

                $table->foreign('owner_id')->references('id')->on('owners')->onDelete('cascade');
                $table->foreign('outlet_id')->references('id')->on('business_outlets')->onDelete('set null');
                $table->index(['owner_id', 'outlet_id', 'module_type']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('passes');
    }
};
