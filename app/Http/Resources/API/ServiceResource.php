<?php

namespace App\Http\Resources\API;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ServiceResource extends JsonResource
{   
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id ?? null,
            'name' => [
                'en' => $this->getTranslation('name', 'en') ?? null,
                'ar' => $this->getTranslation('name', 'ar') ?? null,
            ],
            'description' => $this->description ?? null,
            'phone' => $this->phone ?? null,
            'address' => $this->address ?? null,
            'image' => $this->getFirstMediaUrl('images') ?? null,
            'lon' => $this->lon ?? null,
            'lat' => $this->lat ?? null,
            'service_type' => [
                'id' => $this->serviceType->id ?? null,
                'name' => [
                    'en' => $this->serviceType ? $this->serviceType->getTranslation('name', 'en') : null,
                    'ar' => $this->serviceType ? $this->serviceType->getTranslation('name', 'ar') : null,
                ]
            ]
        ];
    }
}
    