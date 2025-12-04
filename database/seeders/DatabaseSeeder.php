<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Panggil semua seeder
        $this->call([
            UsersSeeder::class,
            RumahSakitSeeder::class,
            PasienSeeder::class,
        ]);
    }
}
