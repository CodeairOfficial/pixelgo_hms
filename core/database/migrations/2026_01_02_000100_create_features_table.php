<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('features', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // e.g., custom_domain, restaurant, add_hotel, weather, google_maps, whatsapp
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('price_amount', 10, 2)->default(0);
            $table->string('unit_label')->nullable(); // e.g., "per hotel" for add_hotel
            $table->boolean('enabled')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('features');
    }
};
