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
        Schema::create('custom_report_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('owners')->onDelete('cascade');
            $table->foreignId('hotel_id')->nullable()->constrained('hotels')->onDelete('cascade');
            $table->string('name');
            $table->string('description')->nullable();
            $table->string('module'); // hotel, restaurant, bar, banquet, resort, financial, etc.
            $table->json('filters'); // JSON structure for filter configuration
            $table->json('columns'); // JSON structure for column selection
            $table->json('sorting'); // JSON structure for sorting configuration
            $table->json('grouping')->nullable(); // JSON structure for grouping configuration
            $table->json('aggregations')->nullable(); // JSON structure for aggregation functions
            $table->string('chart_type')->nullable(); // bar, line, pie, etc.
            $table->json('chart_config')->nullable(); // JSON structure for chart configuration
            $table->boolean('is_shared')->default(false); // Whether template is shared across hotels
            $table->boolean('is_system')->default(false); // Whether it's a system template
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index(['owner_id', 'module']);
            $table->index(['hotel_id', 'module']);
        });

        Schema::create('custom_saved_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('owners')->onDelete('cascade');
            $table->foreignId('hotel_id')->nullable()->constrained('hotels')->onDelete('cascade');
            $table->foreignId('template_id')->nullable()->constrained('custom_report_templates')->onDelete('set null');
            $table->string('name');
            $table->string('description')->nullable();
            $table->string('module');
            $table->json('filters'); // Applied filters at time of generation
            $table->json('data'); // The actual report data (could be large)
            $table->json('metadata'); // Metadata about the report (row count, date range, etc.)
            $table->string('format')->default('json'); // json, csv, pdf, excel
            $table->string('file_path')->nullable(); // Path to exported file if saved
            $table->integer('record_count')->default(0);
            $table->timestamp('generated_at')->useCurrent();
            $table->timestamps();
            
            $table->index(['owner_id', 'module', 'generated_at']);
            $table->index(['hotel_id', 'module']);
        });

        Schema::create('report_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('owners')->onDelete('cascade');
            $table->foreignId('hotel_id')->nullable()->constrained('hotels')->onDelete('cascade');
            $table->foreignId('template_id')->constrained('custom_report_templates')->onDelete('cascade');
            $table->string('name');
            $table->string('frequency'); // daily, weekly, monthly, quarterly, yearly
            $table->json('schedule_config'); // JSON with day of week, time, etc.
            $table->json('recipients'); // JSON array of email recipients
            $table->string('format'); // pdf, excel, csv
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_run_at')->nullable();
            $table->timestamp('next_run_at')->nullable();
            $table->timestamps();
            
            $table->index(['owner_id', 'is_active', 'next_run_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('report_schedules');
        Schema::dropIfExists('custom_saved_reports');
        Schema::dropIfExists('custom_report_templates');
    }
};