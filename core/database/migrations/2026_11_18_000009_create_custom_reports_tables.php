<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// S2 (B10): Api/Owner/CustomReportController references CustomReport
// and ReportTemplate models, but neither the models nor the tables
// existed, so every custom-report endpoint 500d. These tables are the
// real store for that controller.
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('report_templates')) {
            Schema::create('report_templates', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('owner_id')->nullable();
                $table->string('name');
                $table->text('description')->nullable();
                $table->string('report_type');
                $table->string('category')->nullable();
                $table->json('parameters')->nullable();
                $table->boolean('is_public')->default(false);
                $table->unsignedInteger('usage_count')->default(0);
                $table->timestamps();
                $table->index(['owner_id', 'report_type']);
            });
        }

        if (!Schema::hasTable('custom_reports')) {
            Schema::create('custom_reports', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('owner_id');
                $table->unsignedBigInteger('hotel_id')->nullable();
                $table->unsignedBigInteger('template_id')->nullable();
                $table->string('name');
                $table->string('report_type');
                $table->json('parameters')->nullable();
                $table->string('format')->default('pdf');
                $table->json('schedule')->nullable();
                $table->json('email_recipients')->nullable();
                $table->string('status')->default('pending');
                $table->timestamp('generated_at')->nullable();
                $table->string('file_path')->nullable();
                $table->unsignedBigInteger('file_size')->nullable();
                $table->timestamps();
                $table->index(['owner_id', 'status']);
                $table->index(['owner_id', 'report_type']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('custom_reports');
        Schema::dropIfExists('report_templates');
    }
};
