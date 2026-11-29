<?php

namespace App\Models;

use App\Enums\Drivetrain;
use App\Enums\GearboxType;
use App\Enums\PowertrainType;
use App\Models\Concerns\LogsCatalogActivity;
use App\Models\Concerns\ReplacesAttributes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VersionPowertrain extends Model
{
    use HasFactory, LogsCatalogActivity, ReplacesAttributes;

    protected $primaryKey = 'version_id';

    public $incrementing = false;

    protected $fillable = [
        'version_id',
        'engine_id',
        'ice_power_cv',
        'ice_torque_nm',
        'ice_max_rpm',
        'electric_motors_count',
        'electric_power_cv',
        'battery_kwh',
        'electric_range_km',
        'system_power_cv',
        'system_torque_nm',
        'gearbox_type',
        'gears',
        'drivetrain',
        'fuel_consumption_l100',
    ];

    protected function casts(): array
    {
        return [
            'powertrain_type' => PowertrainType::class,
            'battery_kwh' => 'float',
            'fuel_consumption_l100' => 'float',
            'gearbox_type' => GearboxType::class,
            'drivetrain' => Drivetrain::class,
        ];
    }

    /**
     * @return BelongsTo<Version, $this>
     */
    public function version(): BelongsTo
    {
        return $this->belongsTo(Version::class);
    }

    /**
     * Il motore termico; null per le versioni solo elettriche.
     *
     * @return BelongsTo<Engine, $this>
     */
    public function engine(): BelongsTo
    {
        return $this->belongsTo(Engine::class);
    }
}
