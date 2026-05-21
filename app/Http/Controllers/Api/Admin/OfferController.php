<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Offer;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\OfferResource;

class OfferController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        $vendor = auth()->guard('vendor')->user();
        if (!$vendor) {
            return $this->errorResponse(401, __('words.unauthorized'));
        }

        $offers = Offer::with('products')->get();

        return $this->successResponse(200, __('words.offers_retrieved_successfully'), OfferResource::collection($offers));
    }
    public function show(Request $request, Offer $offer)
    {
        $vendor = auth()->guard('vendor')->user();
        if (!$vendor) {
            return $this->errorResponse(401, __('words.unauthorized'));
        }

        $offer->load('products');
        return $this->successResponse(200, __('words.offer_retrieved_successfully'), OfferResource::make($offer));
    }
}
