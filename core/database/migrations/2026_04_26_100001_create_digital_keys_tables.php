<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('digital_keys')) {
            Schema::create('digital_keys', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('booking_id')->constrained('bookings')->onDelete('cascade');
                $table->foreignId('booked_room_id')->nullable()->constrained('booked_rooms')->onDelete('cascade');
                $table->string('key_code');
                $table->string('status')->default('inactive'); // active, inactive, expired
                $table->timestamp('activated_at')->nullable();
                $table->timestamp('expires_at')->nullable();
                $table->timestamps();
            });
        } else {
            // The first create (2026_04_21_151800) already built the table
            // with a different (guest/key_hash) schema, but the DigitalKey
            // model uses this schema (user_id, key_code, status,
            // activated_at, expires_at). Add only the missing columns.
            Schema::table('digital_keys', function (Blueprint $table) {
                if (!Schema::hasColumn('digital_keys', 'user_id')) {
                    $table->unsignedBigInteger('user_id')->nullable()->after('id');
                    $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
                }
                if (!Schema::hasColumn('digital_keys', 'booked_room_id')) {
                    $table->unsignedBigInteger('booked_room_id')->nullable()->after('booking_id');
                    $table->foreign('booked_room_id')->references('id')->on('booked_rooms')->onDelete('cascade');
                }
                if (!Schema::hasColumn('digital_keys', 'key_code')) {
                    $table->string('key_code')->nullable()->after('booked_room_id');
                }
                if (!Schema::hasColumn('digital_keys', 'status')) {
                    $table->string('status')->default('inactive')->after('key_code');
                }
                if (!Schema::hasColumn('digital_keys', 'activated_at')) {
                    $table->timestamp('activated_at')->nullable()->after('status');
                }
                if (!Schema::hasColumn('digital_keys', 'expires_at')) {
                    $table->timestamp('expires_at')->nullable()->after('activated_at');
                }
            });
        }

        if (!Schema::hasTable('digital_key_shares')) {
            Schema::create('digital_key_shares', function (Blueprint $table) {
                $table->id();
                $table->foreignId('digital_key_id')->constrained('digital_keys')->onDelete('cascade');
                $table->foreignId('shared_by')->constrained('users')->onDelete('cascade');
                $table->string('shared_with_email');
                $table->string('permission_level')->default('view'); // view, use, manage
                $table->timestamp('shared_at')->nullable();
                $table->timestamp('expires_at')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('digital_key_shares');
        Schema::dropIfExists('digital_keys');
    }
};
