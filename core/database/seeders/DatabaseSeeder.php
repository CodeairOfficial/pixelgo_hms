<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            ChangelogSeeder::class,
            RestaurantMenuSeeder::class,
            PrivacyPolicySeeder::class,
            FrontendPagesSeeder::class,
        ]);
    }
}