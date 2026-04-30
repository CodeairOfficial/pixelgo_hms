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
