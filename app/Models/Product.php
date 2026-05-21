<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory, HasTranslations;

    protected $guarded = [];
    public $translatable = ['name'];

    public function orderDeatils()
    {
        return $this->hasMany(OrderDetails::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function car()
    {
        return $this->belongsTo(Car::class);
    }
    public function offers()
    {
        return $this->belongsToMany(Offer::class, 'offer_product');
    }
	
	public function qrCodes()
	{
		return $this->hasMany(QRCode::class);
	}
}