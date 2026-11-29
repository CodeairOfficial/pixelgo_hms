<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Add `is_featured` to `room_types`.
 *
 * No migration in the repo ever added it, yet both RoomType
 * controllers write it ($roomType->is_featured = ... ? 1 : 0), the
 * RoomType model scopes on it (Status::ROOM_TYPE_FEATURED = 1), and
 * SiteController::index orders the homepage calculator query by it —
 * so the home page 500s on a fresh install without this column.
 * Guarded: if live already has it (unrecorded live-only change), this
 * is a no-op.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('room_types') || Schema::hasColumn('room_types', 'is_featured')) {
            return;
        }

        Schema::table('room_types', function (Blueprint $table) {
            $table->tinyInteger('is_featured')->default(0)->after('status');
        });
    }

    public function down(): void
    {
        if (Schema::hasTable('room_types') && Schema::hasColumn('room_types', 'is_featured')) {
            Schema::table('room_types', function (Blueprint $table) {
                $table->dropColumn('is_featured');
            });
        }
    }
};
