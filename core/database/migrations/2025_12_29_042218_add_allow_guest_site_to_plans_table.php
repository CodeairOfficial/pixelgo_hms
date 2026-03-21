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
        Schema::table('plans', function (Blueprint $table) {
            if (!Schema::hasColumn('plans', 'allow_guest_site')) {
                if (Schema::hasColumn('plans', 'allow_custom_domain')) {
                    $table->boolean('allow_guest_site')->default(false)->after('allow_custom_domain');
                } else {
                    $table->boolean('allow_guest_site')->default(false);
                }
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('plans', function (Blueprint $table) {
            if (Schema::hasColumn('plans', 'allow_guest_site')) {
                $table->dropColumn('allow_guest_site');
            }
        });
    }
};
