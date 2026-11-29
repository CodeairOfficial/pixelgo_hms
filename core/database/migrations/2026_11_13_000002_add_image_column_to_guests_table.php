<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * guests.image gap (§25): both profile-update flows validate and
     * store an `image` upload via fileUploader() — vendor-site
     * GuestDashboardController::updateProfile and main-domain
     * Guest\DashboardController::profileUpdate — and both profile
     * blades render getFilePath('userProfile') . '/' . $guest->image.
     * But the guests table never had an `image` column (the legacy
     * guest_accounts table had profile_image; Guest never got one),
     * so every profile-image save 500d on Unknown column 'image'.
     * Adds the nullable string column; down() drops it.
     *
     * No accessor is added: fileUploader() returns a bare filename
     * and both blades build the path themselves, exactly like the
     * id_proof_* columns (which store full paths and DO use
     * asset() accessors). An accessor here would double the path.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('guests', 'image')) {
            Schema::table('guests', function (Blueprint $table) {
                $table->string('image')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('guests', 'image')) {
            Schema::table('guests', function (Blueprint $table) {
                $table->dropColumn('image');
            });
        }
    }
};
