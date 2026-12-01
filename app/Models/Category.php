<?php

namespace App\Models;

use App\Models\Concerns\LogsCatalogActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\Translatable\HasTranslations;

class Category extends Model
{
    use HasFactory, HasTranslations, LogsCatalogActivity;

    public array $translatable = ['name'];

    protected $fillable = ['name', 'slug', 'sort_order'];

    /**
     * @return HasMany<CarModel, $this>
     */
    public function carModels(): HasMany
    {
        return $this->hasMany(CarModel::class);
    }

    /**
     * Il modello che rappresenta la famiglia: il più recente tra i visibili, cioè il primo
     * dell'archivio ordinato per "più recenti". La sua copertina è la foto della famiglia nella home.
     *
     * @return HasOne<CarModel, $this>
     */
    public function featuredModel(): HasOne
    {
        return $this->hasOne(CarModel::class)
            ->visible()
            ->sorted('-year')
            // Caricata per più famiglie insieme, il limite vale per ciascuna
            ->limit(1);
    }
}
