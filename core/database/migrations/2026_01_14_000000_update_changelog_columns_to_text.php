<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Using raw SQL to avoid dependency on doctrine/dbal
        DB::statement('ALTER TABLE changelogs MODIFY features_added LONGTEXT NULL');
        DB::statement('ALTER TABLE changelogs MODIFY features_fixed LONGTEXT NULL');
        DB::statement('ALTER TABLE changelogs MODIFY features_improved LONGTEXT NULL');
        DB::statement('ALTER TABLE changelogs MODIFY technical_details LONGTEXT NULL');
        DB::statement('ALTER TABLE changelogs MODIFY impact_details LONGTEXT NULL');
    }

    public function down()
    {
        // Revert to JSON - Note: Data might be lost or invalid if it's not valid JSON
        // We can't easily revert HTML to JSON structure without parsing, so we just set type back
        // But since we want to keep rich text, we probably shouldn't revert in practice.
        // For strict reversibility:
        // DB::statement('ALTER TABLE changelogs MODIFY features_added JSON NULL');
        // ...
    }
};
