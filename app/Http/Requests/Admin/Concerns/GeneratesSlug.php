<?php

namespace App\Http\Requests\Admin\Concerns;

use Illuminate\Support\Str;

/**
 * Ricava lo slug dai campi indicati quando la richiesta non ne contiene uno.
 * Va chiamato da prepareForValidation(): lo slug generato passa dalle stesse regole di uno scritto a mano.
 */
trait GeneratesSlug
{
    /**
     * Unisce i campi con uno spazio e ne ricava lo slug.
     * Se uno dei campi manca o non è un testo, non genera nulla e lascia l'errore alla validazione.
     */
    protected function generateSlugFrom(string ...$fields): void
    {
        $parts = collect($fields)->map(fn (string $field) => $this->input($field));

        if (filled($this->input('slug')) || $parts->contains(fn (mixed $part) => ! is_string($part) || blank($part))) {
            return;
        }

        $this->merge(['slug' => Str::slug($parts->implode(' '))]);
    }
}
