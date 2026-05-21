<?php

namespace App\Http\Resources\API;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CarResource extends JsonResource
{

    public function toArray(Request $request): array
    {
        // Decode the JSON column into an associative array
        $name = is_array($this->name) ? $this->name : json_decode($this->name, true);

        return [
            'id' => $this->id,  
            'name' => [
                'en' => $this->getTranslation('name', 'en') ?? null,
                'ar' => $this->getTranslation('name', 'ar') ?? null,
            ],
            // 'image' => $this->getMedia('images')->first()->getUrl(),
            'created_at' => $this->created_at->format('Y-m-d') ?? now(),
            'updated_at' => $this->updated_at->format('Y-m-d') ?? now(),
        ];
    }

}
