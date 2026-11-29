<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * §28: support reports are repointed to the owner. The old
     * requestReport/reportSubmit posted every bug/feature report to
     * the script vendor's server; now reports are stored locally in
     * support_requests and emailed to the owner, and the admin
     * reports page lists the local rows. The panel copy is the
     * record; a failed email is logged, never fatal.
     */
    public function up(): void
    {
        if (!Schema::hasTable('support_requests')) {
            Schema::create('support_requests', function (Blueprint $table) {
                $table->id();
                $table->string('type');
                $table->text('message');
                $table->string('status')->default('pending');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('support_requests');
    }
};
