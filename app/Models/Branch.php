<?php

namespace App\Models;

use Spatie\MediaLibrary\HasMedia;
use Illuminate\Support\Facades\Auth;
use App\Notifications\NewBranchCreated;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Support\Facades\Notification;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Branch extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $guarded = [];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('trade_register_image')->singleFile();
        $this->addMediaCollection('tax_card_image')->singleFile();
        $this->addMediaCollection('place_image')->singleFile();
        $this->addMediaCollection('card_image')->singleFile();
    }

    public function parentBranch()
    {
        return $this->belongsTo(Vendor::class, 'parent_branche');
    }
    public function favoritedByUsers()
    {
        return $this->belongsToMany(User::class, 'favorites', 'branch_id', 'user_id')->withTimestamps();
    }
    public static function boot()
    {
        parent::boot();

        static::updated(function ($branch) {

        });

        static::deleted(function ($branch) {

        });
    }
}
