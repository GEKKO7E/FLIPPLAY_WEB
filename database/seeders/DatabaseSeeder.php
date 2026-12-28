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
        $this->call([
            MediaSeeder::class,
            CreatorSeeder::class, // [Modul 5] Seeder akun role 'creator' untuk Creator Studio
        ]);
    }
}
