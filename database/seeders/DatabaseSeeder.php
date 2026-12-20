<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Landlords create their own accounts by registering. The demo landlords are for trying the app.
     */
    public function run(): void
    {
        $this->call(DemoSeeder::class);
    }
}
