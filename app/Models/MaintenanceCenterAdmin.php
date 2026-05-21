<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Nova\Auth\Impersonatable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class MaintenanceCenterAdmin extends Authenticatable
{
    use Notifiable, Impersonatable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'maintenance_center_id',
        'is_active'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'password' => 'hashed',
    ];

    public function maintenanceCenter()
    {
        return $this->belongsTo(MaintenanceCenter::class);
    }

    public function userRequests()
    {
        return $this->hasManyThrough(
            UserRequest::class,
            MaintenanceCenter::class,
            'id', // Foreign key on maintenance_centers table
            'maintenance_center_id', // Foreign key on user_requests table
            'maintenance_center_id', // Local key on maintenance_center_admins table
            'id' // Local key on maintenance_centers table
        );
    }
}
