<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('digital_keys')) {
            Schema::create('digital_keys', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->onDelete('cascade');
            $table->foreignId('room_id')->constrained('rooms')->onDelete('cascade');
            $table->unsignedBigInteger('guest_id');
            // Foreign key constraint temporarily removed due to migration issue
            // $table->foreignId('guest_id')->constrained('guests')->onDelete('cascade');
            $table->string('key_type')->default('qr'); // qr, nfc, pin, mobile
            $table->string('key_value')->nullable(); // QR code data, NFC tag ID, PIN code
            $table->string('key_hash')->unique(); // Hashed key for security
            $table->timestamp('valid_from')->nullable();
            $table->timestamp('valid_until')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_used')->default(false);
            $table->timestamp('used_at')->nullable();
            $table->integer('usage_count')->default(0);
            $table->json('access_logs')->nullable(); // JSON array of access attempts
            $table->json('metadata')->nullable(); // Additional metadata
            $table->timestamps();
            $table->softDeletes();

            // Indexes for performance
            $table->index(['booking_id', 'room_id']);
            $table->index(['key_hash', 'is_active']);
            $table->index(['valid_until', 'is_active']);
            $table->index(['guest_id', 'is_active']);
            });
        }

        if (!Schema::hasTable('digital_key_access_logs')) {
            Schema::create('digital_key_access_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('digital_key_id')->constrained('digital_keys')->onDelete('cascade');
            $table->foreignId('booking_id')->constrained('bookings')->onDelete('cascade');
            $table->foreignId('room_id')->constrained('rooms')->onDelete('cascade');
            $table->unsignedBigInteger('guest_id');
            // Foreign key constraint temporarily removed due to migration issue
            // $table->foreignId('guest_id')->constrained('guests')->onDelete('cascade');
            $table->string('access_method')->nullable(); // qr_scan, nfc_tap, pin_entry, mobile_app
            $table->string('device_id')->nullable(); // Mobile device identifier
            $table->string('device_type')->nullable(); // android, ios, web
            $table->ipAddress('ip_address')->nullable();
            $table->string('location')->nullable(); // GPS coordinates or location name
            $table->boolean('access_granted')->default(false);
            $table->string('failure_reason')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            // Indexes for performance
            $table->index(['digital_key_id', 'access_granted']);
            $table->index(['guest_id', 'created_at']);
            $table->index(['room_id', 'created_at']);
            $table->index(['created_at']);
            });
        }

        if (!Schema::hasTable('mobile_checkin_checkout_logs')) {
            Schema::create('mobile_checkin_checkout_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->onDelete('cascade');
            $table->unsignedBigInteger('guest_id');
            // Foreign key constraint temporarily removed due to migration issue
            // $table->foreignId('guest_id')->constrained('guests')->onDelete('cascade');
            $table->foreignId('room_id')->constrained('rooms')->onDelete('cascade');
            $table->string('action'); // checkin, checkout, early_checkin, late_checkout
            $table->timestamp('action_time');
            $table->string('method')->default('mobile_app'); // mobile_app, web, front_desk
            $table->string('device_id')->nullable();
            $table->string('device_type')->nullable();
            $table->ipAddress('ip_address')->nullable();
            $table->string('location')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            // Indexes for performance
            $table->index(['booking_id', 'action']);
            $table->index(['guest_id', 'action_time']);
            $table->index(['room_id', 'action_time']);
            });
        }

        Schema::create('in_app_chat_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sender_id')->nullable();
            $table->string('sender_type')->nullable(); // guest, staff, admin, system
            $table->foreignId('receiver_id')->nullable();
            $table->string('receiver_type')->nullable(); // guest, staff, admin, room, department
            $table->string('chat_type')->default('direct'); // direct, group, room, department, support
            $table->string('message_type')->default('text'); // text, image, file, location, system
            $table->text('message');
            $table->json('attachments')->nullable(); // JSON array of file paths
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->boolean('is_delivered')->default(false);
            $table->timestamp('delivered_at')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Indexes for performance
            $table->index(['sender_id', 'sender_type', 'created_at']);
            $table->index(['receiver_id', 'receiver_type', 'created_at']);
            $table->index(['chat_type', 'created_at']);
            $table->index(['is_read', 'created_at']);
        });

        Schema::create('voice_command_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable();
            $table->string('user_type')->nullable(); // guest, staff
            $table->string('command_text');
            $table->string('recognized_text');
            $table->string('action_taken')->nullable();
            $table->boolean('success')->default(false);
            $table->string('failure_reason')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            // Indexes for performance
            $table->index(['user_id', 'user_type', 'created_at']);
            $table->index(['success', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('voice_command_logs');
        Schema::dropIfExists('in_app_chat_messages');
        Schema::dropIfExists('mobile_checkin_checkout_logs');
        Schema::dropIfExists('digital_key_access_logs');
        Schema::dropIfExists('digital_keys');
    }
};