<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Group 4: reset-code tokens are stored hashed (bcrypt, 60 chars), but
 * both reset tables defined token as varchar(40), so the hash was
 * truncated on write and Hash::check then threw "This password does not
 * use the Bcrypt algorithm". Widen both token columns to varchar(255).
 * Raw ALTER (no doctrine/dbal dependency, matching this codebase's
 * existing raw-ALTER style in the Roles controllers).
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE `owner_password_resets` MODIFY `token` VARCHAR(255) NULL");
        DB::statement("ALTER TABLE `password_resets` MODIFY `token` VARCHAR(255) NULL");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE `owner_password_resets` MODIFY `token` VARCHAR(40) NULL");
        DB::statement("ALTER TABLE `password_resets` MODIFY `token` VARCHAR(40) NULL");
    }
};
