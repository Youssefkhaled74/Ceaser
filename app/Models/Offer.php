<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    use HasFactory;

    protected $fillable = [
        'offer_type',
        'product_count',
        'price',
        'name',
    ];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'offer_product')
            ->withPivot('quantity');
    }
}
