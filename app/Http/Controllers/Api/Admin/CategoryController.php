<?php

namespace App\Http\Controllers\Api\Admin;

use Exception;
use App\Models\Slider;
use App\Models\Category;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\API\SliderResource;
use App\Http\Resources\API\CategoryResource;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\Offer;

class CategoryController extends Controller
{
    use ApiResponse;
    public function index()
    {
        try {
            $limit = $request->limit ?? 10;
            $Category = Category::whereHas('products')   // or ->has('products')
                ->get();
            //$Category = $limit !== 'all' ? $Category->limit((int) $limit)->get() : $Category->get();

            $result = [
                'Category' => CategoryResource::collection($Category),
            ];

            return $this->successResponse(200, __('words.category_return_successfully'), $result);
        } catch (Exception $e) {
            return $this->errorResponse(500, __('words.an_error_occurred:_') . $e->getMessage());
        }
    }

    public function getProductsWithOffers()
    {
        try {
            $offers = Offer::with(['products'])->get();

            $data = $offers->map(function ($offer) {
                $products = $offer->products->map(function ($product) {
                    return [
                        'id'           => $product->id,
                        'name'         => is_string($product->name) ? $product->name : json_decode($product->name, true)['ar'] ?? null,
                        'min_quantity' => $product->pivot->quantity ?? 1,
                        'price'        => $product->price,
                        'quantity'     => $product->pivot->quantity ?? 1,
                        'category_id'  => $product->category_id,
                        'car_id'       => $product->car_id,
                    ];
                });

                $priceBeforeOffer = $products->sum(function ($product) {
                    return $product['price'] * $product['quantity'];
                });

                return [
                    'id'                 => $offer->id,
                    'name'               => $offer->name,
                    'offer_type'         => $offer->offer_type,
                    'price'              => $offer->price,
                    'product_count'      => $offer->product_count,
                    'price_before_offer' => (string) $priceBeforeOffer,
                    'price_after_offer'  => $offer->price ?? (string) $priceBeforeOffer,
                    'products'           => $products,
                ];
            });

            return $this->successResponse(200, 'Offers with products retrieved successfully.', ['offers' => $data]);
        } catch (\Exception $e) {
            return $this->errorResponse(500, 'An error occurred: ' . $e->getMessage());
        }
    }
}
