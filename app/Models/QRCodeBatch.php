<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QRCodeBatch extends Model
{
    use HasFactory;
    protected $table = 'q_r_code_batches';

    protected $fillable = ['id', 'name', 'description'];

    public function qrcodes()
    {
        return $this->hasMany(QRCode::class, 'batch_id');
    }
}
