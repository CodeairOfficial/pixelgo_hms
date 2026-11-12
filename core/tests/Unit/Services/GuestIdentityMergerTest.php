<?php

namespace Tests\Unit\Services;

use App\Services\GuestIdentityMerger;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * GuestIdentityMerger — the claim-or-create merge is the non-trivial
 * logic of the GuestAccount -> Guest unification, so it gets a test.
 * Runs on sqlite :memory: with minimal tables; never touches the live DB.
 */
class GuestIdentityMergerTest extends TestCase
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
            $table->unsignedBigInteger('hotel_id')->nullable();
            $table->unsignedBigInteger('outlet_id')->nullable();
            $table->string('module_type', 50)->nullable();
            $table->boolean('status')->default(1);
            $table->timestamp('email_verified_at')->nullable();
            $table->timestamps();
        });
        Schema::create('guest_accounts', function ($table) {
            $table->increments('id');
            $table->unsignedBigInteger('owner_id');
            $table->unsignedBigInteger('hotel_id');
            $table->unsignedBigInteger('outlet_id')->nullable();
            $table->string('module_type', 50)->nullable();
            $table->string('firstname');
            $table->string('lastname')->nullable();
            $table->string('email');
            $table->string('phone', 20)->nullable();
            $table->string('password');
            $table->timestamp('email_verified_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('bookings', function ($table) {
            $table->increments('id');
            $table->unsignedBigInteger('guest_id')->nullable();
            $table->unsignedBigInteger('guest_account_id')->nullable();
        });
        Schema::create('guest_wishlist', function ($table) {
            $table->increments('id');
            $table->unsignedBigInteger('guest_account_id')->nullable();
            $table->unsignedBigInteger('guest_id')->nullable();
            $table->unsignedBigInteger('hotel_id');
        });
        Schema::create('guest_preferences', function ($table) {
            $table->increments('id');
            $table->unsignedBigInteger('guest_account_id')->nullable();
            $table->unsignedBigInteger('guest_id')->nullable();
        });
    }

    public function test_claim_fills_empty_password_without_creating_a_row(): void
    {
        $guestId = DB::table('guests')->insertGetId([
            'name' => 'Rajesh Patel', 'email' => 'rajesh@example.com',
            'mobile' => null, 'password' => null, 'hotel_id' => 54, 'status' => 1,
        ]);
        DB::table('guest_accounts')->insert([
            'owner_id' => 29, 'hotel_id' => 54, 'firstname' => 'Rajesh',
            'lastname' => 'Patel', 'email' => 'rajesh@example.com',
            'phone' => '9876500000', 'password' => 'hashed-from-account',
            'is_active' => true,
        ]);

        $counts = (new GuestIdentityMerger())->mergeAll();

        $this->assertSame(1, $counts['claimed']);
        $this->assertSame(0, $counts['created']);
        $this->assertSame(1, DB::table('guests')->count());
        $guest = DB::table('guests')->where('id', $guestId)->first();
        $this->assertSame('hashed-from-account', $guest->password);
        $this->assertSame('9876500000', $guest->mobile);
    }

    public function test_claim_never_overwrites_an_existing_password(): void
    {
        DB::table('guests')->insert([
            'name' => 'Priya Singh', 'email' => 'priya@example.com',
            'mobile' => '1111111111', 'password' => 'existing-hash', 'hotel_id' => 54,
        ]);
        DB::table('guest_accounts')->insert([
            'owner_id' => 29, 'hotel_id' => 54, 'firstname' => 'Priya',
            'lastname' => 'Singh', 'email' => 'priya@example.com',
            'phone' => '2222222222', 'password' => 'account-hash',
            'is_active' => true,
        ]);

        (new GuestIdentityMerger())->mergeAll();

        $guest = DB::table('guests')->where('email', 'priya@example.com')->first();
        $this->assertSame('existing-hash', $guest->password);
        $this->assertSame('1111111111', $guest->mobile);
    }

    public function test_create_inserts_a_new_guest_row_from_the_account(): void
    {
        DB::table('guest_accounts')->insert([
            'owner_id' => 1, 'hotel_id' => 1, 'firstname' => 'Test',
            'lastname' => 'User', 'email' => 'testuser@example.com',
            'phone' => '9999999999', 'password' => 'account-hash',
            'is_active' => true,
        ]);

        $counts = (new GuestIdentityMerger())->mergeAll();

        $this->assertSame(1, $counts['created']);
        $guest = DB::table('guests')->where('email', 'testuser@example.com')->first();
        $this->assertNotNull($guest);
        $this->assertSame('Test User', $guest->name);
        $this->assertSame('account-hash', $guest->password);
        $this->assertSame('9999999999', $guest->mobile);
        $this->assertSame(1, (int) $guest->hotel_id);
        $this->assertSame(1, (int) $guest->status);
    }

    public function test_merge_is_idempotent(): void
    {
        DB::table('guest_accounts')->insert([
            'owner_id' => 1, 'hotel_id' => 1, 'firstname' => 'Test',
            'lastname' => 'User', 'email' => 'idem@example.com',
            'phone' => null, 'password' => 'account-hash', 'is_active' => true,
        ]);

        $merger = new GuestIdentityMerger();
        $first = $merger->mergeAll();
        $second = $merger->mergeAll();

        $this->assertSame(1, $first['created']);
        $this->assertSame(0, $second['created']);
        $this->assertSame(1, $second['claimed']);
        $this->assertSame(1, DB::table('guests')->where('email', 'idem@example.com')->count());
    }

    public function test_trashed_accounts_are_skipped(): void
    {
        DB::table('guest_accounts')->insert([
            'owner_id' => 1, 'hotel_id' => 1, 'firstname' => 'Gone',
            'lastname' => 'Guest', 'email' => 'gone@example.com',
            'phone' => null, 'password' => 'hash', 'is_active' => true,
            'deleted_at' => now(),
        ]);

        $counts = (new GuestIdentityMerger())->mergeAll();

        $this->assertSame(1, $counts['skipped_trashed']);
        $this->assertSame(0, DB::table('guests')->count());
    }

    public function test_bookings_repoint_and_conflicts_are_left_alone(): void
    {
        $accountId = DB::table('guest_accounts')->insertGetId([
            'owner_id' => 1, 'hotel_id' => 1, 'firstname' => 'Book',
            'lastname' => 'Er', 'email' => 'booker@example.com',
            'phone' => null, 'password' => 'hash', 'is_active' => true,
        ]);
        $otherGuestId = DB::table('guests')->insertGetId([
            'name' => 'Other', 'email' => 'other@example.com', 'hotel_id' => 1,
        ]);
        $freeBooking = DB::table('bookings')->insertGetId([
            'guest_id' => null, 'guest_account_id' => $accountId,
        ]);
        $ownedBooking = DB::table('bookings')->insertGetId([
            'guest_id' => $otherGuestId, 'guest_account_id' => $accountId,
        ]);

        $counts = (new GuestIdentityMerger())->mergeAll();

        $this->assertSame(1, $counts['bookings_repointed']);
        $this->assertSame(1, $counts['bookings_conflicted']);
        $free = DB::table('bookings')->where('id', $freeBooking)->first();
        $this->assertNotNull($free->guest_id);
        $this->assertNull($free->guest_account_id);
        $owned = DB::table('bookings')->where('id', $ownedBooking)->first();
        $this->assertSame($otherGuestId, (int) $owned->guest_id);
        $this->assertSame($accountId, (int) $owned->guest_account_id);
    }
}
