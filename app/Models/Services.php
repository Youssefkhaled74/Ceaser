<?php

namespace App\Models;

use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Services extends Model implements HasMedia
{
    use HasFactory, HasTranslations, InteractsWithMedia;
    
    public $translatable = ['name', 'description'];

    protected $fillable = [
        'name',
        'description',
        'address',
        'phone',
        'lat',
        'lon',
        'service_type_id'
    ];

    public function serviceType()
    {
        return $this->belongsTo(ServiceType::class);
    }

    public function registerMediaConversions(\Spatie\MediaLibrary\MediaCollections\Models\Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(150)
            ->height(150)
            ->sharpen(10);
    }
}
