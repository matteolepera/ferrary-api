<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * L'utente master, le famiglie e il catalogo completo; le famiglie vanno prima, perché ogni modello ne cita una.
     */
    public function run(): void
    {
        $this->call([
            MasterUserSeeder::class,
            CategorySeeder::class,
            CatalogSeeder::class,
        ]);
    }
}
