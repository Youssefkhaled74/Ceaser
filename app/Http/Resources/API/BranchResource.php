<?php

namespace App\Http\Resources\API;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BranchResource extends JsonResource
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
            'address' => $this->address,
            'lon' => $this->lon,
            'lat' => $this->lat,
            'phone_one' => $this->phone_one,
            'phone_two' => $this->phone_two,
            'type' => $this->parentBranch->type ?? null,
            'soical_media' => [
                'facebook' => $this->facebook ?? null,
                'tiktok' => $this->tiktok ?? null,
                'twitter' => $this->twitter ?? null,
                'instagram' => $this->instagram ?? null,
                'linkedin' => $this->linkedin ?? null,
                'whatsapp' => $this->whatsapp ?? null,
                'website' => $this->website ?? null
            ],
            'avaliable_time' => $this->avaliable_time ? json_decode($this->avaliable_time, true) : [],
            'parent_branche' => $this->parent_branche,
            'is_main_branch' => $this->main_branch,
            'redeem_points' => $this->redeem_points,
            'trade_register_image' => $this->getFirstMediaUrl('trade_register_image') ?? null,
            'tax_card_image' => $this->getFirstMediaUrl('tax_card_image') ?? null,
            'place_image' => $this->getFirstMediaUrl('place_image') ?? null,
            'card_image' => $this->getFirstMediaUrl('card_image') ?? null,
            'created_at' => $this->created_at ? $this->created_at->format('Y-m-d') : null,
            'updated_at' => $this->updated_at ? $this->updated_at->format('Y-m-d') : null,
        ];
    }
}
