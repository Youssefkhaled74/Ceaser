<?php

namespace App\Http\Controllers\Api\Admin;

use Exception;
use App\Models\Slider;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\API\SliderResource;
use App\Traits\ApiResponse;

class SilderController extends Controller
{
    use ApiResponse;
    public function index()
    {
        try {
            $limit = $request->limit ?? 10;
            $slider = Slider::query();
            $slidrt = $limit !== 'all' ? $slider->limit((int) $limit)->get() : $slider->get();

            $result = [
                'slidr' => SliderResource::collection($slidrt),
            ];
            return $this->successResponse(200, __('words.slider_return_successfully'), $result);
        } catch (Exception $e) {
            return $this->errorResponse(500, __('words.an_error_occurred') . $e->getMessage());
        }
    }
}
