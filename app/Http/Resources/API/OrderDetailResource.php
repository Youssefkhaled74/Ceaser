<?php

namespace App\Http\Resources\API;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'category' => [
                'id' => $this->category->id, // Add category ID
                'en' => $this->category->getTranslation('name', 'en'),
                'ar' => $this->category->getTranslation('name', 'ar'),
            ],
            'car' => [
                'id' => $this?->car?->id, // Add car ID
                'en' => $this?->car?->getTranslation('name', 'en'),
                'ar' => $this?->car?->getTranslation('name', 'ar'),
            ],
            'product' => [
                'id' => $this->product->id, // Add product ID
                'en' => $this->product->getTranslation('name', 'en'),
                'ar' => $this->product->getTranslation('name', 'ar'),
            ],
            'quantity' => $this->quantity,
            'price' => $this->product->price,
            'total_price' => ($this->product->price ?? 0) * ($this->quantity ?? 0),
            'created_at' => $this->created_at->format('Y-m-d'),
            'updated_at' => $this->updated_at->format('Y-m-d'),
        ];
    }
}
