<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\HasMedia;
use App\Traits\HasFcmToken;
use Illuminate\Database\Eloquent\Model;

class Vendor extends Authenticatable implements HasMedia, JWTSubject
{
    use HasApiTokens, Notifiable, InteractsWithMedia, HasFcmToken;
    protected $guarded = [];
    

    protected $casts = [
        'wallet_points' => 'decimal:2',
        'fcm_token_updated_at' => 'datetime'
    ];

    // public function registerMediaConversions(\Spatie\MediaLibrary\MediaCollections\Models\Media $media = null): void
    // {
    //     $this->addMediaConversion('thumb')
    //         ->width(150)
    //         ->height(150)
    //         ->sharpen(10);
    // }
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('vendor_image')->singleFile();
    }
    public function branches()
    {
        return $this->hasMany(Branch::class, 'parent_branche');
    }
    
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'parent_branche');
    }

    public function qrCodes()
    {
        return $this->hasMany(QRCode::class);
    }

    public function addPoints($points)
    {
        $this->wallet_points += $points;
        $this->save();
    }

    /**
     * Route notifications for the FCM channel.
     *
     * @param  \Illuminate\Notifications\Notification  $notification
     * @return string
     */
    public function routeNotificationForFcm($notification)
    {
        return $this->fcm_token;
    }
}
