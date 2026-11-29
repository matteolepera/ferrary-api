<?php

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;

/*
 * L'applicazione è solo API: la radice si presenta e, dove è disponibile, indica la documentazione.
 */
Route::get('/', fn () => response()->json([
    'name' => config('app.name'),
    'docs' => Gate::allows('viewApiDocs') ? url('/docs/api') : null,
]));
