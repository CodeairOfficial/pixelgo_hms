<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

/**
 * Drop orphan tables per ADR-001 / ADR-002 / ADR-005.
 *
 * These tables had no controllers, no UI, and no inbound traffic. Restore from
 * git history if a future product initiative needs the schema.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('voice_command_logs');
        Schema::dropIfExists('iot_devices');
        Schema::dropIfExists('system_alerts');
    }

    public function down(): void
    {
        // Intentional no-op. Restore via the original create migrations from git history
        // if these features are ever reintroduced — re-creating empty stubs here would
        // mislead a developer into thinking the tables are part of the live schema.
    }
};
