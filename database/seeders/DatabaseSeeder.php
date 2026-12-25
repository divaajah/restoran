<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UnitUsahaSeeder::class,
            UserSeeder::class,
            UserProfileSeeder::class,
            KategoriSeeder::class,
            MasterDataSeeder::class,
            MenuSeeder::class,
        ]);
    }
}
