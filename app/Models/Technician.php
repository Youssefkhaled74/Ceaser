<?php

namespace App\Models;

use Laravel\Nova\Auth\Impersonatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;
use Tymon\JWTAuth\Contracts\JWTSubject as ContractsJWTSubject;
use App\Traits\HasFcmToken;

class Technician extends Authenticatable implements ContractsJWTSubject
{
    use HasFactory, Notifiable, Impersonatable, HasFcmToken;
    protected $fillable = [
        'name',
        'email',
        'password',
        'wallet_points',
        'is_active',
        'fcm_token',
        'fcm_token_updated_at'
    ];
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'wallet_points' => 'decimal:2',
        'is_active' => 'boolean',
        'fcm_token_updated_at' => 'datetime'
    ];

    // JWT methods
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    // Helper methods for wallet
    public function addPoints($points)
    {
        $this->wallet_points += $points;
        $this->save();
    }

    public function deductPoints($points)
    {
        if ($this->wallet_points >= $points) {
            $this->wallet_points -= $points;
            $this->save();
            return true;
        }
        return false;
    }
    public function qrCodes()
    {
        return $this->hasMany(QRCode::class);
    }
}
