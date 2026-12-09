<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use WahyuPuji\ThemeAdmin\Database\Seeders\ThemeAdminSeeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(ThemeAdminSeeder::class);
    }
}
