<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'maintenance_center_id',
        'day',
        'time',
    ];

    public function maintenanceCenter()
    {
        return $this->belongsTo(MaintenanceCenter::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
