<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Group 6 (FA-039..042, FA-032, FA-055): the v1 guest notification
     * endpoints, the guest dashboard unread count, and the SendNotification
     * job all read App\Models\Notification — which never existed. Create
     * the table in the exact shape the existing code already expects.
     */
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->string('user_type')->nullable();
            $table->string('type')->nullable();
            $table->string('title');
            $table->text('message');
            $table->text('data')->nullable();
            $table->string('channels')->default('all');
            $table->string('status')->default('pending');
            $table->timestamp('scheduled_for')->nullable();
            $table->string('priority')->default('normal');
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
