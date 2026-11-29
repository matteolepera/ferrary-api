<?php

namespace App\Http\Resources;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Category
 */
class CategoryResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            // Nella lingua della richiesta
            'name' => $this->name,
            'slug' => $this->slug,
            // Il numero di modelli visibili
            'models_count' => $this->whenCounted('carModels'),
            // La foto della famiglia: la copertina del suo modello più recente, null se non ne ha
            'cover' => $this->whenLoaded('featuredModel', function () {
                $cover = $this->featuredModel?->mainVersion?->cover;

                return $cover ? new ImageResource($cover) : null;
            }),
        ];
    }
}
