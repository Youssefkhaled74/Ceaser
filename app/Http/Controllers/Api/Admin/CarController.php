<?php

namespace App\Http\Controllers\Api\Admin;

use Exception;
use App\Models\Car;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\API\CarResource;
use App\Http\Resources\API\SliderResource;

class CarController extends Controller
{
    use ApiResponse;
    public function index(){
        try {
            $limit = $request->limit ?? 10;
            $Car = Car::query();
            $Car = $limit !== 'all' ? $Car->limit((int) $limit)->get() : $Car->get();

            $result = [
                'Car' => CarResource::collection($Car),
            ];

            return $this->successResponse(200, __('words.car-return_successfully'), $result);
        } catch (Exception $e) {
                return $this->errorResponse(500, __('words.an_error_occurred:_') . $e->getMessage());
        }
    }
}
