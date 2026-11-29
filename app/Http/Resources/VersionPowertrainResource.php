<?php

namespace App\Http\Resources;

use App\Models\VersionPowertrain;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin VersionPowertrain
 */
class VersionPowertrainResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            // Calcolato da MySQL: termico, ibrido o elettrico
            'type' => $this->powertrain_type,

            'engine' => new EngineResource($this->whenLoaded('engine')),

            // Termica solo con un motore: la stessa regola con cui MySQL calcola powertrain_type
            'combustion' => $this->engine_id === null ? null : [
                'power_cv' => $this->ice_power_cv,
                'torque_nm' => $this->ice_torque_nm,
                'max_rpm' => $this->ice_max_rpm,
                'fuel_consumption_l100' => $this->fuel_consumption_l100,
            ],

            // Elettrica solo con una potenza elettrica
            'electric' => $this->electric_power_cv === null ? null : [
                'motors_count' => $this->electric_motors_count,
                'power_cv' => $this->electric_power_cv,
                'battery_kwh' => $this->battery_kwh,
                'range_km' => $this->electric_range_km,
            ],

            // Potenza e coppia complessive del sistema (rilevanti soprattutto per le ibride)
            'system' => [
                'power_cv' => $this->system_power_cv,
                'torque_nm' => $this->system_torque_nm,
            ],

            'transmission' => [
                'gearbox_type' => $this->gearbox_type,
                'gears' => $this->gears,
                'drivetrain' => $this->drivetrain,
            ],
        ];
    }
}
