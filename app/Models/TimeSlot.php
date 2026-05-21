<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TimeSlot extends Model
{
    use HasFactory;

    protected $fillable = [
        'maintenance_center_id',
        'day',
        'start_time',
        'end_time',
    ];

    public function maintenanceCenter()
    {
        return $this->belongsTo(MaintenanceCenter::class);
    }
}
