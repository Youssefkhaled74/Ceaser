<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\HasMedia;

class Winch extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $fillable = ['name','phone','lon', 'lat'];

    public function registerMediaConversions(\Spatie\MediaLibrary\MediaCollections\Models\Media $media = null): void
    {
        $this->addMediaConversion('thumb')
        ->width(150)
            ->height(150)
            ->sharpen(10);
    }

    // public static function boot()
    // {
    //     parent::boot();
    //    // creating
    //     static::creating(function ($model) {
    //         $model->id = auth()->user()->id;
    //     }) ;
    // }


    // protected $attributes = [
    //     'lat' => 30.0444, // Default latitude
    //     'lon' => 31.2357, // Default longitude
    // ];

}
