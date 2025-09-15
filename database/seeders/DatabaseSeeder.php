<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Chame aqui seus seeders personalizados
        $this->call([
            DadosSeeder::class,
            // OutrosSeeders::class,
        ]);
    }
}