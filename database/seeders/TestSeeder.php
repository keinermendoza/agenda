<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\ReservaStatusSeeder;
use Database\Seeders\ClienteSeeder;

class TestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([
            ReservaStatusSeeder::class,
            ClienteSeeder::class,
        ]);
    }
}
