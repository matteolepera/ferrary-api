<?php

namespace App\Support;

use App\Models\CarModel;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

/**
 * La ricerca per nome dell'archivio, tollerante come la scriverebbe una persona:
 * "sf 90", "SF-90" e "Ferrari SF90" trovano tutte la SF90. Quando non trova niente,
 * sa proporre il nome più vicino: "testarosa" porta alla Testarossa.
 */
class ModelNameSearch
{
    /** I segni che nei nomi si scrivono in tanti modi: "F12tdf" e "F12 TDF", "365 GTB/4" e "365 GTB4" */
    private const SEPARATORS = [' ', '-', '/', '.'];

    /**
     * Il testo ridotto all'essenziale: minuscolo, senza accenti né separatori,
     * e senza "Ferrari" davanti, perché nei nomi del catalogo il marchio non c'è.
     */
    public static function compact(string $text): string
    {
        $text = Str::lower(Str::ascii(trim($text)));
        $text = preg_replace('/^ferrari\s+/', '', $text) ?? $text;

        return str_replace(self::SEPARATORS, '', $text);
    }

    /**
     * La stessa riduzione fatta dal database su una colonna. Maiuscole e accenti
     * li ignora già la collation, quindi qui bastano i separatori.
     */
    public static function compactColumn(string $column): string
    {
        return array_reduce(
            self::SEPARATORS,
            fn (string $sql, string $separator) => "REPLACE({$sql}, '{$separator}', '')",
            $column,
        );
    }

    /**
     * Il nome visibile più vicino a quello cercato, o null se nessuno lo è abbastanza.
     * Solo tra i modelli che passano gli altri filtri: un suggerimento che porta di nuovo
     * a zero risultati non aiuta. La tolleranza cresce con la lunghezza: un errore ogni quattro lettere.
     *
     * @param  array<string, mixed>  $filters
     */
    public static function suggestionFor(string $search, array $filters = []): ?string
    {
        $wanted = self::compact($search);

        // Con meno di tre lettere qualsiasi nome sarebbe "vicino"
        if (strlen($wanted) < 3) {
            return null;
        }

        $closest = null;
        $closestDistance = PHP_INT_MAX;

        foreach (self::visibleNames($filters) as $name) {
            $candidate = self::compact($name);
            // Anche contro l'inizio del nome, con una lettera in più o in meno:
            // chi scrive "laferar" sta ancora digitando "LaFerrari"
            $distance = min(
                levenshtein($wanted, $candidate),
                ...array_map(
                    fn (int $length) => levenshtein($wanted, substr($candidate, 0, $length)),
                    [strlen($wanted) - 1, strlen($wanted), strlen($wanted) + 1],
                ),
            );

            // A parità di distanza vince il nome più corto: il modello prima delle sue versioni
            if ($distance < $closestDistance || ($distance === $closestDistance && strlen($name) < strlen((string) $closest))) {
                $closest = $name;
                $closestDistance = $distance;
            }
        }

        return $closestDistance <= max(1, intdiv(strlen($wanted), 4)) ? $closest : null;
    }

    /**
     * I nomi che il pubblico può vedere, tra i modelli che passano i filtri:
     * i modelli e le loro versioni pubblicate. Mai le bozze, che un suggerimento rivelerebbe.
     *
     * @param  array<string, mixed>  $filters
     * @return list<string>
     */
    private static function visibleNames(array $filters): array
    {
        $models = CarModel::query()
            ->visible()
            ->filter(Arr::except($filters, ['search']))
            ->with(['versions' => fn ($query) => $query->published()->select(['id', 'car_model_id', 'name'])])
            ->get(['id', 'name']);

        return $models
            ->flatMap(fn (CarModel $model) => [$model->name, ...$model->versions->pluck('name')])
            ->unique()
            ->values()
            ->all();
    }
}
