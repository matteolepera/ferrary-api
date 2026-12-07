<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\CarModelIndexRequest;
use App\Http\Resources\CarModelResource;
use App\Http\Resources\TimelineModelResource;
use App\Models\CarModel;
use App\Support\ModelNameSearch;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * Endpoint pubblici dei modelli: accessibili senza login, mostrano solo contenuti pubblicati.
 */
#[Group('Pubblico · Modelli', weight: 1)]
class CarModelController extends Controller
{
    /**
     * Elenco paginato dei modelli visibili, con filtri opzionali.
     * Se il nome cercato non esiste, meta.suggestion propone il più vicino: "Forse cercavi…".
     */
    public function index(CarModelIndexRequest $request): AnonymousResourceCollection
    {
        $search = (string) $request->validated('search');

        $models = CarModel::query()
            ->visible()
            ->filter($request->validated())
            ->sorted($request->validated('sort'))
            ->with(['category', 'mainVersion.cover', 'mainVersion.specs', 'mainVersion.powertrain', 'mainVersion.racingRecords'])
            ->withCount(['versions' => fn ($query) => $query->published()])
            ->withMin(['versions' => fn ($query) => $query->published()], 'year_start')
            ->paginate(24)
            ->withQueryString();

        // Solo se è il nome a non esistere: se lo escludono gli altri filtri, suggerirlo non aiuterebbe
        $suggestion = $search !== '' && $models->total() === 0
            && CarModel::query()->visible()->matchingName($search)->doesntExist()
            ? ModelNameSearch::suggestionFor($search, $request->validated())
            : null;

        return CarModelResource::collection($models)
            ->additional(['meta' => ['suggestion' => $suggestion]]);
    }

    /**
     * Dettaglio pubblico di un modello, cercato per slug.
     */
    public function show(CarModel $carModel): CarModelResource
    {
        // 404 e non 403: non riveliamo che una bozza esiste
        abort_unless($carModel->isPublished(), 404);

        $carModel->load([
            'category',
            'versions' => fn ($query) => $query->published()->with('cover'),
            // Solo modelli visibili: un link a una bozza porterebbe a un 404
            'predecessor' => fn ($query) => $query->visible(),
            'successors' => fn ($query) => $query->visible()->orderBy('name'),
        ]);

        // Niente schede vuote
        abort_if($carModel->versions->isEmpty(), 404);

        return new CarModelResource($carModel);
    }

    /**
     * Tutti i modelli visibili in ordine di anno, leggeri e senza paginazione:
     * per la linea del tempo della storia.
     */
    public function timeline(): AnonymousResourceCollection
    {
        $models = CarModel::query()
            ->visible()
            ->with('category')
            ->withMin(['versions' => fn ($query) => $query->published()], 'year_start')
            // Dal più vecchio al più recente; a parità di anno, in ordine di nome
            ->orderBy('versions_min_year_start')
            ->orderBy('name')
            ->get();

        return TimelineModelResource::collection($models);
    }
}
