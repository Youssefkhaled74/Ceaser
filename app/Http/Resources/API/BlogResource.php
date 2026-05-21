<?php

namespace App\Http\Resources\API;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BlogResource extends JsonResource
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
            'title' => $this->getTranslation('title', app()->getLocale()),
            'description' => $this->getTranslation('description', app()->getLocale()),
            'image' => $this->getMedia('images')->map(function ($media) {
                return $media->getUrl();
            }),
            'created_at' => $this->created_at->format('Y-m-d'),
            'updated_at' => $this->updated_at->format('Y-m-d'),
            'related_blogs' => $this->relatedBlogs && $this->relatedBlogs->isNotEmpty()
                ? $this->relatedBlogs->map(function ($q) {
                    return [
                        'id' => $q->id,
                        'title' => $q->getTranslation('title', app()->getLocale()),
                        'description' => $q->getTranslation('description', app()->getLocale()),
                        'image' => $q->getMedia('images')->map(function ($media) {
                            return $media->getUrl();
                        }),
                        'created_at' => $q->created_at->format('Y-m-d'),
                        'updated_at' => $q->updated_at->format('Y-m-d'),
                    ];
                })
                : \App\Models\Blog::inRandomOrder()->take(3)->get()->map(function ($q) {
                    return [
                        'id' => $q->id,
                        'title' => $q->getTranslation('title', app()->getLocale()),
                        'description' => $q->getTranslation('description', app()->getLocale()),
                        'image' => $q->getMedia('images')->map(function ($media) {
                            return $media->getUrl();
                        }),
                        'created_at' => $q->created_at->format('Y-m-d'),
                        'updated_at' => $q->updated_at->format('Y-m-d'),
                    ];
                }),
        ];
    }
}

