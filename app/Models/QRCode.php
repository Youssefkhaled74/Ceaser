<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class QRCode extends Model
{
    use HasFactory;

    public $table = 'qr_codes';

    protected $fillable = [
        'code',
        'points',
        'user_points',
        'technician_points',
        'vendor_points',
        'status',
        'user_scanned',
        'technician_scanned',
        'vendor_scanned',
        'user_id',
        'technician_id',
        'vendor_id',
        'product_id',
        'scanned_at',
        'user_scanned_at',
        'technician_scanned_at',
        'vendor_scanned_at',
        'warranty_at',
        'count', // This is used to trigger the model logic for generating codes
        'batch_id', // Added for batch association
        'category_id', // Added for category association
    ];

    protected $casts = [
        'status' => 'boolean',
        'user_scanned' => 'boolean',
        'technician_scanned' => 'boolean',
        'vendor_scanned' => 'boolean',
        'points' => 'decimal:2',
        'user_points' => 'decimal:2',
        'technician_points' => 'decimal:2',
        'vendor_points' => 'decimal:2',
        // DateTime casts
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'scanned_at' => 'datetime',
        'user_scanned_at' => 'datetime',
        'technician_scanned_at' => 'datetime',
        'vendor_scanned_at' => 'datetime',
        'warranty_at' => 'datetime'
    ];

    protected static function boot()
    {
        parent::boot();

        ##old code
        // static::creating(function ($model) {
        //     if (isset($model->count) && $model->product_id) {
        //         $product = Product::with('category')->find($model->product_id);

        //         // Get last 2 digits of current year
        //         $yearCode = Carbon::now()->format('y');

        //         // Get category code (or use '00' if not available)
        //         $categoryCode = $product->category->code ?? '00';

        //         // Generate 6 random digits
        //         $randomDigits = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        //         // Combine year, category code and random digits
        //         $model->code = $yearCode . $categoryCode . $randomDigits;
        //         $model->warranty_at = now()->addDays($product->warranty_days);

        //         // تعيين نقاط المستخدم كنقاط افتراضية
        //         $model->points = $model->user_points;

        //         // إذا لم يتم تحديد نقاط للفني أو البائع، استخدم نقاط المستخدم
        //         $model->technician_points = $model->technician_points ?? $model->user_points;
        //         $model->vendor_points = $model->vendor_points ?? $model->user_points;

        //         $model->generateQrCodes($model->user_points, $model->count, $product);
        //     }
        //     unset($model->count);
        // });

        ## New code with category handling
        static::creating(function ($model) {
            $yearCode = Carbon::now()->format('y');
            $categoryCode = '00';
            $warrantyDays = 365;

            if ($model->product_id) {
                $product = Product::with('category')->find($model->product_id);
                $categoryCode = $product->category->code ?? '00';
                $warrantyDays = $product->category->warranty_days ?? 365;
            } elseif ($model->category_id) {
                $category = Category::find($model->category_id);
                $categoryCode = $category->code ?? '00';
                $warrantyDays = $category->warranty_days ?? 365;
            }

            $randomDigits = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            $model->code = $yearCode . $categoryCode . $randomDigits;

            // Warranty starts when user scans - set at creation time
            $model->warranty_at = null;
            $model->points = $model->user_points;
            $model->technician_points = $model->technician_points ?? $model->user_points;
            $model->vendor_points = $model->vendor_points ?? $model->user_points;

            if (isset($model->count) && $model->count > 1) {
                $model->generateQrCodes($model->user_points, $model->count, $model->product_id ? $product : null, $model->category_id ?? null);
            }

            unset($model->count);
        });
    }

    #old code
    // public function generateQrCodes($userPoints, $count, $product)
    // {
    //     // Get last 2 digits of current year
    //     $yearCode = Carbon::now()->format('y');

    //     // Get category code (or use '00' if not available)
    //     $categoryCode = $product->category->code ?? '00';

    //     for ($i = 1; $i < $count; $i++) {
    //         // Generate 6 random digits
    //         $randomDigits = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

    //         self::create([
    //             'points' => $userPoints, // استخدام نقاط المستخدم كنقاط افتراضية
    //             'user_points' => $userPoints,
    //             'technician_points' => $userPoints,
    //             'vendor_points' => $userPoints,
    //             'code' => $yearCode . $categoryCode . $randomDigits,
    //             'product_id' => $product->id,
    //             'warranty_at' => now()->addDays($product->warranty_days),
    //             'status' => 0,
    //             'batch_id' => $this->batch_id,
    //         ]);
    //     }
    // }

    ## New code with category handling
    public function generateQrCodes($userPoints, $count, $product = null, $categoryId = null)
    {
        $yearCode = Carbon::now()->format('y');
        $categoryCode = '00';
        $warrantyDays = 365;

        if ($product) {
            $categoryCode = $product->category->code ?? '00';
            $warrantyDays = $product->category->warranty_days ?? 365;
        } elseif ($categoryId) {
            $category = Category::find($categoryId);
            $categoryCode = $category->code ?? '00';
            $warrantyDays = $category->warranty_days ?? 365;
        }

        for ($i = 1; $i < $count; $i++) {
            $randomDigits = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

            self::create([
                'points'             => $userPoints,
                'user_points'        => $userPoints,
                'technician_points'  => $userPoints,
                'vendor_points'      => $userPoints,
                'code'               => $yearCode . $categoryCode . $randomDigits,
                'product_id'         => $product?->id,
                'category_id'        => $categoryId ?? $product?->category_id,
                'warranty_at'        => null,
                'status'             => 0,
                'batch_id'           => $this->batch_id,
            ]);
        }
    }


    public function isFullyScanned()
    {
        return $this->user_scanned && $this->technician_scanned && $this->vendor_scanned;
    }

    public function updateScanStatus()
    {
        if ($this->isFullyScanned()) {
            $this->status = true;
            $this->scanned_at = now();
            $this->save();
        }
    }

    // Relationships
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function technician()
    {
        return $this->belongsTo(Technician::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function batch()
    {
        return $this->belongsTo(QRCodeBatch::class, 'batch_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
