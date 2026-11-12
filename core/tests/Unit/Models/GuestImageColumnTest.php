<?php

namespace Tests\Unit\Models;

use App\Models\Guest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * guests.image column (§25): the profile-image upload path 500d
 * because the column did not exist. This test runs the real
 * migration file against a minimal in-memory guests table and
 * proves up() adds the column, a Guest round-trips an image
 * filename through it, and down() removes it again.
 */
class GuestImageColumnTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config(['database.default' => 'sqlite']);
        config(['database.connections.sqlite.database' => ':memory:']);
        DB::purge('sqlite');

        Schema::create('guests', function ($table) {
            $table->increments('id');
            $table->string('name', 100)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('mobile', 20)->nullable();
            $table->string('password')->nullable();
            $table->string('address')->nullable();
            $table->unsignedBigInteger('hotel_id')->nullable();
            $table->boolean('status')->default(1);
            $table->timestamps();
        });
    }

    public function test_migration_adds_and_removes_image_column(): void
    {
        $migration = require base_path('database/migrations/2026_11_13_000002_add_image_column_to_guests_table.php');

        $this->assertFalse(Schema::hasColumn('guests', 'image'));

        $migration->up();
        $this->assertTrue(Schema::hasColumn('guests', 'image'));

        // Idempotent: a second up() is a no-op, not an error.
        $migration->up();
        $this->assertTrue(Schema::hasColumn('guests', 'image'));

        $guest = Guest::create([
            'name' => 'Image Test',
            'email' => 'image-test@pixelgo.local',
            'mobile' => '9999999999',
            'image' => 'profile123.jpg',
        ]);
        $this->assertSame('profile123.jpg', $guest->fresh()->image);

        $migration->down();
        $this->assertFalse(Schema::hasColumn('guests', 'image'));
    }

    public function test_image_is_fillable(): void
    {
        $this->assertContains('image', (new Guest)->getFillable());
    }
}
