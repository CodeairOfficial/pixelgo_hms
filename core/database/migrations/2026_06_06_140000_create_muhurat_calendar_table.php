<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Sprint 2.2 — Muhurat calendar.
 *
 * Indian banquet + resort pricing relies on ~30 panchang-defined premium
 * dates per year (Akshaya Tritiya, Tulsi Vivah, Devuthani Ekadashi, etc.)
 * that carry 1.5×–2× tariff. This table holds those dates so the pricing
 * engine can stack a multiplier on top of any existing rule.
 *
 * Scope: rows are global (admin-uploaded annual list) plus optional per-vendor
 * overrides. owner_id is nullable — null means "applies to all vendors".
 *
 * Each row carries:
 *   - date        : the auspicious date itself
 *   - name        : human label ("Akshaya Tritiya", "Devuthani Ekadashi")
 *   - region      : optional regional flag (e.g. "south", "north", "marathi")
 *                   so a Karnataka vendor doesn't see Punjabi dates if not
 *                   relevant. Null = pan-India.
 *   - multiplier  : tariff multiplier (e.g. 1.5, 1.75, 2.0)
 *   - applies_to  : JSON list of pricable_types — e.g. ["event_venue",
 *                   "resort_package"] — letting admin scope by business mode.
 *                   Empty/null = applies to all modes.
 *   - notes       : free text.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('muhurat_dates')) {
            return;
        }

        Schema::create('muhurat_dates', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('owner_id')->nullable()->index();
            $t->date('date')->index();
            $t->string('name', 191);
            $t->string('region', 64)->nullable()->index();
            $t->decimal('multiplier', 6, 3)->default(1.500);
            $t->json('applies_to')->nullable();
            $t->text('notes')->nullable();
            $t->timestamps();

            $t->unique(['owner_id', 'date', 'name'], 'muhurat_owner_date_name_uniq');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('muhurat_dates');
    }
};
