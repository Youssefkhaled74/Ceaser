<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\ProdResource;
use App\Models\Offer;
use App\Models\Product;
use App\Traits\ApiResponse;
use Exception;
use Illuminate\Http\Request;

class ProdController extends Controller
{
    use ApiResponse;
    // public function index(Request $request, $page = 1)
    // {
    //     try {
    //         $limit = 15;
    //         $Product = Product::query();

    //         if (!empty($request->category_id)) {
    //             $Product->whereIn('category_id', $request->category_id);
    //         }

    //         if (!empty($request->car_name)) {
    //             $Product->whereHas('car', function ($query) use ($request) {
    //                 $query->where('name', 'like', '%' . $request->car_name . '%');
    //             });
    //         }

    //         $Product = $Product->paginate((int) $limit, ['*'], 'page', (int) $page);

    //         $result = [
    //             'product' => ProdResource::collection($Product),
    //             'pagination' => [
    //                 'total' => $Product->total(),
    //                 'per_page' => $Product->perPage(),
    //                 'current_page' => $Product->currentPage(),
    //                 'last_page' => $Product->lastPage(),
    //                 'next_page_url' => $Product->nextPageUrl(),
    //                 'prev_page_url' => $Product->previousPageUrl(),
    //             ],
    //         ];

    //         return $this->successResponse(200, __('words.product_return_successfully'), $result);
    //     } catch (Exception $e) {
    //         return $this->errorResponse(500, __('words.an_error_occurred') . $e->getMessage());
    //     }
    // }

    public function indexOld(Request $request, $page = 1)
    {
        try {
            $limit = 15;

            $Product = Product::with([
                'offers' => function ($query) {
                    $query->select('offers.id', 'offer_type', 'price', 'name')
                        ->withPivot('quantity');
                },
                'car'
            ])
                ->withCount('offers')
                ->orderByDesc('offers_count');

            if (!empty($request->category_id)) {
                $Product->whereIn('category_id', $request->category_id);
            }

            if (!empty($request->car_name)) {
                $Product->whereHas('car', function ($query) use ($request) {
                    $query->where('name', 'like', '%' . $request->car_name . '%');
                });
            }

            $Product = $Product->paginate((int) $limit, ['*'], 'page', (int) $page);

            $products = $Product->map(function ($prod) {
                $priceBeforeDiscount = $prod->price;
                $minOffer = $prod->offers->sortBy('pivot.quantity')->first();

                if ($minOffer) {
                    $priceAfterDiscount = $minOffer->price ?? $prod->price;
                    $minQuantity = $minOffer->pivot->quantity;
                } else {
                    $priceAfterDiscount = $prod->price;
                    $minQuantity = null;
                }

                return [
                    'id' => $prod->id,
                    'name' => [
                        'en' => $prod->name,
                        'ar' => $prod->name,
                    ],
                    'price_before_discount' => $priceBeforeDiscount,
                    'price_after_discount' => $priceAfterDiscount,
                    'min_offer_quantity' => $minQuantity,
                    'car' => $prod->car ? [
                        'id' => $prod->car->id,
                        'en' => $prod->car->name,
                        'ar' => $prod->car->name,
                    ] : null,
                    'offers' => $prod->offers->map(function ($offer) {
                        return [
                            'id' => $offer->id,
                            'name' => $offer->name,
                            'offer_type' => $offer->offer_type,
                            'price' => $offer->price,
                            'min_quantity' => $offer->pivot->quantity,
                        ];
                    }),
                ];
            });

            $allOffers = Offer::with(['products' => function ($query) {
                $query->select('products.id', 'name', 'price')->withPivot('quantity');
            }])->get()->map(function ($offer) {
                return [
                    'id' => $offer->id,
                    'name' => $offer->name,
                    'offer_type' => $offer->offer_type,
                    'price' => $offer->price,
                    'products' => $offer->products->map(function ($product) use ($offer) {
                        $priceBefore = $product->price;
                        $priceAfter = $offer->price ?? $priceBefore;
                        return [
                            'id' => $product->id,
                            'name' => $product->name,
                            'min_quantity' => $product->pivot->quantity,
                            'price_before_discount' => $priceBefore,
                            'price_after_discount' => $priceAfter,
                        ];
                    }),
                ];
            });

            $result = [
                'offers' => $allOffers,
                'products' => $products,
                'pagination' => [
                    'total' => $Product->total(),
                    'per_page' => $Product->perPage(),
                    'current_page' => $Product->currentPage(),
                    'last_page' => $Product->lastPage(),
                    'next_page_url' => $Product->nextPageUrl(),
                    'prev_page_url' => $Product->previousPageUrl(),
                ],
            ];

            return $this->successResponse(200, __('words.product_return_successfully'), $result);
        } catch (Exception $e) {
            return $this->errorResponse(500, __('words.an_error_occurred') . $e->getMessage());
        }
    }


    // public function index(Request $request, $page = 1)
    // {
    //     try {
    //         $limit = 15;

    //         $Product = Product::with([
    //             'offers' => function ($query) {
    //                 $query->select('offers.id', 'offer_type', 'price', 'name', 'product_count')
    //                     ->withPivot('quantity');
    //             },
    //             'car',
    //             'category'
    //         ])
    //         ->withCount('offers')
    //         ->orderByDesc('offers_count');

    //         if (!empty($request->category_id)) {
    //             $Product->whereIn('category_id', $request->category_id);
    //         }

    //         if (!empty($request->car_name)) {
    //             $Product->whereHas('car', function ($query) use ($request) {
    //                 $query->where('name', 'like', '%' . $request->car_name . '%');
    //             });
    //         }

    //         $Product = $Product->paginate((int) $limit, ['*'], 'page', (int) $page);

    //         $products = $Product->map(function ($prod) {
    //             $minOffer = $prod->offers->sortBy('pivot.quantity')->first();

    //             if ($minOffer) {
    //                 $priceAfterDiscount = $minOffer->price ?? $prod->price;
    //                 $minQuantity = $minOffer->pivot->quantity;
    //             } else {
    //                 $priceAfterDiscount = $prod->price;
    //                 $minQuantity = null;
    //             }

    //             return [
    //                 'id' => $prod->id,
    //                 'name' => [
    //                     'en' => $prod->name,
    //                     'ar' => $prod->name,
    //                 ],
    //                 'price' => $prod->price,
    //                 'quantity' => $prod->quantity,
    //                 'category_id' => (int)$prod->category_id,
    //                 'car_id' => (int)$prod->car_id,
    //                 'price_before_discount' => $prod->price,
    //                 'price_after_discount' => $priceAfterDiscount,
    //                 'min_offer_quantity' => $minQuantity,
    //                 'car' => $prod->car ? [
    //                     'id' => (int)$prod->car->id,
    //                     'en' => $prod->car->name,
    //                     'ar' => $prod->car->name,
    //                 ] : null,
    //                 'category' => $prod->category ? [
    //                     'id' => (int)$prod->category->id,
    //                     'name' => $prod->category->name,
    //                 ] : null,
    //                 'offers' => $prod->offers->map(function ($offer) {
    //                     return [
    //                         'id' => $offer->id,
    //                         'name' => $offer->name,
    //                         'offer_type' => $offer->offer_type,
    //                         'price' => $offer->price,
    //                         'product_count' => (int)$offer->product_count,
    //                         'min_quantity' => $offer->pivot->quantity,
    //                     ];
    //                 }),
    //             ];
    //         });

    //         $allOffers = Offer::with(['products' => function ($query) {
    //             $query->select('products.id', 'name', 'price', 'quantity', 'category_id', 'car_id')
    //                 ->withPivot('quantity');
    //         }])->get()->map(function ($offer) {
    //             $priceBeforeOffer = $offer->products->sum(function ($product) {
    //                 return $product->price * $product->pivot->quantity;
    //             });

    //             $priceAfterOffer = $offer->price ?? $priceBeforeOffer;

    //             return [
    //                 'id' => $offer->id,
    //                 'name' => $offer->name,
    //                 'offer_type' => $offer->offer_type,
    //                 'price' => $offer->price,
    //                 'product_count' => (int)$offer->product_count, // Added this line
    //                 'price_before_offer' => (string)$priceBeforeOffer,
    //                 'price_after_offer' => (string)$priceAfterOffer,
    //                 'products' => $offer->products->map(function ($product) {
    //                     return [
    //                         'id' => $product->id,
    //                         'name' => $product->name,
    //                         'min_quantity' => $product->pivot->quantity,
    //                         'price' => $product->price,
    //                         'quantity' => $product->quantity,
    //                         'category_id' => $product->category_id,
    //                         'car_id' => $product->car_id,
    //                     ];
    //                 }),
    //             ];
    //         });

    //         $result = [
    //             'offers' => $allOffers,
    //             'products' => $products,
    //             'pagination' => [
    //                 'total' => $Product->total(),
    //                 'per_page' => $Product->perPage(),
    //                 'current_page' => $Product->currentPage(),
    //                 'last_page' => $Product->lastPage(),
    //                 'next_page_url' => $Product->nextPageUrl(),
    //                 'prev_page_url' => $Product->previousPageUrl(),
    //             ],
    //         ];

    //         return $this->successResponse(200, __('words.product_return_successfully'), $result);
    //     } catch (Exception $e) {
    //         return $this->errorResponse(500, __('words.an_error_occurred') . $e->getMessage());
    //     }
    // }

    public function index(Request $request, $page = 1)
    {
        try {
            $limit = 15;

            /* -----------------------------------------------------------------
         * 1. PRODUCTS LIST
         * -----------------------------------------------------------------*/
            $productQuery = Product::with([
                'offers' => fn($q) => $q->select(
                    'offers.id',
                    'offer_type',
                    'price',
                    'name',
                    'product_count'
                )->withPivot('quantity'),
                'car',
                'category',
            ])
                ->whereNotNull('amount')          
                ->where('amount', '>', 0)
                ->withCount('offers')
                ->orderByDesc('offers_count');

            // Filter by category
            if (! empty($request->category_id)) {
                $productQuery->whereIn('category_id', (array) $request->category_id);
            }

            // Optional car‑name filter
            if (! empty($request->car_name)) {
                $productQuery->whereHas(
                    'car',
                    fn($q) =>
                    $q->where('name', 'like', '%' . $request->car_name . '%')
                );
            }

            $paginatedProducts = $productQuery->paginate(
                (int) $limit,
                ['*'],
                'page',
                (int) $page
            );

            /* -----------------------------------------------------------------
         * 2. OFFERS LIST  (matches the same category filter)
         * -----------------------------------------------------------------*/
            $offerQuery = Offer::with([
                'products' => fn($q) => $q->select(
                    'products.id',
                    'name',
                    'price',
                    'quantity',
                    'category_id',
                    'car_id'
                )->withPivot('quantity'),
            ]);

            if (! empty($request->category_id)) {                     // NEW
                // Keep offers that contain at least ONE product in the requested category
                $offerQuery->whereHas(
                    'products',
                    fn($q) =>          // NEW
                    $q->whereIn('products.category_id', (array) $request->category_id)
                );
            }

            // If you want pagination for offers too, swap ->get() for ->paginate()
            $allOffers = $offerQuery->get()->map(function ($offer) {
                $priceBeforeOffer = $offer->products->sum(
                    fn($product) => $product->price * $product->pivot->quantity
                );

                return [
                    'id'                 => $offer->id,
                    'name'               => $offer->name,
                    'offer_type'         => $offer->offer_type,
                    'price'              => $offer->price,
                    'product_count'      => (int) $offer->product_count,
                    'price_before_offer' => (string) $priceBeforeOffer,
                    'price_after_offer'  => (string) ($offer->price ?? $priceBeforeOffer),
                    'products'           => $offer->products->map(function ($product) {
                        return [
                            'id'          => $product->id,
                            'name'        => $product->name,
                            'min_quantity' => $product->pivot->quantity,
                            'price'       => $product->price,
                            'quantity'    => $product->quantity,
                            'category_id' => (string) $product->category_id,
                            'car_id'      => (string) $product->car_id,
                        ];
                    }),
                ];
            });

            /* -----------------------------------------------------------------
         * 3. FORMAT PRODUCTS  (unchanged logic)
         * -----------------------------------------------------------------*/
            $products = $paginatedProducts->map(function ($prod) {
                $minOffer = $prod->offers->sortBy('pivot.quantity')->first();

                $priceAfterDiscount = $minOffer->price ?? $prod->price;
                $minQuantity        = $minOffer->pivot->quantity ?? null;

                return [
                    'id'                    => $prod->id,
                    'name'                  => ['en' => $prod->name, 'ar' => $prod->name],
                    'price'                 => $prod->price,
                    'quantity'              => $prod->quantity,
                    'category_id'           => (int) $prod->category_id,
                    'car_id'                => (int) $prod->car_id,
                    'price_before_discount' => $prod->price,
                    'price_after_discount'  => $priceAfterDiscount,
                    'min_offer_quantity'    => $minQuantity,
                    'car' => $prod->car ? [
                        'id' => (int) $prod->car->id,
                        'en' => $prod->car->name,
                        'ar' => $prod->car->name,
                    ] : null,
                    'category' => $prod->category ? [
                        'id'   => (int) $prod->category->id,
                        'name' => $prod->category->name,
                    ] : null,
                    'offers' => $prod->offers->map(fn($offer) => [
                        'id'            => $offer->id,
                        'name'          => $offer->name,
                        'offer_type'    => $offer->offer_type,
                        'price'         => $offer->price,
                        'product_count' => (int) $offer->product_count,
                        'min_quantity'  => $offer->pivot->quantity,
                    ]),
                ];
            });

            /* -----------------------------------------------------------------
         * 4. RESPONSE
         * -----------------------------------------------------------------*/
            $result = [
                'offers'     => $allOffers,
                'products'   => $products,
                'pagination' => [
                    'total'          => $paginatedProducts->total(),
                    'per_page'       => $paginatedProducts->perPage(),
                    'current_page'   => $paginatedProducts->currentPage(),
                    'last_page'      => $paginatedProducts->lastPage(),
                    'next_page_url'  => $paginatedProducts->nextPageUrl(),
                    'prev_page_url'  => $paginatedProducts->previousPageUrl(),
                ],
            ];

            return $this->successResponse(200, __('words.product_return_successfully'), $result);
        } catch (\Throwable $e) {
            return $this->errorResponse(
                500,
                __('words.an_error_occurred') . ' ' . $e->getMessage()
            );
        }
    }
}
