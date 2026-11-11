<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('dpdp_consent_logs')) {
            Schema::create('dpdp_consent_logs', function (Blueprint $table) {
                $table->id();
                $table->string('user_type')->default('guest');
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('ip_address')->nullable();
                $table->text('user_agent')->nullable();
                $table->boolean('essential')->default(true);
                $table->boolean('analytics')->default(false);
                $table->boolean('marketing')->default(false);
                $table->string('dpdp_version')->default('1.0');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('dpdp_consent_logs');
    }
};
