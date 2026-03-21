<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->decimal('price', 10, 2);
            $table->integer('duration_days')->default(30);
            $table->text('description')->nullable();
            $table->json('features')->nullable(); // List of features
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Seed some plans
        DB::table('plans')->insert([
            [
                'name' => 'Starter',
                'slug' => 'starter',
                'price' => 29.00,
                'duration_days' => 30,
                'description' => 'Perfect for small hotels.',
                'features' => json_encode(['Basic Support', '1 Hotel', 'Subdomain']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Pro',
                'slug' => 'pro',
                'price' => 79.00,
                'duration_days' => 30,
                'description' => 'For growing businesses.',
                'features' => json_encode(['Priority Support', '3 Hotels', 'Custom Domain']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
