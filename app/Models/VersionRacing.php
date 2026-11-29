<?php

namespace App\Models;

use App\Models\Concerns\LogsCatalogActivity;
use App\Models\Concerns\ReplacesAttributes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Translatable\HasTranslations;

class VersionRacing extends Model
{
    use HasFactory, HasTranslations, LogsCatalogActivity, ReplacesAttributes;

    protected $table = 'version_racing';

    public array $translatable = ['notes'];

    protected $fillable = [
        'version_id',
        'championship',
        'season_start',
        'season_end',
        'races',
        'wins',
        'poles',
        'podiums',
        'fastest_laps',
        'drivers_titles',
        'constructors_titles',
        'notes',
    ];

    /**
     * @return BelongsTo<Version, $this>
     */
    public function version(): BelongsTo
    {
        return $this->belongsTo(Version::class);
    }
}
