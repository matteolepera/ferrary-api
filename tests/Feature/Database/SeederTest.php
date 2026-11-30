<?php

use App\Enums\PowertrainType;
use App\Enums\UserRole;
use App\Models\CarModel;
use App\Models\Category;
use App\Models\User;
use App\Models\Version;
use Database\Seeders\MasterUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

// Il .env.testing non contiene le variabili del master: le impostiamo qui,
// così il test funziona su qualsiasi computer, indipendentemente dalla configurazione
beforeEach(function () {
    config([
        'ferrary.master.email' => 'master@ferrary.test',
        'ferrary.master.password' => 'password-di-test',
    ]);
});

it('popola il database con il master, le famiglie e il catalogo dei file JSON', function () {
    $this->seed();

    expect(User::where('role', UserRole::Master)->count())->toBe(1)
        ->and(Category::count())->toBe(14)
        ->and(CarModel::count())->toBeGreaterThan(0)
        // Come l'import: tutto il catalogo nasce pubblicato
        ->and(CarModel::whereNull('published_at')->exists())->toBeFalse()
        ->and(Version::whereNull('published_at')->exists())->toBeFalse()
        ->and(Version::where('slug', 'sf90-stradale')->firstOrFail()->powertrain->powertrain_type)->toBe(PowertrainType::Ibrido)
        ->and(Version::where('slug', 'f2004')->firstOrFail()->drivers)->toHaveCount(2);
});

it('assegna i modelli alle loro famiglie', function () {
    $this->seed();

    $family = fn (string $slug) => CarModel::where('slug', $slug)->firstOrFail()->category->slug;

    expect($family('812'))->toBe('sportive')
        ->and($family('sf90'))->toBe('sportive')
        ->and($family('f40'))->toBe('supercar')
        ->and($family('f2004'))->toBe('formula-1')
        ->and(Category::orderBy('sort_order')->pluck('slug')->first())->toBe('sportive');

    // Le versioni restano nell'ordine dei file: è l'ordine del selettore nella scheda del modello
    expect(CarModel::where('slug', '812')->firstOrFail()->versions()->pluck('slug')->all())
        ->toBe(['812-superfast', '812-gts']);
});

it('si può eseguire più volte senza creare duplicati', function () {
    $this->seed();
    $counts = [CarModel::count(), Version::count(), Category::count()];

    $this->seed();

    expect([CarModel::count(), Version::count(), Category::count()])->toBe($counts)
        ->and(User::count())->toBe(1);
});

it('chiama il master "Master" quando MASTER_NAME è vuoto', function () {
    config(['ferrary.master.name' => '']);

    $this->seed(MasterUserSeeder::class);

    expect(User::where('role', UserRole::Master)->value('name'))->toBe('Master');
});
