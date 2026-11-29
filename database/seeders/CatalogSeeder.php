<?php

namespace Database\Seeders;

use Illuminate\Console\Command;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use RuntimeException;

/**
 * Il catalogo completo, dai file JSON di database/data.
 * Usa lo stesso comando che aggiorna l'archivio, così i dati di sviluppo e quelli reali hanno un'unica fonte.
 */
class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $exitCode = Artisan::call('ferrary:import');
        $output = trim(Artisan::output());

        // Un dato sbagliato nei file deve fermare il seeding, non passare in silenzio
        if ($exitCode !== Command::SUCCESS) {
            throw new RuntimeException("Importazione del catalogo non riuscita: {$output}");
        }

        $this->command?->info($output);
    }
}
