<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\HasMedia;
class BranchUpdate extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $guarded = [];

    public $timestamps = false;

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('trade_register_image_update')->singleFile();
        $this->addMediaCollection('tax_card_image_update')->singleFile();
        $this->addMediaCollection('place_image_update')->singleFile();
        $this->addMediaCollection('card_image_update')->singleFile();
    }


    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}
