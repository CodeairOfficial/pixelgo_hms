<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('feature_purchase_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id');
            $table->unsignedBigInteger('feature_id');
            $table->integer('quantity')->default(1);
            $table->decimal('amount', 10, 2)->default(0);
            $table->unsignedBigInteger('deposit_id')->nullable();
            $table->string('status')->default('initiated'); // initiated, paid, activated, failed, refunded
            $table->json('meta')->nullable(); // arbitrary notes
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feature_purchase_logs');
    }
};
