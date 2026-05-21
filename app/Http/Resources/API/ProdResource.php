<?php

namespace App\Http\Resources\API;

use Log;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProdResource extends JsonResource
{

    public function toArray(Request $request): array
    {
        $name = json_decode($this->name, true);
        
        return [
			'id' => $this->id ?? null,
			'name' => [
				'en' => $this->getTranslation('name', 'en') ?? null,
				'ar' => $this->getTranslation('name', 'ar') ?? null,
			],
			'price' => $this->price ?? null,
			'category_id' => $this->category->id ?? null,

			'car' => $this->car ? [
				'id' => $this->car->id ?? null,
				'en' => $this->car->getTranslation('name', 'en') ?? null,
				'ar' => $this->car->getTranslation('name', 'ar') ?? null,
			] : null,

			'created_at' => $this->created_at?->format('Y-m-d'),
			'updated_at' => $this->updated_at?->format('Y-m-d'),
		];
    }
}
