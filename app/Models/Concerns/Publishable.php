<?php

namespace App\Models\Concerns;

use App\Enums\PublicationStatus;
use Illuminate\Database\Eloquent\Builder;

/**
 * Gestisce la pubblicazione dei model con la colonna published_at.
 * - published_at NULL      → bozza, mai visibile al pubblico
 * - published_at nel passato → pubblicato
 * - published_at nel futuro  → pubblicazione programmata: diventa visibile da sola a quella data
 */
trait Publishable
{
    /**
     * Solo i record già pubblicati: bozze e pubblicazioni programmate restano fuori.
     * La colonna è qualificata con la tabella ("car_models.published_at"), così resta univoca anche nelle join.
     *
     * @param  Builder<static>  $query
     */
    public function scopePublished(Builder $query): void
    {
        // Il confronto con now() esclude già i NULL, cioè le bozze
        $query->where($this->qualifyColumn('published_at'), '<=', now());
    }

    /**
     * Lo stesso controllo, su un singolo record già caricato.
     */
    public function isPublished(): bool
    {
        return $this->published_at !== null && $this->published_at->isPast();
    }

    /**
     * Stato di pubblicazione, per le etichette dell'admin.
     */
    public function publicationStatus(): PublicationStatus
    {
        if ($this->published_at === null) {
            return PublicationStatus::Draft;
        }

        return $this->published_at->isFuture()
            ? PublicationStatus::Scheduled
            : PublicationStatus::Published;
    }

    /**
     * Filtra per stato di pubblicazione.
     *
     * @param  Builder<static>  $query
     */
    public function scopeStatus(Builder $query, PublicationStatus $status): void
    {
        $column = $this->qualifyColumn('published_at');

        match ($status) {
            PublicationStatus::Draft => $query->whereNull($column),
            PublicationStatus::Scheduled => $query->where($column, '>', now()),
            PublicationStatus::Published => $query->where($column, '<=', now()),
        };
    }
}
