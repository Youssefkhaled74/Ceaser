<?php

namespace App\Http\Resources\API;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id ?? null,
            'name' => [
                'en' => $this->getTranslation('name', 'en') ?? null,
                'ar' => $this->getTranslation('name', 'ar') ?? null,
            ],
            'type' => $this->type ?? 'product',
            'created_at' => $this->created_at->format('Y-m-d') ?? null,
            'updated_at' => $this->updated_at->format('Y-m-d') ?? null,
        ];
    }
}
