<?php

namespace App\Models;

use App\Enums\Aspiration;
use App\Enums\EngineArchitecture;
use App\Models\Concerns\LogsCatalogActivity;
use App\Models\Concerns\ReplacesAttributes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Spatie\Translatable\HasTranslations;

class Engine extends Model
{
    use HasFactory, HasTranslations, LogsCatalogActivity, ReplacesAttributes;

    public array $translatable = ['description'];

    protected $fillable = [
        'code',
        'name',
        'architecture',
        'v_angle_deg',
        'cylinders',
        'displacement_cc',
        'bore_mm',
        'stroke_mm',
        'valves_per_cylinder',
        'aspiration',
        'description',
    ];

    protected function casts(): array
    {
        return [
            // DECIMAL arriva da MySQL come stringa ("82.00"): il cast lo trasforma in numero (82.0)
            'bore_mm' => 'float',
            'stroke_mm' => 'float',
            'architecture' => EngineArchitecture::class,
            'aspiration' => Aspiration::class,
        ];
    }

    /**
     * Le versioni che montano questo motore, attraverso le motorizzazioni.
     * La motorizzazione punta sia al motore sia alla versione: entrambe le chiavi stanno nella tabella intermedia.
     *
     * @return HasManyThrough<Version, VersionPowertrain, $this>
     */
    public function versions(): HasManyThrough
    {
        return $this->hasManyThrough(
            Version::class,
            VersionPowertrain::class,
            firstKey: 'engine_id',
            secondKey: 'id',
            localKey: 'id',
            secondLocalKey: 'version_id',
        );
    }
}
