<?php

namespace App\Http\Resources\API;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VendorResource extends JsonResource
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
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'type' => $this->type,
            'image' => $this->getFirstMediaUrl('vendor_image') ?? null,
            'is_active' => $this->is_active,
            'created_at' => $this->created_at->format('Y-m-d'),
            'updated_at' => $this-> updated_at->format('Y-m-d'),
            'verifed_email' => $this->verifed_email ? 1 : 0,
            'token' => $this->token,
            'is_tofekeya'=>$this->is_tofekeya,
            'is_shown'=>$this->is_shown,
            'whatsapp'=>$this->whatsapp,
        ];
    }
}
