<?php

namespace App\Http\Resources;

use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Driver
 */
class DriverResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'slug' => $this->slug,
            'nationality' => $this->nationality,
            // Data ISO (es. "1969-01-03"): la formatta il frontend nella lingua del sito
            'birth_date' => $this->birth_date?->toDateString(),
            'versions' => VersionResource::collection($this->whenLoaded('versions')),
            'versions_count' => $this->whenCounted('versions'),
        ];
    }
}
