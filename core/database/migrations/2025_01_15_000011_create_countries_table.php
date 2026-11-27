<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fresh-install base table for `countries`.
 *
 * No migration in the repo ever created or referenced this table, yet
 * City belongsTo Country, the admin City form validates
 * country_id exists:countries,id, and AdminController joins countries.
 * Columns are taken from Admin/CountryController (name, code, dial_code)
 * plus the `status` column the GlobalStatus trait uses.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('countries')) {
            return;
        }

        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code', 3);
            $table->string('dial_code', 10);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('countries');
    }
};
