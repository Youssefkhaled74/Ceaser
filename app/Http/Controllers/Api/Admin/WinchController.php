<?php

namespace App\Http\Controllers\Api\Admin;

use Exception;
use App\Models\Winch;
use App\Models\Services;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Resources\API\WinchResource;
use App\Http\Resources\API\ServiceResource;
use Illuminate\Support\Facades\Validator;

class WinchController extends Controller
{
    use ApiResponse;

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'lat'     => 'required|string|max:255',
            'lon'     => 'required|string|max:255',
            'type'    => 'nullable|string|in:winsh,service',
            'keyword' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse(422, __('words.bad_request'), $validator->errors());
        }

        try {
            $user = auth()->guard('vendor')->user();
            if (!$user) {
                return $this->errorResponse(404, __('words.user_not_found'));
            }

            $limit     = $request->limit;
            $type      = $request->type;
            $keyword   = $request->keyword;
            $userLat   = $request->lat;
            $userLon   = $request->lon;
            $radius    = 5000;

            $result = [];

            if ($type === 'winsh') {
                $winchQuery = Winch::query();
                if ($keyword) {
                    $winchQuery->where('name', 'like', "%{$keyword}%");
                }

                $allWinsh     = $winchQuery->get();
                $nearbyWinsh  = $this->getNearbyLocations($userLat, $userLon, $radius, Winch::class, $keyword);

                $result['Nearby_places']['winsh'] = WinchResource::collection($nearbyWinsh);
                $result['winsh'] = WinchResource::collection($allWinsh);

            } elseif ($type === 'service') {
                $serviceQuery = Services::query();
                if ($keyword) {
                    $serviceQuery->where(function ($q) use ($keyword) {
                        $q->where('name->en', 'like', "%{$keyword}%")
                          ->orWhere('name->ar', 'like', "%{$keyword}%")
                          ->orWhere('address', 'like', "%{$keyword}%");
                    });
                }

                $allService     = $serviceQuery->get();
                $nearbyService  = $this->getNearbyLocations($userLat, $userLon, $radius, Services::class, $keyword);

                $result['Nearby_places']['service'] = ServiceResource::collection($nearbyService);
                $result['service'] = ServiceResource::collection($allService);

            } else {
                // نوع غير محدد: رجّع الجميع
                $allWinsh = Winch::when($keyword, function ($q) use ($keyword) {
                    $q->where('name', 'like', "%{$keyword}%");
                })->get();

                $allService = Services::when($keyword, function ($q) use ($keyword) {
                    $q->where(function ($sub) use ($keyword) {
                        $sub->where('name->en', 'like', "%{$keyword}%")
                            ->orWhere('name->ar', 'like', "%{$keyword}%")
                            ->orWhere('address', 'like', "%{$keyword}%");
                    });
                })->get();

                $nearbyWinsh   = $this->getNearbyLocations($userLat, $userLon, $radius, Winch::class, $keyword);
                $nearbyService = $this->getNearbyLocations($userLat, $userLon, $radius, Services::class, $keyword);

                $result['Nearby_places'] = [
                    'winsh'   => WinchResource::collection($nearbyWinsh),
                    'service' => ServiceResource::collection($nearbyService),
                ];

                $result['service'] = ServiceResource::collection($allService);
                $result['winsh']   = WinchResource::collection($allWinsh);
            }

            return $this->successResponse(200, __('words.data_return_successfully'), $result);

        } catch (Exception $e) {
            return $this->errorResponse(500, __('words.an_error_occurred') . $e->getMessage());
        }
    }

    private function getNearbyLocations($userLat, $userLon, $radius, $model, $keyword = null)
    {
        $query = $model::select(
            '*',
            DB::raw("6371000 * acos(cos(radians($userLat))
                * cos(radians(lat))
                * cos(radians(lon) - radians($userLon))
                + sin(radians($userLat))
                * sin(radians(lat))) AS distance")
        )
        ->having('distance', '<', $radius)
        ->orderBy('distance');

        if ($keyword) {
            if ($model === Winch::class) {
                $query->where('name', 'like', "%{$keyword}%");
            } elseif ($model === Services::class) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('name->en', 'like', "%{$keyword}%")
                      ->orWhere('name->ar', 'like', "%{$keyword}%")
                      ->orWhere('address', 'like', "%{$keyword}%");
                });
            }
        }

        return $query->get();
    }
}
