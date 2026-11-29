<?php

namespace App\Models\Concerns;

/**
 * Sostituzione completa di un record: ciò che la richiesta non contiene viene svuotato,
 * invece di conservare il valore precedente come farebbe un normale fill().
 */
trait ReplacesAttributes
{
    /**
     * Assegna i valori ricevuti e porta a null ogni altra colonna assegnabile,
     * tranne quelle in $untouched: chiavi esterne e traduzioni gestite a parte.
     *
     * @param  array<string, mixed>  $values
     * @param  list<string>  $untouched
     */
    public function fillReplacing(array $values, array $untouched = []): static
    {
        $cleared = array_diff($this->getFillable(), $untouched, array_keys($values));

        return $this->fill([...array_fill_keys($cleared, null), ...$values]);
    }
}
