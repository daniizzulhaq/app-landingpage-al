<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DemoProfileSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(NavalContentSeeder::class);
    }
}
