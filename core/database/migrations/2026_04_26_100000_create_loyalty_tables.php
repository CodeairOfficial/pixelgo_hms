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
        if (!Schema::hasTable('loyalty_rewards')) {
            Schema::create('loyalty_rewards', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->text('description')->nullable();
                $table->integer('points_required')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('loyalty_redemptions')) {
            Schema::create('loyalty_redemptions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('reward_id')->constrained('loyalty_rewards')->onDelete('cascade');
                $table->integer('points_used');
                $table->integer('quantity')->default(1);
                $table->string('status')->default('pending'); // pending, fulfilled, cancelled
                $table->timestamp('redeemed_at');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('loyalty_point_histories')) {
            Schema::create('loyalty_point_histories', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->integer('points');
                $table->string('type'); // earned, redeemed, expired
                $table->string('description');
                $table->timestamp('expires_at')->nullable();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (!Schema::hasColumn('users', 'loyalty_points')) {
                    $table->integer('loyalty_points')->default(0);
                }
                if (!Schema::hasColumn('users', 'available_loyalty_points')) {
                    $table->integer('available_loyalty_points')->default(0);
                }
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
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (Schema::hasColumn('users', 'loyalty_points')) {
                    $table->dropColumn('loyalty_points');
                }
                if (Schema::hasColumn('users', 'available_loyalty_points')) {
                    $table->dropColumn('available_loyalty_points');
                }
            });
        }
        Schema::dropIfExists('loyalty_point_histories');
        Schema::dropIfExists('loyalty_redemptions');
        Schema::dropIfExists('loyalty_rewards');
    }
};
