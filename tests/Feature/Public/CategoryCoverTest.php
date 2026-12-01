<?php

use App\Models\CarModel;
use App\Models\Category;
use App\Models\Image;
use App\Models\Version;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

/** Un modello visibile della famiglia, debuttato in quell'anno, con una copertina se richiesta */
function visibleModel(Category $category, int $year, ?string $coverPath, ?string $publishedAt = null): CarModel
{
    $model = CarModel::factory()->create([
        'category_id' => $category->id,
        'published_at' => $publishedAt ?? now()->subDay()->toDateTimeString(),
    ]);
    $version = Version::factory()->published()->inProduction()->create(['car_model_id' => $model->id, 'year_start' => $year]);

    if ($coverPath !== null) {
        Image::factory()->cover()->create(['version_id' => $version->id, 'path' => $coverPath]);
    }

    return $model;
}

test('ogni famiglia ha la copertina del suo modello più recente, non dell\'ultimo pubblicato', function () {
    $category = Category::factory()->create();
    visibleModel($category, 2022, 'versions/purosangue.jpg', now()->subYear()->toDateTimeString());
    visibleModel($category, 1980, 'versions/mondial.jpg', now()->subDay()->toDateTimeString());
    // Una bozza più recente non conta: il pubblico non la vede
    $draft = CarModel::factory()->create(['category_id' => $category->id, 'published_at' => null]);
    Version::factory()->published()->inProduction()->create(['car_model_id' => $draft->id, 'year_start' => 2025]);

    $url = $this->getJson('/api/categories')->assertOk()->json('data.0.cover.url');

    expect($url)->toEndWith('/storage/versions/purosangue.jpg');
});

test('ogni famiglia sceglie tra i propri modelli', function () {
    $roadCars = Category::factory()->create(['sort_order' => 1]);
    $racing = Category::factory()->create(['sort_order' => 2]);
    visibleModel($roadCars, 2024, 'versions/stradale.jpg');
    visibleModel($racing, 2025, 'versions/corsa.jpg');

    $response = $this->getJson('/api/categories')->assertOk();

    expect($response->json('data.0.cover.url'))->toEndWith('/storage/versions/stradale.jpg')
        ->and($response->json('data.1.cover.url'))->toEndWith('/storage/versions/corsa.jpg');
});

test('la copertina della famiglia indica il suo punto focale', function () {
    $model = visibleModel(Category::factory()->create(), 2024, 'versions/kc23.jpg');
    $model->versions()->first()->cover()->update(['focus_x' => 25, 'focus_y' => 60]);

    $this->getJson('/api/categories')
        ->assertOk()
        ->assertJsonPath('data.0.cover.focus', ['x' => 25, 'y' => 60]);
});

test('una famiglia il cui modello non ha copertina non ha foto', function () {
    $category = Category::factory()->create();
    visibleModel($category, 2024, null);

    $this->getJson('/api/categories')
        ->assertOk()
        ->assertJsonPath('data.0.cover', null);
});
