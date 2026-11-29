<?php

namespace App\Models\Concerns;

use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

/**
 * Registra nel log "catalogo" ogni modifica ai model che usano questo trait,
 * attribuendola all'utente collegato in quel momento.
 */
trait LogsCatalogActivity
{
    use LogsActivity;

    /**
     * Tutte le colonne tranne i timestamp, che cambierebbero a ogni salvataggio.
     * Di una modifica si salvano solo i campi cambiati, con il valore prima e dopo;
     * un salvataggio senza cambiamenti non lascia traccia.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logExcept(['created_at', 'updated_at'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->useLogName('catalogo');
    }
}
