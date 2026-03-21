<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('custom_domains', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id');
            
            $table->string('domain')->unique();
            $table->string('cname_record')->nullable();
            $table->string('txt_record')->nullable();
            
            $table->boolean('is_verified')->default(false);
            $table->timestamp('verified_at')->nullable();
            
            $table->string('certificate_path')->nullable();
            $table->timestamp('expires_at')->nullable();
            
            $table->timestamps();
            
            $table->foreign('owner_id')->references('id')->on('owners')->onDelete('cascade');
            $table->index(['owner_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('custom_domains');
    }
};