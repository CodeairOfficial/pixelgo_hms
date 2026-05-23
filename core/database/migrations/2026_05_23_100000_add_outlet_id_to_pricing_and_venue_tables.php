<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Phase L0: add outlet_id to pricing tables + event_venues.
 *
 * Closes a multi-outlet correctness gap: currently per-outlet pricing/discount/
 * corporate-rate/venue config falls back to owner-scope, which leaks rules
 * across outlets of the same vendor. After this migration each pricing row is
 * scoped to a specific outlet.
 *
 * Backfill strategy: for each affected row, locate the owner's default outlet
 * (business_outlets where is_default = 1, module matches the table's domain,
 * preferring a hotel-module outlet for pricing tables and banquet for
 * event_venues). If no default exists we leave outlet_id NULL — the next
 * migration that adds the NOT-NULL constraint will surface that gap and the
 * owner will need to create at least one outlet before running it.
 *
 * Foreign keys are added here (not deferred to a separate migration) because
 * the data is internal pricing config — there is no legacy referential debt
 * the way restaurant orders had at v3.3.0 cutover.
 */
return new class extends Migration {
    public function up(): void
    {
        $tables = [
            // pricing tables — prefer hotel-module outlet when backfilling
            ['seasonal_pricing_rules', 'hotel'],
            ['demand_pricing_rules',   'hotel'],
            ['discount_rules',         'hotel'],
            ['corporate_rates',        'hotel'],
            // venue table — banquet outlet
            ['event_venues',           'banquet'],
        ];

        foreach ($tables as [$tableName, $preferredModule]) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }

            if (!Schema::hasColumn($tableName, 'outlet_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->unsignedBigInteger('outlet_id')->nullable()->after('owner_id');
                    $table->index(['owner_id', 'outlet_id'], $this->indexName($table->getTable(), 'owner_outlet'));
                });
            }

            $this->backfillOutletId($tableName, $preferredModule);
        }

        // FK constraints — added after backfill so existing rows are valid.
        // outlet_id stays nullable because some owners on v3.3.0 may not have
        // created any outlets yet; we cascade on delete because pricing config
        // tied to a deleted outlet has no meaning.
        foreach ($tables as [$tableName]) {
            if (!Schema::hasTable($tableName) || !Schema::hasColumn($tableName, 'outlet_id')) {
                continue;
            }
            if ($this->hasForeignKey($tableName, 'outlet_id')) {
                continue;
            }
            try {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->foreign('outlet_id')
                        ->references('id')->on('business_outlets')
                        ->onDelete('set null')
                        ->onUpdate('cascade');
                });
            } catch (\Throwable $e) {
                // Some MariaDB configurations refuse FK creation when there are
                // orphan rows. We log via stderr and continue — the next
                // deploy can re-attempt after the data is cleaned up.
                fwrite(STDERR, "Could not add outlet_id FK on {$tableName}: " . $e->getMessage() . "\n");
            }
        }
    }

    public function down(): void
    {
        $tables = [
            'seasonal_pricing_rules',
            'demand_pricing_rules',
            'discount_rules',
            'corporate_rates',
            'event_venues',
        ];

        foreach ($tables as $tableName) {
            if (!Schema::hasTable($tableName) || !Schema::hasColumn($tableName, 'outlet_id')) {
                continue;
            }
            // Drop FK first
            if ($this->hasForeignKey($tableName, 'outlet_id')) {
                try {
                    Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                        $table->dropForeign($this->fkName($tableName, 'outlet_id'));
                    });
                } catch (\Throwable $e) {
                    // ignore
                }
            }
            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                try {
                    $table->dropIndex($this->indexName($tableName, 'owner_outlet'));
                } catch (\Throwable $e) {
                    // ignore
                }
                $table->dropColumn('outlet_id');
            });
        }
    }

    private function backfillOutletId(string $tableName, string $preferredModule): void
    {
        if (!Schema::hasTable('business_outlets')) {
            return;
        }

        // For each distinct owner referenced in the target table, find their
        // preferred default outlet and update all rows that have outlet_id null.
        $ownerIds = DB::table($tableName)
            ->whereNull('outlet_id')
            ->distinct()
            ->pluck('owner_id')
            ->filter()
            ->values();

        foreach ($ownerIds as $ownerId) {
            $outletId = DB::table('business_outlets')
                ->where('owner_id', $ownerId)
                ->where('is_active', 1)
                ->where('module', $preferredModule)
                ->orderByDesc('is_default')
                ->orderBy('id')
                ->value('id');

            if (!$outletId) {
                $outletId = DB::table('business_outlets')
                    ->where('owner_id', $ownerId)
                    ->where('is_active', 1)
                    ->orderByDesc('is_default')
                    ->orderBy('id')
                    ->value('id');
            }

            if ($outletId) {
                DB::table($tableName)
                    ->where('owner_id', $ownerId)
                    ->whereNull('outlet_id')
                    ->update(['outlet_id' => $outletId]);
            }
        }
    }

    private function hasForeignKey(string $tableName, string $column): bool
    {
        try {
            $rows = DB::select(
                "SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE \n"
                . "WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ? AND REFERENCED_TABLE_NAME IS NOT NULL",
                [$tableName, $column]
            );
            return !empty($rows);
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function fkName(string $tableName, string $column): string
    {
        return "{$tableName}_{$column}_foreign";
    }

    private function indexName(string $tableName, string $suffix): string
    {
        // MySQL identifier max 64. Truncate the table name if needed.
        $name = "{$tableName}_{$suffix}_idx";
        return strlen($name) > 64 ? substr($name, 0, 64) : $name;
    }
};
