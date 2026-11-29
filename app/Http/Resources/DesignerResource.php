<?php

namespace App\Http\Resources;

use App\Models\Designer;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Designer
 */
class DesignerResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'type' => $this->type,
            'country' => $this->country,

            // Il ruolo (design o carrozzeria) sulla versione: presente solo quando il designer arriva da una versione
            'role' => $this->whenPivotLoaded('designer_version', fn () => data_get($this->resource, 'pivot.role')),
            'versions' => VersionResource::collection($this->whenLoaded('versions')),
            'versions_count' => $this->whenCounted('versions'),
        ];
    }
}
