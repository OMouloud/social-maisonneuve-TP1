<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\TownSeeder;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            TownSeeder::class,
        ]);

        // \App\Models\User::factory(10)->create();
    }
}
